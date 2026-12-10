<?php

namespace App\Modules\Clinical;

use App\Modules\Clinical\Console\ExpireAppointmentHolds;
use App\Modules\Clinical\Console\RemindAppointments;
use App\Modules\Clinical\Services\BookingService;
use App\Modules\Commerce\Events\PaymentRefunded;
use App\Modules\Commerce\Events\PaymentSucceeded;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\ServiceProvider;

class ClinicalServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Cùng một sự kiện thanh toán: lịch hẹn phản ứng nhất quán với order/membership.
        Event::listen(PaymentSucceeded::class, function (PaymentSucceeded $event) {
            if ($event->payment->payable_type === 'appointment') {
                app(BookingService::class)->handlePaid($event->payment);
            }
        });
        Event::listen(PaymentRefunded::class, function (PaymentRefunded $event) {
            if ($event->payment->payable_type === 'appointment') {
                app(BookingService::class)->handleRefunded($event->payment);
            }
        });

        if ($this->app->runningInConsole()) {
            $this->commands([ExpireAppointmentHolds::class, RemindAppointments::class]);
            $this->app->booted(function () {
                Schedule::command('appointments:expire-holds')->everyMinute()->withoutOverlapping(5);
                Schedule::command('appointments:remind')->everyFiveMinutes()->withoutOverlapping(10);
            });
        }
    }
}
