<?php

namespace App\Models;

use App\Modules\Care\Models\CareProfile;
use App\Modules\Care\Models\ConsentGrant;
use App\Modules\Care\Models\FamilyMembership;
use App\Modules\Identity\Models\Organization;
use App\Modules\Identity\Models\OrganizationMembership;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $guarded = ['id', 'platform_role'];

    protected $hidden = ['password', 'remember_token', 'mfa_secret'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'mfa_confirmed_at' => 'datetime',
            'onboarded_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'mfa_secret' => 'encrypted',
            'elder_mode' => 'boolean',
            'reduce_motion' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }

    // ----- Quan hệ -----

    public function ownedProfiles(): HasMany
    {
        return $this->hasMany(CareProfile::class, 'owner_user_id');
    }

    public function activeProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'active_profile_id');
    }

    public function consentGrants(): HasMany
    {
        return $this->hasMany(ConsentGrant::class, 'grantee_user_id');
    }

    public function familyMemberships(): HasMany
    {
        return $this->hasMany(FamilyMembership::class);
    }

    public function organizationMemberships(): HasMany
    {
        return $this->hasMany(OrganizationMembership::class);
    }

    public function activeOrganization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'active_organization_id');
    }

    // ----- Vai trò (luôn kiểm ở server) -----

    public function isPlatformAdmin(): bool
    {
        return $this->platform_role === 'danava_admin';
    }

    /** Quản trị nền tảng theo mảng: commerce_admin / content_admin không đọc được dữ liệu sức khỏe. */
    public function hasPlatformRole(string ...$roles): bool
    {
        return $this->platform_role !== null && in_array($this->platform_role, $roles, true);
    }

    /** @return array<int, array{organization_id:int, role:string}> */
    public function orgRoles(): array
    {
        return once(fn () => $this->organizationMemberships()
            ->where('status', 'active')
            ->get(['organization_id', 'role'])
            ->map(fn ($m) => ['organization_id' => (int) $m->organization_id, 'role' => $m->role])
            ->all());
    }

    public function hasOrgRole(string|array $roles, ?int $organizationId = null): bool
    {
        $roles = (array) $roles;
        foreach ($this->orgRoles() as $membership) {
            if (in_array($membership['role'], $roles, true)
                && ($organizationId === null || $membership['organization_id'] === $organizationId)) {
                return true;
            }
        }

        return false;
    }

    /** @return array<int, int> */
    public function organizationIdsWithRole(string|array $roles): array
    {
        $roles = (array) $roles;

        return array_values(array_unique(array_map(
            fn ($m) => $m['organization_id'],
            array_filter($this->orgRoles(), fn ($m) => in_array($m['role'], $roles, true)),
        )));
    }

    /** Kiểm tra permission qua role của tổ chức hoặc role nền tảng. */
    public function hasPermission(string $permission, ?int $organizationId = null): bool
    {
        if ($this->isPlatformAdmin()) {
            return true;
        }
        $roleKeys = [];
        if ($this->platform_role) {
            $roleKeys[] = $this->platform_role;
        }
        foreach ($this->orgRoles() as $m) {
            if ($organizationId === null || $m['organization_id'] === $organizationId) {
                $roleKeys[] = $m['role'];
            }
        }
        if (! $roleKeys) {
            return false;
        }

        return DB::table('permission_role')
            ->join('roles', 'roles.id', '=', 'permission_role.role_id')
            ->join('permissions', 'permissions.id', '=', 'permission_role.permission_id')
            ->whereIn('roles.key', array_unique($roleKeys))
            ->where('permissions.key', $permission)
            ->exists();
    }

    public function isDoctor(): bool
    {
        return $this->hasOrgRole('doctor');
    }

    // ----- Hiển thị -----

    public function firstName(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));

        return end($parts) ?: $this->name;
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));

        return mb_strtoupper(mb_substr(end($parts) ?: '?', 0, 1));
    }

    public function routeNotificationForMail(): ?string
    {
        return $this->email;
    }
}
