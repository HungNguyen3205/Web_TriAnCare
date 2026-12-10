<?php

namespace App\Modules\Care\Models;

use App\Models\User;
use App\Modules\Identity\Models\Organization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsentGrant extends Model
{
    protected $table = 'consent_grants';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_primary_recipient' => 'boolean',
            'granted_at' => 'datetime',
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function grantedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by_user_id');
    }

    public function granteeOrganization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'grantee_organization_id');
    }

    public function granteeUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'grantee_user_id');
    }

    public function revokedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revoked_by_user_id');
    }
}
