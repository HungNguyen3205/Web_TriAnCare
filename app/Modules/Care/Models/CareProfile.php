<?php

namespace App\Modules\Care\Models;

use App\Models\User;
use App\Modules\Identity\Models\Organization;
use App\Support\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareProfile extends Model
{
    use HasPublicUuid;

    protected $table = 'care_profiles';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'representation_confirmed_at' => 'datetime',
            'date_of_birth' => 'date',
            'height_cm' => 'float',
            'weight_kg' => 'float',
            'is_demo' => 'boolean',
        ];
    }

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function ownerUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function grants(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ConsentGrant::class, 'care_profile_id');
    }

    public function emergencyContacts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(EmergencyContact::class, 'care_profile_id')->orderBy('priority');
    }

    /** Tên hiển thị ngắn theo cách xưng hô mong muốn, ví dụ "Mẹ" hoặc "Bà Hoa". */
    public function displayName(): string
    {
        return $this->preferred_name ?: $this->full_name;
    }

    public function age(): ?int
    {
        return $this->date_of_birth ? (int) $this->date_of_birth->diffInYears(now()) : null;
    }

    public function needsRepresentationConfirmation(): bool
    {
        return $this->owner_user_id === null && $this->representation_status === 'pending_confirmation';
    }
}
