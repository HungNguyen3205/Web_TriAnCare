<?php

namespace App\Modules\Clinical\Models;

use App\Models\User;
use App\Modules\Identity\Models\Organization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorProfile extends Model
{
    protected $table = 'doctor_profiles';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'languages' => 'array',
            'modes' => 'array',
            'verified_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    public function clinic(): BelongsTo
    {
        return $this->belongsTo(Clinic::class, 'clinic_id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function services(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Service::class, 'doctor_profile_id');
    }

    public function slots(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AvailabilitySlot::class, 'doctor_profile_id');
    }

    public function verificationRecords(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(VerificationRecord::class, 'doctor_profile_id');
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function titledName(): string
    {
        return trim(($this->title ? $this->title.' ' : '').$this->display_name);
    }
}
