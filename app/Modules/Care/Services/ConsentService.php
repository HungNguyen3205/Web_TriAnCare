<?php

namespace App\Modules\Care\Services;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Care\Models\ConsentGrant;
use App\Modules\Care\Models\FamilyInvitation;
use App\Modules\Care\Models\FamilyMembership;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Cấp, sửa, thu hồi quyền truy cập hồ sơ. Mọi thay đổi có lịch sử (consent_events) và audit.
 */
class ConsentService
{
    public const OWNER_CLAIM = '__owner_claim__';

    public function __construct(private CareAccess $access) {}

    /**
     * Lọc danh sách scope người cấp được phép trao (server-side).
     *
     * @param  array<int, string>  $scopes
     * @return array<int, string>
     */
    public function grantableScopes(User $actor, CareProfile $profile, array $scopes): array
    {
        $valid = array_values(array_intersect(CareAccess::allScopes(), $scopes));
        foreach ($valid as $scope) {
            if (! $this->access->canGrantScope($actor, $profile, $scope)) {
                $label = config('danava.scopes')[$scope]['label'];
                throw ValidationException::withMessages([
                    'scopes' => "Bạn chưa thể cấp quyền “{$label}”. Hồ sơ cần được chủ hồ sơ hoặc người đại diện đã xác nhận cấp quyền này.",
                ]);
            }
        }

        return $valid;
    }

    /** @return array{0: FamilyInvitation, 1: string} lời mời và token thô (chỉ hiển thị một lần) */
    public function invite(User $actor, CareProfile $profile, int $familyGroupId, array $data): array
    {
        abort_unless($this->access->canManageConsent($actor, $profile), 403);

        $ownerClaim = ($data['kind'] ?? 'share') === 'owner_claim';
        if ($ownerClaim && $profile->owner_user_id !== null) {
            throw ValidationException::withMessages(['kind' => 'Hồ sơ này đã có chủ tài khoản.']);
        }
        $scopes = $ownerClaim ? [self::OWNER_CLAIM] : $this->grantableScopes($actor, $profile, $data['scopes'] ?? []);
        if (! $scopes) {
            throw ValidationException::withMessages(['scopes' => 'Hãy chọn ít nhất một quyền để chia sẻ.']);
        }

        $token = Str::random(48);
        $invitation = FamilyInvitation::create([
            'family_group_id' => $familyGroupId,
            'care_profile_id' => $profile->id,
            'invited_by_user_id' => $actor->id,
            'token_hash' => hash('sha256', $token),
            'channel' => $data['channel'] ?? 'link',
            'target' => $data['target'] ?? null,
            'relationship' => $data['relationship'] ?? null,
            'scopes' => $scopes,
            'status' => 'pending',
            'expires_at' => now()->addHours((int) config('danava.invitation_ttl_hours')),
        ]);
        audit('family.invited', $invitation, ['scopes' => $scopes, 'channel' => $invitation->channel], $profile->id);

        return [$invitation, $token];
    }

    public function findInvitation(string $token): ?FamilyInvitation
    {
        return FamilyInvitation::where('token_hash', hash('sha256', $token))->first();
    }

    /** Chấp nhận lời mời: dùng một lần, kiểm hạn và trạng thái trong transaction có khóa. */
    public function accept(User $user, string $token): FamilyInvitation
    {
        return DB::transaction(function () use ($user, $token) {
            $invitation = FamilyInvitation::where('token_hash', hash('sha256', $token))->lockForUpdate()->first();

            if (! $invitation || $invitation->status !== 'pending') {
                throw ValidationException::withMessages(['invitation' => 'Lời mời không còn hiệu lực.']);
            }
            if ($invitation->expires_at->isPast()) {
                $invitation->update(['status' => 'expired']);
                throw ValidationException::withMessages(['invitation' => 'Lời mời đã hết hạn. Hãy nhờ người mời gửi lại.']);
            }
            if ($invitation->invited_by_user_id === $user->id) {
                throw ValidationException::withMessages(['invitation' => 'Bạn không thể tự chấp nhận lời mời do chính mình tạo.']);
            }

            $profile = CareProfile::findOrFail($invitation->care_profile_id);
            $scopes = $invitation->scopes ?? [];

            FamilyMembership::updateOrCreate(
                ['family_group_id' => $invitation->family_group_id, 'user_id' => $user->id],
                ['relationship' => $invitation->relationship, 'status' => 'active', 'joined_at' => now(), 'left_at' => null],
            );

            if ($scopes === [self::OWNER_CLAIM]) {
                // Người được chăm sóc nhận lại hồ sơ của chính mình.
                if ($profile->owner_user_id !== null) {
                    throw ValidationException::withMessages(['invitation' => 'Hồ sơ này đã có chủ tài khoản.']);
                }
                $creatorId = $profile->created_by_user_id;
                $profile->update(['owner_user_id' => $user->id, 'representation_status' => 'self', 'representation_confirmed_at' => now()]);
                // Người tạo trước đó giữ quyền chăm sóc thường ngày qua một grant rõ ràng; chủ hồ sơ có thể sửa/thu hồi.
                if ($creatorId && $creatorId !== $user->id) {
                    $this->createGrant($profile, $creatorId, config('danava.scope_presets.family_close'), [
                        'relationship' => 'Người chăm sóc', 'granted_by_user_id' => $user->id, 'is_primary_recipient' => true, 'alert_priority' => 1,
                    ]);
                }
                audit('care_profile.owner_claimed', $profile);
            } else {
                $this->createGrant($profile, $user->id, $scopes, [
                    'relationship' => $invitation->relationship,
                    'granted_by_user_id' => $invitation->invited_by_user_id,
                    'grantee_type' => $scopes === ['alerts.receive'] ? 'supporter' : 'family',
                ]);
            }

            $invitation->update(['status' => 'accepted', 'accepted_by_user_id' => $user->id, 'responded_at' => now()]);
            if ($user->active_profile_id === null) {
                $user->forceFill(['active_profile_id' => $profile->id])->save();
            }
            $this->access->flush();
            audit('family.invitation_accepted', $invitation, [], $profile->id);

            return $invitation;
        });
    }

    /** @param array<int, string> $scopes */
    public function createGrant(CareProfile $profile, int $granteeUserId, array $scopes, array $attributes = []): ConsentGrant
    {
        $grant = ConsentGrant::where('care_profile_id', $profile->id)->where('grantee_user_id', $granteeUserId)
            ->whereIn('status', ['active', 'pending'])->first();

        if (! $grant) {
            $grant = ConsentGrant::create(array_merge([
                'care_profile_id' => $profile->id,
                'grantee_type' => 'family',
                'grantee_user_id' => $granteeUserId,
                'status' => 'active',
                'granted_at' => now(),
                'consent_version' => '2026-12',
            ], $attributes));
            $this->event($grant, 'granted', ['scopes' => $scopes], $attributes['granted_by_user_id'] ?? null);
        }
        $this->syncScopes($grant, array_unique(array_merge($this->scopesOf($grant), $scopes)));

        return $grant;
    }

    /** @param array<int, string> $scopes */
    public function update(User $actor, ConsentGrant $grant, array $scopes, array $attributes): void
    {
        $profile = $grant->careProfile;
        abort_unless($this->access->canManageConsent($actor, $profile), 403);

        $before = $this->scopesOf($grant);
        $added = array_diff($scopes, $before);
        $scopes = array_values(array_intersect(CareAccess::allScopes(), $scopes));
        $this->grantableScopes($actor, $profile, array_values($added));
        if (! $scopes) {
            throw ValidationException::withMessages(['scopes' => 'Cần giữ ít nhất một quyền. Nếu muốn dừng chia sẻ, hãy dùng "Thu hồi quyền".']);
        }

        DB::transaction(function () use ($actor, $grant, $scopes, $attributes, $before, $profile) {
            if (! empty($attributes['is_primary_recipient'])) {
                ConsentGrant::where('care_profile_id', $profile->id)->where('id', '!=', $grant->id)->update(['is_primary_recipient' => false]);
            }
            $grant->update([
                'relationship' => $attributes['relationship'] ?? $grant->relationship,
                'expires_at' => $attributes['expires_at'] ?? null,
                'is_primary_recipient' => (bool) ($attributes['is_primary_recipient'] ?? false),
                'alert_priority' => $attributes['alert_priority'] ?? null,
            ]);
            $this->syncScopes($grant, $scopes);
            $this->event($grant, 'scopes_changed', ['before' => $before, 'after' => $scopes], $actor->id);
        });

        $this->access->flush();
        audit('consent.updated', $grant, ['scopes' => $scopes]);
    }

    /** Thu hồi: có hiệu lực ở request kế tiếp của người bị thu hồi (quyền được tính lại mỗi request). */
    public function revoke(User $actor, ConsentGrant $grant): void
    {
        $isSelf = $grant->grantee_user_id === $actor->id;
        abort_unless($isSelf || $this->access->canManageConsent($actor, $grant->careProfile), 403);

        $grant->update(['status' => 'revoked', 'revoked_at' => now(), 'revoked_by_user_id' => $actor->id, 'is_primary_recipient' => false]);
        $this->event($grant, 'revoked', ['by_self' => $isSelf], $actor->id);

        // Gỡ hồ sơ đang chọn của người bị thu hồi và hủy các link chia sẻ họ đã tạo cho hồ sơ này.
        if ($grant->grantee_user_id) {
            DB::table('users')->where('id', $grant->grantee_user_id)->where('active_profile_id', $grant->care_profile_id)->update(['active_profile_id' => null]);
            DB::table('share_links')->where('care_profile_id', $grant->care_profile_id)->where('created_by_user_id', $grant->grantee_user_id)
                ->whereNull('revoked_at')->update(['revoked_at' => now()]);
        }

        $this->access->flush();
        audit('consent.revoked', $grant, ['by_self' => $isSelf]);
    }

    /** @return array<int, string> */
    public function scopesOf(ConsentGrant $grant): array
    {
        return DB::table('consent_grant_scopes')->where('consent_grant_id', $grant->id)->pluck('scope')->all();
    }

    /** @param array<int, string> $scopes */
    private function syncScopes(ConsentGrant $grant, array $scopes): void
    {
        DB::table('consent_grant_scopes')->where('consent_grant_id', $grant->id)->delete();
        DB::table('consent_grant_scopes')->insert(array_map(fn ($s) => ['consent_grant_id' => $grant->id, 'scope' => $s], array_values($scopes)));
    }

    private function event(ConsentGrant $grant, string $action, array $details, ?int $actorId): void
    {
        DB::table('consent_events')->insert([
            'consent_grant_id' => $grant->id, 'action' => $action, 'actor_user_id' => $actorId,
            'details' => json_encode($details, JSON_UNESCAPED_UNICODE), 'created_at' => now(),
        ]);
    }
}
