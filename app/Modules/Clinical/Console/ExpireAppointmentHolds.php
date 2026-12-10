<?php

namespace App\Modules\Clinical\Console;

use App\Modules\Clinical\Services\BookingService;
use Illuminate\Console\Command;

class ExpireAppointmentHolds extends Command
{
    protected $signature = 'appointments:expire-holds';

    protected $description = 'Giải phóng các giữ chỗ lịch hẹn đã quá hạn (chạy lặp an toàn)';

    public function handle(BookingService $booking): int
    {
        $this->info('Đã giải phóng '.$booking->expireHolds().' giữ chỗ.');

        return self::SUCCESS;
    }
}
