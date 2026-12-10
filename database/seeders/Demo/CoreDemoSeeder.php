<?php

namespace Database\Seeders\Demo;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Care\Models\ConsentGrant;
use App\Modules\Care\Models\EmergencyContact;
use App\Modules\Care\Models\FamilyGroup;
use App\Modules\Care\Models\FamilyInvitation;
use App\Modules\Care\Models\FamilyMembership;
use App\Modules\Identity\Models\Organization;
use App\Modules\Identity\Models\OrganizationMembership;
use App\Support\Demo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Dữ liệu demo lõi: HOÀN TOÀN GIẢ. Email dùng TLD .test, số điện thoại dùng dải +84000… không tồn tại.
 * Các seeder demo khác lấy đối tượng qua Demo::user('caregiver'), CoreDemoSeeder::profile('hoa')…
 */
class CoreDemoSeeder extends Seeder
{
    public const PASSWORD = 'Demo@2026!'; // chỉ cho tài khoản is_demo ở môi trường demo

    public static function profile(string $key): ?CareProfile
    {
        $names = ['hoa' => 'Nguyễn Thị Hoa', 'binh' => 'Lê Văn Bình', 'sau' => 'Trần Thị Sáu'];

        return CareProfile::where('full_name', $names[$key])->where('is_demo', true)->first();
    }

    public static function org(string $slug): ?Organization
    {
        return Organization::where('slug', $slug)->first();
    }

    public function run(): void
    {
        $orgA = Organization::firstOrCreate(['slug' => 'demo-an-tam'], ['name' => 'Phòng khám Demo An Tâm', 'type' => 'clinic', 'service_area' => 'Đà Nẵng (demo)', 'is_demo' => true]);
        $orgB = Organization::firstOrCreate(['slug' => 'demo-binh-an'], ['name' => 'Trung tâm Chăm sóc Demo Bình An', 'type' => 'care_center', 'service_area' => 'Quảng Nam (demo)', 'is_demo' => true]);
        $orgP = Organization::firstOrCreate(['slug' => 'demo-doi-tac'], ['name' => 'Đối tác Demo', 'type' => 'partner', 'is_demo' => true]);

        $n = 0;
        $make = function (string $persona, string $name, array $extra = []) use (&$n) {
            $n++;
            $user = User::firstOrNew(['email' => Demo::email($persona)]);
            $user->forceFill(array_merge([
                'name' => $name,
                'phone' => '+8400000'.str_pad((string) $n, 4, '0', STR_PAD_LEFT),
                'password' => self::PASSWORD,
                'email_verified_at' => now(),
                'phone_verified_at' => now(),
                'onboarded_at' => now(),
                'is_demo' => true,
                'purpose' => 'caregiver',
            ], $extra))->save();

            return $user;
        };

        $thanh = $make('caregiver', 'Lê Minh Thành');
        $hoa = $make('elder', 'Nguyễn Thị Hoa', ['purpose' => 'self', 'elder_mode' => true, 'font_scale' => 'large']);
        $ha = $make('sister', 'Lê Thu Hà');
        $mai = $make('neighbor', 'Phạm Thị Mai');
        $bsAn = $make('doctor', 'Trần Quốc An', ['purpose' => 'doctor', 'active_organization_id' => $orgA->id]);
        $bsLan = $make('doctor2', 'Phạm Ngọc Lan', ['purpose' => 'doctor', 'active_organization_id' => $orgA->id]);
        $dispatch = $make('dispatch', 'Võ Hữu Dũng', ['active_organization_id' => $orgA->id]);
        $orgAdmin = $make('org_admin', 'Đặng Thị Quyên', ['active_organization_id' => $orgA->id]);
        $bsOther = $make('other_doctor', 'Hồ Văn Khác', ['purpose' => 'doctor', 'active_organization_id' => $orgB->id]);
        $otherCaregiver = $make('other_caregiver', 'Trần Văn Tâm');
        $make('admin', 'Quản trị Demo', ['platform_role' => 'danava_admin']);
        $make('commerce_admin', 'Thương mại Demo', ['platform_role' => 'commerce_admin']);
        $ctv = $make('partner', 'Ngô Thị Vy', ['active_organization_id' => $orgP->id]);

        foreach ([
            [$orgA, $bsAn, 'doctor'], [$orgA, $bsLan, 'doctor'], [$orgA, $dispatch, 'dispatcher'], [$orgA, $orgAdmin, 'org_admin'],
            [$orgB, $bsOther, 'doctor'], [$orgP, $ctv, 'partner'],
        ] as [$org, $user, $role]) {
            OrganizationMembership::firstOrCreate(['organization_id' => $org->id, 'user_id' => $user->id, 'role' => $role], ['status' => 'active']);
        }

        // ----- Hồ sơ được chăm sóc -----
        $pHoa = CareProfile::firstOrCreate(['full_name' => 'Nguyễn Thị Hoa', 'is_demo' => true], [
            'owner_user_id' => $hoa->id, 'created_by_user_id' => $thanh->id, 'representation_status' => 'self',
            'preferred_name' => 'Bà Hoa', 'date_of_birth' => now()->subYears(68)->subMonths(4)->toDateString(), 'gender' => 'female',
            'phone' => $hoa->phone, 'address' => 'Số 12 đường Demo, phường Mẫu, Đà Nẵng', 'height_cm' => 154, 'weight_kg' => 52.5,
            'care_goals' => 'Duy trì huyết áp ổn định, đi bộ nhẹ mỗi sáng, ngủ đủ giấc.', 'avatar_tone' => 'rose',
        ]);
        $pBinh = CareProfile::firstOrCreate(['full_name' => 'Lê Văn Bình', 'is_demo' => true], [
            'owner_user_id' => null, 'created_by_user_id' => $thanh->id, 'representation_status' => 'pending_confirmation',
            'preferred_name' => 'Ông Bình', 'date_of_birth' => now()->subYears(72)->subMonths(1)->toDateString(), 'gender' => 'male',
            'address' => 'Số 12 đường Demo, phường Mẫu, Đà Nẵng', 'height_cm' => 165, 'weight_kg' => 61, 'avatar_tone' => 'charcoal',
            'care_goals' => 'Theo dõi đường huyết nhập tay, tái khám định kỳ.',
        ]);
        $pSau = CareProfile::firstOrCreate(['full_name' => 'Trần Thị Sáu', 'is_demo' => true], [
            'owner_user_id' => null, 'created_by_user_id' => $otherCaregiver->id, 'representation_status' => 'confirmed_representative',
            'representation_confirmed_at' => now(), 'organization_id' => $orgB->id,
            'preferred_name' => 'Bà Sáu', 'date_of_birth' => now()->subYears(80)->toDateString(), 'gender' => 'female', 'avatar_tone' => 'plum',
        ]);

        $hoa->forceFill(['active_profile_id' => $pHoa->id])->save();
        $thanh->forceFill(['active_profile_id' => $pHoa->id])->save();
        $otherCaregiver->forceFill(['active_profile_id' => $pSau->id])->save();

        // ----- Nhóm gia đình -----
        $family = FamilyGroup::firstOrCreate(['owner_user_id' => $thanh->id], ['name' => 'Gia đình anh Thành', 'is_demo' => true]);
        foreach ([[$thanh, 'owner', 'Con trai'], [$hoa, 'member', 'Mẹ'], [$ha, 'member', 'Con gái']] as [$user, $role, $rel]) {
            FamilyMembership::firstOrCreate(['family_group_id' => $family->id, 'user_id' => $user->id], ['role' => $role, 'relationship' => $rel, 'status' => 'active', 'joined_at' => now()->subDays(40)]);
        }
        foreach ([$pHoa, $pBinh] as $profile) {
            DB::table('family_group_profiles')->insertOrIgnore(['family_group_id' => $family->id, 'care_profile_id' => $profile->id]);
        }
        $otherFamily = FamilyGroup::firstOrCreate(['owner_user_id' => $otherCaregiver->id], ['name' => 'Gia đình anh Tâm', 'is_demo' => true]);
        FamilyMembership::firstOrCreate(['family_group_id' => $otherFamily->id, 'user_id' => $otherCaregiver->id], ['role' => 'owner', 'status' => 'active', 'joined_at' => now()->subDays(20)]);
        DB::table('family_group_profiles')->insertOrIgnore(['family_group_id' => $otherFamily->id, 'care_profile_id' => $pSau->id]);

        // ----- Consent: mỗi người một bộ scope khác nhau -----
        $grant = function (CareProfile $profile, array $who, array $scopes, array $extra = []) {
            $existing = ConsentGrant::where('care_profile_id', $profile->id)
                ->where('grantee_user_id', $who['user'] ?? null)
                ->where('grantee_organization_id', $who['org'] ?? null)
                ->first();
            if ($existing) {
                return $existing;
            }
            $grant = ConsentGrant::create(array_merge([
                'care_profile_id' => $profile->id,
                'grantee_type' => 'family',
                'grantee_user_id' => $who['user'] ?? null,
                'grantee_organization_id' => $who['org'] ?? null,
                'status' => 'active',
                'granted_by_user_id' => $profile->owner_user_id ?? $profile->created_by_user_id,
                'granted_at' => now()->subDays(30),
            ], $extra));
            foreach ($scopes as $scope) {
                DB::table('consent_grant_scopes')->insert(['consent_grant_id' => $grant->id, 'scope' => $scope]);
            }
            DB::table('consent_events')->insert(['consent_grant_id' => $grant->id, 'action' => 'granted', 'actor_user_id' => $grant->granted_by_user_id, 'details' => json_encode(['scopes' => $scopes]), 'created_at' => now()->subDays(30)]);

            return $grant;
        };

        $grant($pHoa, ['user' => $thanh->id], ['metrics.view', 'records.view', 'alerts.receive', 'medications.manage', 'tasks.manage', 'devices.manage', 'appointments.manage', 'profile.manage', 'data.export'],
            ['relationship' => 'Con trai', 'is_primary_recipient' => true, 'alert_priority' => 1, 'purpose' => 'Chăm sóc hằng ngày']);
        $grant($pHoa, ['user' => $ha->id], ['metrics.view', 'alerts.receive'],
            ['relationship' => 'Con gái', 'alert_priority' => 2, 'purpose' => 'Theo dõi và hỗ trợ khi cần']);
        $grant($pHoa, ['user' => $mai->id], ['alerts.receive'],
            ['grantee_type' => 'supporter', 'relationship' => 'Hàng xóm', 'alert_priority' => 3, 'purpose' => 'Hỗ trợ tại chỗ khi có SOS', 'expires_at' => now()->addMonths(6)]);
        $grant($pHoa, ['user' => $bsAn->id], ['metrics.view', 'records.view'],
            ['grantee_type' => 'doctor', 'relationship' => 'Bác sĩ theo dõi', 'purpose' => 'Theo dõi sức khỏe định kỳ']);
        $grant($pHoa, ['org' => $orgA->id], ['alerts.receive'],
            ['grantee_type' => 'organization', 'relationship' => 'Điều phối', 'purpose' => 'Hỗ trợ điều phối khi có SOS (demo)']);
        $grant($pBinh, ['user' => $ha->id], ['metrics.view'], ['relationship' => 'Con gái']);
        $grant($pSau, ['user' => $bsOther->id], ['metrics.view', 'records.view'], ['grantee_type' => 'doctor', 'relationship' => 'Bác sĩ theo dõi']);

        foreach ([[$pHoa, $orgA, $bsAn], [$pSau, $orgB, $bsOther]] as [$profile, $org, $doctor]) {
            DB::table('care_assignments')->updateOrInsert(
                ['care_profile_id' => $profile->id, 'organization_id' => $org->id, 'assignee_user_id' => $doctor->id, 'role' => 'doctor'],
                ['status' => 'active', 'starts_at' => now()->subDays(30), 'created_at' => now(), 'updated_at' => now()],
            );
        }
        DB::table('care_assignments')->updateOrInsert(
            ['care_profile_id' => $pHoa->id, 'organization_id' => $orgA->id, 'assignee_user_id' => null, 'role' => 'dispatch'],
            ['status' => 'active', 'starts_at' => now()->subDays(30), 'created_at' => now(), 'updated_at' => now()],
        );

        // ----- Liên hệ khẩn cấp -----
        foreach ([[$pHoa, $thanh, 'Lê Minh Thành', 'Con trai', 1], [$pHoa, $ha, 'Lê Thu Hà', 'Con gái', 2], [$pHoa, $mai, 'Cô Mai (hàng xóm)', 'Hàng xóm', 3], [$pBinh, $thanh, 'Lê Minh Thành', 'Con trai', 1]] as [$profile, $user, $name, $rel, $priority]) {
            EmergencyContact::firstOrCreate(['care_profile_id' => $profile->id, 'user_id' => $user->id], ['name' => $name, 'phone' => $user->phone, 'relationship' => $rel, 'priority' => $priority, 'is_verified' => true]);
        }

        // ----- Một lời mời đang chờ -----
        FamilyInvitation::firstOrCreate(['token_hash' => hash('sha256', 'demo-invite-token')], [
            'family_group_id' => $family->id, 'care_profile_id' => $pBinh->id, 'invited_by_user_id' => $thanh->id,
            'channel' => 'link', 'relationship' => 'Cháu', 'scopes' => ['metrics.view'], 'status' => 'pending', 'expires_at' => now()->addDays(2),
        ]);
    }
}
