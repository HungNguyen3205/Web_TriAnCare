<?php

namespace App\Modules\Clinical\Services;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Care\Services\CareAccess;
use App\Modules\Clinical\Models\Appointment;
use App\Modules\Clinical\Models\AppointmentEvent;
use App\Modules\Clinical\Models\AvailabilitySlot;
use App\Modules\Clinical\Models\DoctorProfile;
use App\Modules\Clinical\Models\Service;
use App\Modules\Commerce\Models\Payment;
use App\Modules\Messaging\Services\ConversationService;
use App\Modules\Messaging\Services\Notifier;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Đặt lịch: giữ chỗ có hết hạn, chống double-book bằng transaction + SELECT … FOR UPDATE
 * + unique(appointments.availability_slot_id). Trạng thái lịch hẹn tách khỏi trạng thái thanh toán.
 */
class BookingService
{
    public const HOLD_MINUTES = 15;

    /** Không nhận đặt sát giờ hơn mức này. */
    public const MIN_LEAD_MINUTES = 30;

    /** Hủy trước giờ hẹn ít nhất chừng này giờ thì được hoàn phí (chính sách mặc định DEMO). */
    public const REFUND_CUTOFF_HOURS = 24;

    /** Đổi lịch chỉ khi còn cách giờ hẹn ít nhất chừng này giờ. */
    public const RESCHEDULE_CUTOFF_HOURS = 2;

    public const PAYMENT_SERVICE = 'App\\Modules\\Commerce\\Services\\PaymentService';

    public function __construct(private CareAccess $access, private Notifier $notifier) {}

    public static function paymentsAvailable(): bool
    {
        return class_exists(self::PAYMENT_SERVICE);
    }

    /** @param array<int,int> $documentIds */
    public function hold(User $user, CareProfile $profile, DoctorProfile $doctor, Service $service, AvailabilitySlot $slot, ?string $reason = null, array $documentIds = []): Appointment
    {
        $this->access->authorize($user, $profile, 'appointments.manage');
        $this->assertBookable($doctor, $service, $slot);

        // Chỉ chia sẻ tài liệu thuộc đúng hồ sơ và khi người đặt được xem hồ sơ/tài liệu.
        $sharedIds = [];
        if ($documentIds && $this->access->can($user, $profile, 'records.view')) {
            $sharedIds = DB::table('health_documents')
                ->where('care_profile_id', $profile->id)->whereNull('deleted_at')
                ->whereIn('id', $documentIds)->pluck('id')->map(fn ($id) => (int) $id)->all();
        }

        try {
            $appointment = DB::transaction(function () use ($user, $profile, $doctor, $service, $slot, $reason, $sharedIds) {
                /** @var AvailabilitySlot $locked */
                $locked = AvailabilitySlot::whereKey($slot->id)->lockForUpdate()->first();
                $this->assertSlotFree($locked);

                $free = (int) $service->price_vnd === 0;
                $holdUntil = now()->addMinutes(self::HOLD_MINUTES);

                $locked->update(['status' => 'held', 'held_by_user_id' => $user->id, 'hold_expires_at' => $holdUntil]);

                $appointment = Appointment::create([
                    'code' => 'LH'.strtoupper(Str::random(8)),
                    'care_profile_id' => $profile->id,
                    'booked_by_user_id' => $user->id,
                    'doctor_profile_id' => $doctor->id,
                    'service_id' => $service->id,
                    'availability_slot_id' => $locked->id,
                    'starts_at' => $locked->starts_at,
                    'ends_at' => $locked->starts_at->copy()->addMinutes($service->duration_minutes),
                    'mode' => $service->mode,
                    'reason' => $reason,
                    'shared_document_ids' => $sharedIds ?: null,
                    'status' => 'held',
                    'payment_status' => $free ? 'not_required' : 'unpaid',
                    'price_vnd' => (int) $service->price_vnd,
                    'hold_expires_at' => $holdUntil,
                    'is_demo' => (bool) $profile->is_demo,
                ]);
                $this->event($appointment, 'held', $user->id, 'Giữ chỗ đến '.fmt_time($holdUntil, 'H:i'));

                return $appointment;
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['slot' => 'Khung giờ này vừa có người khác đặt. Vui lòng chọn khung giờ khác.']);
        }

        audit('appointment.held', $appointment);

        if ($appointment->payment_status === 'not_required') {
            $this->confirm($appointment, $user->id);
        }

        return $appointment->fresh();
    }

    /** Xác nhận lịch (miễn phí hoặc sau khi thanh toán). Nguyên tử: chỉ chuyển từ held. */
    public function confirm(Appointment $appointment, ?int $actorId = null): bool
    {
        $confirmed = DB::transaction(function () use ($appointment, $actorId) {
            $updated = Appointment::whereKey($appointment->id)->where('status', 'held')
                ->update(['status' => 'confirmed', 'hold_expires_at' => null, 'updated_at' => now()]);
            if (! $updated) {
                return false;
            }
            if ($appointment->availability_slot_id) {
                AvailabilitySlot::whereKey($appointment->availability_slot_id)
                    ->update(['status' => 'booked', 'hold_expires_at' => null]);
            }
            $this->event($appointment, 'confirmed', $actorId);

            return true;
        });

        if (! $confirmed) {
            return false;
        }

        $appointment->refresh()->loadMissing('doctorProfile.user', 'bookedByUser', 'careProfile');
        $doctorUser = $appointment->doctorProfile->user;

        if ($appointment->conversation_id === null && $doctorUser) {
            $conversation = app(ConversationService::class)->forAppointment($appointment);
            $appointment->forceFill(['conversation_id' => $conversation->id])->save();
        }

        $when = fmt_time($appointment->starts_at);
        $this->notifier->send($appointment->bookedByUser, 'appointment', 'Lịch hẹn đã được xác nhận',
            "Lịch với {$appointment->doctorProfile->titledName()} lúc {$when}.", route('app.appointments.show', $appointment),
            ['icon' => 'calendar-check', 'tone' => 'success', 'care_profile_id' => $appointment->care_profile_id, 'dedupe_key' => "appt-confirmed-{$appointment->id}"]);
        if ($doctorUser) {
            $this->notifier->send($doctorUser, 'appointment', 'Có lịch hẹn mới', "Lịch hẹn {$appointment->code} lúc {$when}.",
                route('doctor.appointments.show', $appointment), ['icon' => 'calendar-clock', 'dedupe_key' => "appt-confirmed-doc-{$appointment->id}"]);
        }

        return true;
    }

    /** Tạo yêu cầu thanh toán ở server; trả URL checkout hoặc null nếu module thanh toán chưa sẵn sàng. */
    public function startPayment(Appointment $appointment, User $user): ?string
    {
        if (! self::paymentsAvailable() || ! in_array($appointment->payment_status, ['unpaid', 'pending'], true) || $appointment->status !== 'held') {
            return null;
        }
        $service = app(self::PAYMENT_SERVICE);
        $payment = $service->create($user, 'appointment', $appointment->id, (int) $appointment->price_vnd, "appointment-{$appointment->id}");
        if ($appointment->payment_status === 'unpaid') {
            $appointment->update(['payment_status' => 'pending']);
            $this->event($appointment, 'payment_started', $user->id);
        }

        return $service->checkoutUrl($payment);
    }

    /** Nghe PaymentSucceeded. Idempotent: gọi lặp không xác nhận hai lần. */
    public function handlePaid(Payment $payment): void
    {
        $appointment = Appointment::find($payment->payable_id);
        if (! $appointment || (int) $payment->amount_vnd !== (int) $appointment->price_vnd) {
            return; // sai đối tượng/số tiền: không cấp quyền lợi
        }

        $changed = Appointment::whereKey($appointment->id)->whereIn('payment_status', ['unpaid', 'pending'])
            ->update(['payment_status' => 'paid', 'updated_at' => now()]);
        if (! $changed) {
            return;
        }
        $this->event($appointment, 'paid', null);

        if (! $this->confirm($appointment)) {
            // Tiền về sau khi giữ chỗ đã hết hạn/đã hủy: không âm thầm giữ tiền.
            $this->event($appointment, 'paid_after_release', null, 'Thanh toán đến sau khi lịch không còn hiệu lực — cần hoàn tiền.');
            $this->tryRefund($appointment, 'Lịch hẹn không còn hiệu lực khi nhận thanh toán');
        }
    }

    /** Nghe PaymentRefunded. */
    public function handleRefunded(Payment $payment): void
    {
        $changed = Appointment::whereKey($payment->payable_id)->where('payment_status', 'paid')
            ->update(['payment_status' => 'refunded', 'updated_at' => now()]);
        if ($changed && ($appointment = Appointment::find($payment->payable_id))) {
            $this->event($appointment, 'refunded', null);
            if ($appointment->isActive()) {
                $this->release($appointment, 'cancelled', null, 'Thanh toán đã được hoàn');
            }
        }
    }

    public function refundEligible(Appointment $appointment): bool
    {
        return $appointment->payment_status === 'paid'
            && now()->diffInHours($appointment->starts_at, false) >= self::REFUND_CUTOFF_HOURS;
    }

    public function cancel(Appointment $appointment, User $by, ?string $reason = null, bool $byDoctor = false): void
    {
        if (! $appointment->isActive()) {
            throw ValidationException::withMessages(['appointment' => 'Lịch hẹn này không còn ở trạng thái có thể hủy.']);
        }
        // Bác sĩ hủy thì luôn hoàn; người dùng hủy thì theo chính sách thời hạn.
        $refund = $appointment->payment_status === 'paid' && ($byDoctor || $this->refundEligible($appointment));

        $this->release($appointment, 'cancelled', $by->id, $reason);
        audit('appointment.cancelled', $appointment, ['by_doctor' => $byDoctor]);

        if ($refund) {
            $this->tryRefund($appointment, $reason ?: 'Hủy lịch hẹn', $by);
        }

        $appointment->loadMissing('doctorProfile.user', 'bookedByUser');
        $when = fmt_time($appointment->starts_at);
        $other = $byDoctor ? $appointment->bookedByUser : $appointment->doctorProfile->user;
        if ($other) {
            $this->notifier->send($other, 'appointment', 'Lịch hẹn đã bị hủy', "Lịch {$appointment->code} lúc {$when} đã được hủy.",
                $byDoctor ? route('app.appointments.show', $appointment) : route('doctor.appointments.show', $appointment),
                ['icon' => 'calendar-x', 'tone' => 'warning', 'dedupe_key' => "appt-cancelled-{$appointment->id}-{$other->id}"]);
        }
    }

    public function reschedule(Appointment $appointment, AvailabilitySlot $newSlot, User $by): void
    {
        if ($appointment->status !== 'confirmed') {
            throw ValidationException::withMessages(['slot' => 'Chỉ đổi được lịch đã xác nhận.']);
        }
        if (now()->diffInHours($appointment->starts_at, false) < self::RESCHEDULE_CUTOFF_HOURS) {
            throw ValidationException::withMessages(['slot' => 'Đã quá sát giờ hẹn nên không thể đổi lịch. Bạn có thể nhắn bác sĩ hoặc hủy lịch.']);
        }
        if ((int) $newSlot->doctor_profile_id !== (int) $appointment->doctor_profile_id) {
            throw ValidationException::withMessages(['slot' => 'Khung giờ không thuộc bác sĩ của lịch hẹn này.']);
        }

        $old = $appointment->starts_at;
        try {
            DB::transaction(function () use ($appointment, $newSlot, $by) {
                $ids = array_filter([$appointment->availability_slot_id, $newSlot->id]);
                sort($ids); // khóa theo thứ tự cố định để tránh deadlock
                $slots = AvailabilitySlot::whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $target = $slots[$newSlot->id];
                $this->assertSlotFree($target);

                $service = $appointment->service;
                if ($appointment->availability_slot_id && isset($slots[$appointment->availability_slot_id])) {
                    $slots[$appointment->availability_slot_id]->update(['status' => 'open', 'held_by_user_id' => null, 'hold_expires_at' => null]);
                }
                // Gỡ slot cũ trước rồi gắn slot mới để không vướng unique.
                $appointment->update(['availability_slot_id' => null]);
                $target->update(['status' => 'booked', 'held_by_user_id' => $by->id, 'hold_expires_at' => null]);
                $appointment->update([
                    'availability_slot_id' => $target->id,
                    'starts_at' => $target->starts_at,
                    'ends_at' => $target->starts_at->copy()->addMinutes($service->duration_minutes),
                    'reminder_sent_at' => null,
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['slot' => 'Khung giờ này vừa có người khác đặt. Vui lòng chọn khung giờ khác.']);
        }

        $this->event($appointment, 'rescheduled', $by->id, 'Từ '.fmt_time($old).' sang '.fmt_time($appointment->starts_at));
        audit('appointment.rescheduled', $appointment);

        $appointment->loadMissing('doctorProfile.user', 'bookedByUser');
        foreach ([[$appointment->bookedByUser, route('app.appointments.show', $appointment)], [$appointment->doctorProfile->user, route('doctor.appointments.show', $appointment)]] as [$target, $url]) {
            if ($target && $target->id !== $by->id) {
                $this->notifier->send($target, 'appointment', 'Lịch hẹn đã đổi giờ', "Lịch {$appointment->code} chuyển sang ".fmt_time($appointment->starts_at).'.', $url, ['icon' => 'calendar-clock']);
            }
        }
    }

    /** Bác sĩ đóng lịch: completed | no_show. */
    public function close(Appointment $appointment, User $doctor, string $status): void
    {
        abort_unless(in_array($status, ['completed', 'no_show'], true), 422);
        $updated = Appointment::whereKey($appointment->id)->where('status', 'confirmed')->update(['status' => $status, 'updated_at' => now()]);
        if (! $updated) {
            throw ValidationException::withMessages(['appointment' => 'Chỉ đóng được lịch hẹn đã xác nhận.']);
        }
        $this->event($appointment, $status, $doctor->id);
        audit('appointment.'.$status, $appointment);
    }

    /** Giải phóng các giữ chỗ quá hạn. Chạy lặp an toàn. @return int số lịch đã hết hạn */
    public function expireHolds(): int
    {
        $count = 0;
        Appointment::where('status', 'held')->where('hold_expires_at', '<', now())->orderBy('id')->limit(200)->get()
            ->each(function (Appointment $appointment) use (&$count) {
                if ($this->release($appointment, 'expired', null, 'Hết thời gian giữ chỗ', onlyFrom: ['held'])) {
                    $count++;
                }
            });

        // Slot bị giữ mà không còn lịch hẹn nào trỏ tới (phòng hờ).
        AvailabilitySlot::where('status', 'held')->where('hold_expires_at', '<', now())
            ->whereNotIn('id', Appointment::whereNotNull('availability_slot_id')->select('availability_slot_id'))
            ->update(['status' => 'open', 'held_by_user_id' => null, 'hold_expires_at' => null]);

        return $count;
    }

    /** @param array<int,string> $onlyFrom */
    private function release(Appointment $appointment, string $status, ?int $actorId, ?string $reason, array $onlyFrom = ['held', 'confirmed']): bool
    {
        return DB::transaction(function () use ($appointment, $status, $actorId, $reason, $onlyFrom) {
            $slotId = $appointment->availability_slot_id;
            $updated = Appointment::whereKey($appointment->id)->whereIn('status', $onlyFrom)->update([
                'status' => $status,
                'availability_slot_id' => null,
                'hold_expires_at' => null,
                'cancel_reason' => $status === 'cancelled' ? $reason : null,
                'cancelled_by_user_id' => $status === 'cancelled' ? $actorId : null,
                'cancelled_at' => $status === 'cancelled' ? now() : null,
                'updated_at' => now(),
            ]);
            if (! $updated) {
                return false;
            }
            if ($slotId) {
                // Slot đã qua giờ thì không mở lại.
                AvailabilitySlot::whereKey($slotId)->update(['status' => 'open', 'held_by_user_id' => null, 'hold_expires_at' => null]);
            }
            $this->event($appointment, $status, $actorId, $reason);
            $appointment->refresh();

            return true;
        });
    }

    private function tryRefund(Appointment $appointment, string $reason, ?User $by = null): void
    {
        if (! self::paymentsAvailable()) {
            $this->event($appointment, 'refund_pending_manual', $by?->id, 'Module thanh toán chưa sẵn sàng — cần xử lý hoàn tiền thủ công.');

            return;
        }
        $payment = Payment::where('payable_type', 'appointment')->where('payable_id', $appointment->id)->where('status', 'paid')->first();
        if ($payment) {
            app(self::PAYMENT_SERVICE)->refund($payment, $reason, $by);
            $this->event($appointment, 'refund_requested', $by?->id, $reason);
        }
    }

    private function assertBookable(DoctorProfile $doctor, Service $service, AvailabilitySlot $slot): void
    {
        if (! $doctor->isVerified()) {
            throw ValidationException::withMessages(['slot' => 'Bác sĩ này hiện chưa nhận lịch.']);
        }
        $ownsService = (int) $service->doctor_profile_id === (int) $doctor->id
            || ($service->doctor_profile_id === null && $service->organization_id !== null && (int) $service->organization_id === (int) $doctor->organization_id);
        if (! $service->active || ! $ownsService) {
            throw ValidationException::withMessages(['service_id' => 'Dịch vụ không còn được cung cấp.']);
        }
        if ($service->mode === 'home' && ! FeatureFlags::enabled('home_care')) {
            throw ValidationException::withMessages(['service_id' => 'Dịch vụ tại nhà chưa mở tại khu vực của bạn.']);
        }
        if ((int) $slot->doctor_profile_id !== (int) $doctor->id) {
            throw ValidationException::withMessages(['slot' => 'Khung giờ không thuộc bác sĩ này.']);
        }
        if ($slot->starts_at->diffInMinutes($slot->ends_at) < $service->duration_minutes) {
            throw ValidationException::withMessages(['slot' => 'Khung giờ không đủ thời lượng cho dịch vụ đã chọn.']);
        }
    }

    private function assertSlotFree(AvailabilitySlot $slot): void
    {
        $free = $slot->status === 'open' || ($slot->status === 'held' && $slot->hold_expires_at && $slot->hold_expires_at->isPast());
        if (! $free) {
            throw ValidationException::withMessages(['slot' => 'Khung giờ này vừa có người khác đặt. Vui lòng chọn khung giờ khác.']);
        }
        if ($slot->starts_at->lt(now()->addMinutes(self::MIN_LEAD_MINUTES))) {
            throw ValidationException::withMessages(['slot' => 'Khung giờ này đã quá sát giờ hoặc đã qua. Vui lòng chọn khung giờ khác.']);
        }
        if ($slot->status === 'held') {
            // Giữ chỗ cũ đã hết hạn nhưng cron chưa dọn: giải phóng lịch hẹn cũ để không vướng unique.
            Appointment::where('availability_slot_id', $slot->id)->where('status', 'held')
                ->update(['status' => 'expired', 'availability_slot_id' => null, 'hold_expires_at' => null]);
        }
    }

    private function event(Appointment $appointment, string $type, ?int $actorId, ?string $note = null): void
    {
        AppointmentEvent::create([
            'appointment_id' => $appointment->id,
            'type' => $type,
            'actor_user_id' => $actorId,
            'note' => $note ? Str::limit($note, 480) : null,
            'created_at' => now(),
        ]);
    }
}
