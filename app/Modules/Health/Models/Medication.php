<?php

namespace App\Modules\Health\Models;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Medication extends Model
{
    protected $table = 'medications';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'stock_quantity' => 'float',
            'units_per_dose' => 'float',
            'low_stock_threshold' => 'float',
            'notify_family_on_missed' => 'boolean',
        ];
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function sourceDocument(): BelongsTo
    {
        return $this->belongsTo(HealthDocument::class, 'source_document_id');
    }

    public function schedules(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(MedicationSchedule::class);
    }

    public function doseEvents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DoseEvent::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity !== null && $this->low_stock_threshold !== null && $this->stock_quantity <= $this->low_stock_threshold;
    }
}
