<?php

namespace App\Modules\Care\Services;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Care\Models\EmergencyContact;
use App\Modules\Care\Models\FamilyGroup;
use App\Modules\Care\Models\FamilyMembership;
use Illuminate\Support\Facades\DB;

class CareProfileService
{
    public function __construct(private CareAccess $access) {}

    /**
     * Tạo hồ sơ chăm sóc. $forSelf = hồ sơ của chính người dùng; ngược lại là hồ sơ người thân
     * (người tạo ở trạng thái chờ xác nhận đại diện cho tới khi chủ hồ sơ hoặc quy trình xác nhận hoàn tất).
     */
    public function create(User $user, array $data, bool $forSelf): CareProfile
    {
        return DB::transaction(function () use ($user, $data, $forSelf) {
            $profile = CareProfile::create([
                'owner_user_id' => $forSelf ? $user->id : null,
                'created_by_user_id' => $user->id,
                'representation_status' => $forSelf ? 'self' : 'pending_confirmation',
                'full_name' => $data['full_name'],
                'preferred_name' => $data['preferred_name'] ?? null,
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'gender' => $data['gender'] ?? null,
                'phone' => phone_e164($data['phone'] ?? null),
                'address' => $data['address'] ?? null,
                'avatar_tone' => $data['avatar_tone'] ?? 'rose',
                'timezone' => $user->timezone,
                'is_demo' => (bool) $user->is_demo,
            ]);

            $group = $this->familyGroupFor($user);
            DB::table('family_group_profiles')->insertOrIgnore([
                'family_group_id' => $group->id,
                'care_profile_id' => $profile->id,
            ]);

            if (! empty($data['emergency_name']) && ! empty($data['emergency_phone']) && ($phone = phone_e164($data['emergency_phone']))) {
                EmergencyContact::create([
                    'care_profile_id' => $profile->id,
                    'name' => $data['emergency_name'],
                    'phone' => $phone,
                    'relationship' => $data['emergency_relationship'] ?? null,
                    'priority' => 1,
                ]);
            }

            if ($user->active_profile_id === null) {
                $user->forceFill(['active_profile_id' => $profile->id])->save();
            }

            $this->access->flush($user->id);
            audit('care_profile.created', $profile, ['for_self' => $forSelf]);

            return $profile;
        });
    }

    /** Nhóm gia đình do người dùng làm chủ (tạo nếu chưa có). */
    public function familyGroupFor(User $user): FamilyGroup
    {
        $group = FamilyGroup::where('owner_user_id', $user->id)->first();
        if ($group) {
            return $group;
        }

        $group = FamilyGroup::create([
            'name' => 'Gia đình '.$user->firstName(),
            'owner_user_id' => $user->id,
            'is_demo' => (bool) $user->is_demo,
        ]);
        FamilyMembership::create([
            'family_group_id' => $group->id,
            'user_id' => $user->id,
            'role' => 'owner',
            'status' => 'active',
            'joined_at' => now(),
        ]);

        return $group;
    }
}
