<?php

namespace App\Modules\Clinical\Console;

use App\Modules\Clinical\Models\Appointment;
use App\Modules\Messaging\Services\Notifier;
use Illuminate\Console\Command;

class RemindAppointments extends Command
{
    protected $signature = 'appointments:remind {--hours=24 : Nhắc trước bao nhiêu giờ}';

    protected $description = 'Nhắc lịch hẹn sắp tới cho người đặt và bác sĩ (mỗi lịch một lần)';

    public function handle(Notifier $notifier): int
    {
        $sent = 0;
        Appointment::where('status', 'confirmed')->whereNull('reminder_sent_at')
            ->whereBetween('starts_at', [now(), now()->addHours((int) $this->option('hours'))])
            ->with('doctorProfile.user', 'bookedByUser', 'careProfile')->orderBy('id')->limit(200)->get()
            ->each(function (Appointment $appointment) use ($notifier, &$sent) {
                // Điều kiện nguyên tử để cron chạy chồng không nhắc hai lần.
                $claimed = Appointment::whereKey($appointment->id)->whereNull('reminder_sent_at')->update(['reminder_sent_at' => now()]);
                if (! $claimed) {
                    return;
                }
                $when = fmt_time($appointment->starts_at);
                if ($appointment->bookedByUser) {
                    $notifier->send($appointment->bookedByUser, 'appointment', 'Nhắc lịch hẹn',
                        "Lịch với {$appointment->doctorProfile->titledName()} cho {$appointment->careProfile->displayName()} lúc {$when}.",
                        route('app.appointments.show', $appointment),
                        ['icon' => 'calendar-clock', 'care_profile_id' => $appointment->care_profile_id, 'dedupe_key' => "appt-remind-{$appointment->id}", 'lock_screen' => 'Bạn có lịch hẹn sắp tới.']);
                }
                if ($appointment->doctorProfile->user) {
                    $notifier->send($appointment->doctorProfile->user, 'appointment', 'Nhắc lịch hẹn', "Lịch {$appointment->code} lúc {$when}.",
                        route('doctor.appointments.show', $appointment), ['icon' => 'calendar-clock', 'dedupe_key' => "appt-remind-doc-{$appointment->id}"]);
                }
                $sent++;
            });

        $this->info("Đã nhắc {$sent} lịch hẹn.");

        return self::SUCCESS;
    }
}
