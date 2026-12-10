<?php

namespace App\Modules\Clinical\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Clinical\Models\Appointment;
use App\Modules\Clinical\Models\AvailabilitySlot;
use App\Modules\Clinical\Models\ConsultationNote;
use App\Modules\Clinical\Models\DoctorProfile;
use App\Modules\Clinical\Models\Service;
use App\Modules\Clinical\Services\AvailabilityService;
use App\Modules\Clinical\Services\BookingService;
use App\Modules\Health\Models\CarePlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function __construct(private BookingService $booking) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $manageable = care_access()->profileIds($user, 'appointments.manage');

        $query = fn () => Appointment::where(fn ($q) => $q->where('booked_by_user_id', $user->id)->orWhereIn('care_profile_id', $manageable ?: [0]))
            ->with(['doctorProfile:id,display_name,title,specialty', 'careProfile:id,uuid,full_name,preferred_name,avatar_tone', 'service:id,name']);

        return view('app.appointments.index', [
            'upcoming' => $query()->whereIn('status', ['held', 'confirmed'])->where('ends_at', '>=', now())->orderBy('starts_at')->get(),
            'past' => $query()->where(fn ($q) => $q->whereNotIn('status', ['held', 'confirmed'])->orWhere('ends_at', '<', now()))->orderByDesc('starts_at')->paginate(10),
        ]);
    }

    /** Bước xác nhận: người được tư vấn, lý do, tài liệu chia sẻ, giá và chính sách. */
    public function create(Request $request): View|RedirectResponse
    {
        $data = $request->validate(['doctor' => ['required', 'integer'], 'service' => ['required', 'integer'], 'slot' => ['required', 'integer']]);
        $doctor = DoctorProfile::where('verification_status', 'verified')->findOrFail($data['doctor']);
        $service = Service::where('active', true)->findOrFail($data['service']);
        $slot = AvailabilitySlot::where('doctor_profile_id', $doctor->id)->findOrFail($data['slot']);

        $user = $request->user();
        $profiles = care_access()->profiles($user, 'appointments.manage');
        if ($profiles->isEmpty()) {
            return redirect()->route('app.doctors.show', $doctor)->with('warning', 'Bạn chưa có quyền đặt lịch cho hồ sơ nào. Hãy nhờ chủ hồ sơ cấp quyền “Đặt và quản lý lịch hẹn”.');
        }

        $documents = [];
        foreach ($profiles as $profile) {
            $documents[$profile->id] = care_access()->can($user, $profile, 'records.view')
                ? DB::table('health_documents')->where('care_profile_id', $profile->id)->whereNull('deleted_at')->orderByDesc('performed_on')->limit(30)->get(['id', 'title', 'type', 'performed_on'])
                : collect();
        }

        return view('app.appointments.create', [
            'doctor' => $doctor, 'service' => $service, 'slot' => $slot, 'profiles' => $profiles, 'documents' => $documents,
            'defaultProfileId' => $profiles->firstWhere('id', current_profile()?->id)?->id ?? $profiles->first()->id,
            'paymentsAvailable' => BookingService::paymentsAvailable(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'integer'],
            'service_id' => ['required', 'integer'],
            'slot_id' => ['required', 'integer'],
            'care_profile' => ['required', 'uuid'],
            'reason' => ['nullable', 'string', 'max:1000'],
            'document_ids' => ['nullable', 'array', 'max:10'],
            'document_ids.*' => ['integer'],
            'accept_policy' => ['accepted'],
        ], ['accept_policy.accepted' => 'Bạn cần xác nhận giá và chính sách đổi/hủy.'], ['reason' => 'lý do tư vấn']);

        $profile = CareProfile::where('uuid', $data['care_profile'])->firstOrFail();
        care_access()->authorize($request->user(), $profile, 'appointments.manage');

        $appointment = $this->booking->hold(
            $request->user(), $profile,
            DoctorProfile::findOrFail($data['doctor_id']),
            Service::findOrFail($data['service_id']),
            AvailabilitySlot::findOrFail($data['slot_id']),
            $data['reason'] ?? null, $data['document_ids'] ?? [],
        );

        if ($appointment->status === 'confirmed') {
            return redirect()->route('app.appointments.show', $appointment)->with('success', 'Đã đặt lịch thành công.');
        }

        return redirect()->route('app.appointments.show', $appointment)
            ->with('info', 'Chúng tôi đang giữ chỗ cho bạn trong '.BookingService::HOLD_MINUTES.' phút. Hoàn tất thanh toán để xác nhận lịch.');
    }

    public function show(Request $request, Appointment $appointment, AvailabilityService $availability): View
    {
        $this->authorizeView($request->user(), $appointment);
        $appointment->load(['doctorProfile.clinic', 'careProfile', 'service', 'events.actorUser:id,name', 'bookedByUser:id,name']);

        // Kết quả tư vấn chỉ hiện khi bác sĩ đã ký VÀ chọn chia sẻ, và người xem có quyền xem hồ sơ.
        $canRecords = care_access()->can($request->user(), $appointment->care_profile_id, 'records.view');
        $notes = $canRecords
            ? ConsultationNote::where('appointment_id', $appointment->id)->where('status', 'signed')->where('shared_with_patient', true)->with('doctorUser:id,name')->orderBy('version')->get()
            : collect();
        $plans = $canRecords
            ? CarePlan::where('care_profile_id', $appointment->care_profile_id)->where('status', 'shared')->orderByDesc('shared_at')->limit(3)->get()
            : collect();

        return view('app.appointments.show', [
            'appointment' => $appointment,
            'notes' => $notes,
            'plans' => $plans,
            'canRecords' => $canRecords,
            'refundEligible' => $this->booking->refundEligible($appointment),
            'paymentsAvailable' => BookingService::paymentsAvailable(),
            'rescheduleSlots' => $appointment->status === 'confirmed' && $request->boolean('doi-lich')
                ? $availability->openSlotsByDay($appointment->doctorProfile, 14, $appointment->service->duration_minutes) : null,
        ]);
    }

    public function pay(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeManage($request->user(), $appointment);
        if ($appointment->status !== 'held' || ($appointment->hold_expires_at && $appointment->hold_expires_at->isPast())) {
            return back()->with('warning', 'Thời gian giữ chỗ đã hết. Vui lòng đặt lại khung giờ khác.');
        }
        $url = $this->booking->startPayment($appointment, $request->user());
        if (! $url) {
            return back()->with('warning', 'Thanh toán trực tuyến chưa sẵn sàng trong môi trường này. Lịch hẹn chưa được xác nhận và bạn chưa bị trừ tiền.');
        }

        return redirect()->away($url);
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeManage($request->user(), $appointment);
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:480']]);
        $this->booking->cancel($appointment, $request->user(), $data['reason'] ?? null);

        return redirect()->route('app.appointments.show', $appointment)->with('success', 'Đã hủy lịch hẹn.');
    }

    public function reschedule(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeManage($request->user(), $appointment);
        $data = $request->validate(['slot_id' => ['required', 'integer']]);
        $this->booking->reschedule($appointment, AvailabilitySlot::findOrFail($data['slot_id']), $request->user());

        return redirect()->route('app.appointments.show', $appointment)->with('success', 'Đã đổi lịch hẹn.');
    }

    private function authorizeView(User $user, Appointment $appointment): void
    {
        $ok = (int) $appointment->booked_by_user_id === (int) $user->id && care_access()->hasAccess($user, $appointment->care_profile_id)
            || care_access()->can($user, $appointment->care_profile_id, 'appointments.manage');
        abort_unless($ok, 404);
    }

    private function authorizeManage(User $user, Appointment $appointment): void
    {
        $this->authorizeView($user, $appointment);
        care_access()->authorize($user, $appointment->care_profile_id, 'appointments.manage');
    }
}
