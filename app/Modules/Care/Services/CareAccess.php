<?php

namespace App\Modules\Care\Services;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Nguồn sự thật duy nhất cho quyền truy cập hồ sơ được chăm sóc.
 *
 * Mọi controller / Livewire action / API / job / export đều phải hỏi lớp này,
 * không tự suy quyền từ session hay tham số client. Kết quả được tính lại mỗi
 * request (và mỗi lần gọi flush()), nên thu hồi quyền có hiệu lực ngay ở request kế tiếp.
 */
class CareAccess
{
    public const OWNER = 'owner';

    public const REPRESENTATIVE = 'representative';

    public const REPRESENTATIVE_PENDING = 'representative_pending';

    /** Scope nhạy cảm mà người tạo hồ sơ chưa được xác nhận đại diện thì không có. */
    private const PENDING_BLOCKED = ['location.view', 'data.export'];

    /** @var array<int, array<int, array{via:string, scopes:array<int,string>, relationship:?string}>> */
    private array $cache = [];

    public function flush(?int $userId = null): void
    {
        if ($userId === null) {
            $this->cache = [];
        } else {
            unset($this->cache[$userId]);
        }
    }

    /** @return array<int, string> */
    public static function allScopes(): array
    {
        return array_keys(config('danava.scopes'));
    }

    /**
     * Bản đồ quyền của một người dùng: profile_id => [via, scopes, relationship].
     *
     * @return array<int, array{via:string, scopes:array<int,string>, relationship:?string}>
     */
    public function map(User $user): array
    {
        if (isset($this->cache[$user->id])) {
            return $this->cache[$user->id];
        }

        $map = [];
        $all = self::allScopes();
        $now = now();

        // 1) Chính chủ hồ sơ.
        foreach (DB::table('care_profiles')->where('owner_user_id', $user->id)->where('status', 'active')->pluck('id') as $id) {
            $map[(int) $id] = ['via' => self::OWNER, 'scopes' => $all, 'relationship' => 'Chính chủ'];
        }

        // 2) Người tạo hồ sơ khi người được chăm sóc chưa có tài khoản.
        $created = DB::table('care_profiles')
            ->where('created_by_user_id', $user->id)
            ->whereNull('owner_user_id')
            ->where('status', 'active')
            ->get(['id', 'representation_status']);
        foreach ($created as $row) {
            $confirmed = $row->representation_status === 'confirmed_representative';
            $map[(int) $row->id] = [
                'via' => $confirmed ? self::REPRESENTATIVE : self::REPRESENTATIVE_PENDING,
                'scopes' => $confirmed ? $all : array_values(array_diff($all, self::PENDING_BLOCKED)),
                'relationship' => null,
            ];
        }

        // 3) Quyền được cấp trực tiếp cho người dùng (gia đình, người hỗ trợ, bác sĩ).
        $grants = DB::table('consent_grants as g')
            ->join('consent_grant_scopes as s', 's.consent_grant_id', '=', 'g.id')
            ->join('care_profiles as p', 'p.id', '=', 'g.care_profile_id')
            ->where('g.grantee_user_id', $user->id)
            ->where('g.status', 'active')
            ->where('p.status', 'active')
            ->where(fn ($q) => $q->whereNull('g.expires_at')->orWhere('g.expires_at', '>', $now))
            ->get(['g.id', 'g.care_profile_id', 'g.grantee_type', 'g.relationship', 's.scope']);

        $doctorProfileIds = null;
        foreach ($grants as $row) {
            $pid = (int) $row->care_profile_id;
            if (isset($map[$pid]) && in_array($map[$pid]['via'], [self::OWNER, self::REPRESENTATIVE], true)) {
                continue;
            }
            if ($row->grantee_type === 'doctor') {
                // Bác sĩ cần ĐỒNG THỜI consent của hồ sơ và phân công còn hiệu lực.
                $doctorProfileIds ??= $this->activeAssignmentProfileIds($user->id, 'doctor');
                if (! in_array($pid, $doctorProfileIds, true)) {
                    continue;
                }
            }
            $map[$pid] ??= ['via' => $row->grantee_type, 'scopes' => [], 'relationship' => $row->relationship];
            if (! in_array($row->scope, $map[$pid]['scopes'], true)) {
                $map[$pid]['scopes'][] = $row->scope;
            }
            $map[$pid]['relationship'] ??= $row->relationship;
        }

        // 4) Quyền cấp cho tổ chức: chỉ nhân sự điều phối của đúng tổ chức đó được dùng.
        $dispatchOrgIds = $user->organizationIdsWithRole('dispatcher');
        if ($dispatchOrgIds) {
            $orgGrants = DB::table('consent_grants as g')
                ->join('consent_grant_scopes as s', 's.consent_grant_id', '=', 'g.id')
                ->join('care_profiles as p', 'p.id', '=', 'g.care_profile_id')
                ->whereIn('g.grantee_organization_id', $dispatchOrgIds)
                ->whereNull('g.grantee_user_id')
                ->where('g.status', 'active')
                ->where('p.status', 'active')
                ->where(fn ($q) => $q->whereNull('g.expires_at')->orWhere('g.expires_at', '>', $now))
                ->get(['g.care_profile_id', 's.scope']);
            foreach ($orgGrants as $row) {
                $pid = (int) $row->care_profile_id;
                $map[$pid] ??= ['via' => 'dispatch', 'scopes' => [], 'relationship' => 'Điều phối'];
                if (! in_array($row->scope, $map[$pid]['scopes'], true)) {
                    $map[$pid]['scopes'][] = $row->scope;
                }
            }
        }

        // 5) Truy cập hỗ trợ đặc biệt: có lý do, thời hạn, chỉ đọc.
        if ($user->isPlatformAdmin()) {
            $support = DB::table('support_access_grants')
                ->where('admin_user_id', $user->id)
                ->whereNull('revoked_at')
                ->where('expires_at', '>', $now)
                ->pluck('care_profile_id');
            foreach ($support as $pid) {
                $map[(int) $pid] ??= ['via' => 'support', 'scopes' => ['metrics.view', 'records.view'], 'relationship' => 'Hỗ trợ DANAVA'];
            }
        }

        return $this->cache[$user->id] = $map;
    }

    /** @return array<int, int> */
    private function activeAssignmentProfileIds(int $userId, string $role): array
    {
        return DB::table('care_assignments')
            ->where('assignee_user_id', $userId)
            ->where('role', $role)
            ->where('status', 'active')
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->pluck('care_profile_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public function hasAccess(User $user, CareProfile|int $profile): bool
    {
        return isset($this->map($user)[$this->id($profile)]);
    }

    public function can(User $user, CareProfile|int $profile, string $scope): bool
    {
        $entry = $this->map($user)[$this->id($profile)] ?? null;

        return $entry !== null && in_array($scope, $entry['scopes'], true);
    }

    /** Dừng request với 403 nếu thiếu quyền. Dùng trong controller/Livewire action/API. */
    public function authorize(User $user, CareProfile|int $profile, ?string $scope = null): void
    {
        $ok = $scope === null ? $this->hasAccess($user, $profile) : $this->can($user, $profile, $scope);
        if (! $ok) {
            throw new HttpException(403, 'Bạn không có quyền thực hiện thao tác này với hồ sơ đang chọn.');
        }
    }

    /** @return array<int, string> */
    public function scopes(User $user, CareProfile|int $profile): array
    {
        return $this->map($user)[$this->id($profile)]['scopes'] ?? [];
    }

    public function via(User $user, CareProfile|int $profile): ?string
    {
        return $this->map($user)[$this->id($profile)]['via'] ?? null;
    }

    public function relationship(User $user, CareProfile|int $profile): ?string
    {
        return $this->map($user)[$this->id($profile)]['relationship'] ?? null;
    }

    /** Chủ hồ sơ hoặc người đại diện (kể cả đang chờ xác nhận) được quản lý chia sẻ. */
    public function canManageConsent(User $user, CareProfile|int $profile): bool
    {
        return in_array($this->via($user, $profile), [self::OWNER, self::REPRESENTATIVE, self::REPRESENTATIVE_PENDING], true);
    }

    /** Người đại diện chưa xác nhận không được cấp scope nhạy cảm cho người khác. */
    public function canGrantScope(User $user, CareProfile|int $profile, string $scope): bool
    {
        $via = $this->via($user, $profile);
        if (in_array($via, [self::OWNER, self::REPRESENTATIVE], true)) {
            return true;
        }
        if ($via === self::REPRESENTATIVE_PENDING) {
            // Tên scope có dấu chấm nên không dùng được cú pháp config('a.b.c').
            return ! (config('danava.scopes')[$scope]['sensitive'] ?? true);
        }

        return false;
    }

    /** @return array<int, int> */
    public function profileIds(User $user, ?string $scope = null): array
    {
        $ids = [];
        foreach ($this->map($user) as $pid => $entry) {
            if ($scope === null || in_array($scope, $entry['scopes'], true)) {
                $ids[] = $pid;
            }
        }

        return $ids;
    }

    /** @return Collection<int, CareProfile> */
    public function profiles(User $user, ?string $scope = null): Collection
    {
        $ids = $this->profileIds($user, $scope);

        return $ids ? CareProfile::whereIn('id', $ids)->orderBy('id')->get() : collect();
    }

    /**
     * Những người dùng đang có một scope với hồ sơ (để phân phối cảnh báo, hiển thị "ai đang có quyền").
     *
     * @return Collection<int, object{user_id:int, relationship:?string, is_primary_recipient:bool, alert_priority:?int, grantee_type:string}>
     */
    public function granteesWithScope(int $profileId, string $scope): Collection
    {
        return DB::table('consent_grants as g')
            ->join('consent_grant_scopes as s', 's.consent_grant_id', '=', 'g.id')
            ->where('g.care_profile_id', $profileId)
            ->whereNotNull('g.grantee_user_id')
            ->where('g.status', 'active')
            ->where(fn ($q) => $q->whereNull('g.expires_at')->orWhere('g.expires_at', '>', now()))
            ->where('s.scope', $scope)
            ->orderByRaw('g.is_primary_recipient desc, COALESCE(g.alert_priority, 999) asc, g.id asc')
            ->get(['g.grantee_user_id as user_id', 'g.relationship', 'g.is_primary_recipient', 'g.alert_priority', 'g.grantee_type']);
    }

    private function id(CareProfile|int $profile): int
    {
        return $profile instanceof CareProfile ? (int) $profile->id : $profile;
    }
}
