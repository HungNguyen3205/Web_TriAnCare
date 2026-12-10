<?php

namespace Tests\Concerns;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Support\Demo;
use Database\Seeders\Demo\CoreDemoSeeder;
use Database\Seeders\System\CoreSystemSeeder;

/**
 * Seed dữ liệu demo lõi cho feature test (role/permission + gia đình demo + hai tổ chức).
 * Dùng cùng RefreshDatabase. Module seed thêm seeder của riêng mình nếu cần.
 */
trait SeedsCoreDemo
{
    protected function seedCore(): void
    {
        $this->seed([CoreSystemSeeder::class, CoreDemoSeeder::class]);
        care_access()->flush();
    }

    protected function demoUser(string $persona): User
    {
        return Demo::user($persona) ?? throw new \RuntimeException("Thiếu tài khoản demo: {$persona}");
    }

    /** hoa | binh | sau */
    protected function demoProfile(string $key): CareProfile
    {
        return CoreDemoSeeder::profile($key) ?? throw new \RuntimeException("Thiếu hồ sơ demo: {$key}");
    }

    /** Đăng nhập persona và chọn hồ sơ đang hoạt động. */
    protected function actingAsDemo(string $persona, ?string $profileKey = null): User
    {
        $user = $this->demoUser($persona);
        if ($profileKey) {
            $user->forceFill(['active_profile_id' => $this->demoProfile($profileKey)->id])->save();
        }
        care_access()->flush();
        $this->actingAs($user);

        return $user;
    }
}
