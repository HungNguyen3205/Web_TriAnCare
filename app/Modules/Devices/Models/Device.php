<?php

namespace App\Modules\Devices\Models;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Support\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Device extends Model
{
    use HasPublicUuid;

    protected $table = 'devices';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'battery_reported_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'last_sync_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function deviceModel(): BelongsTo
    {
        return $this->belongsTo(DeviceModel::class, 'device_model_id');
    }

    public function registeredByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by_user_id');
    }

    public function credentials(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DeviceCredential::class, 'device_id');
    }

    public function ownerships(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DeviceOwnership::class, 'device_id')->latest('id');
    }

    public function syncSessions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SyncSession::class, 'device_id')->latest('id');
    }

    public function currentOwnership(): ?DeviceOwnership
    {
        return $this->ownerships()->whereNull('ended_at')->first();
    }

    public function displayName(): string
    {
        return $this->label ?: ($this->deviceModel?->name ?? 'Thiết bị');
    }
}
