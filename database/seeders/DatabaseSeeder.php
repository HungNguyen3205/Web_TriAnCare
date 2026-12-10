<?php

namespace Database\Seeders;

use App\Support\Demo;
use Illuminate\Database\Seeder;

/**
 * - System\*  : dữ liệu tham chiếu cần cho mọi môi trường (role, permission, provider ở trạng thái "chưa cấu hình"...).
 * - Demo\*    : dữ liệu giả có nhãn is_demo, CHỈ chạy khi DANAVA_DEMO_MODE=true và không phải production.
 * Mỗi module tự sở hữu seeder của mình; file nào tồn tại thì được gọi theo thứ tự dưới đây.
 */
class DatabaseSeeder extends Seeder
{
    private const SYSTEM = ['Core', 'Devices', 'Alerts', 'Clinical', 'Community', 'Commerce'];

    private const DEMO = ['Core', 'Health', 'Care', 'Clinical', 'Community', 'Commerce', 'Admin'];

    public function run(): void
    {
        foreach (self::SYSTEM as $name) {
            $class = "Database\\Seeders\\System\\{$name}SystemSeeder";
            if (class_exists($class)) {
                $this->call($class);
            }
        }

        if (! Demo::enabled()) {
            $this->command?->info('Demo mode tắt (hoặc production): bỏ qua dữ liệu demo.');

            return;
        }

        foreach (self::DEMO as $name) {
            $class = "Database\\Seeders\\Demo\\{$name}DemoSeeder";
            if (class_exists($class)) {
                $this->call($class);
            }
        }
    }
}
