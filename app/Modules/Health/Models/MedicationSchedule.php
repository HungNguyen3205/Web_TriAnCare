<?php

namespace App\Modules\Health\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicationSchedule extends Model
{
    protected $table = 'medication_schedules';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'weekdays' => 'array',
            'times' => 'array',
            'starts_on' => 'date',
            'ends_on' => 'date',
            'active' => 'boolean',
        ];
    }

    public function medication(): BelongsTo
    {
        return $this->belongsTo(Medication::class, 'medication_id');
    }

    public function patternLabel(): string
    {
        $days = [1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 7 => 'CN'];

        return match ($this->pattern) {
            'weekdays' => implode(', ', array_map(fn ($d) => $days[(int) $d] ?? $d, $this->weekdays ?? [])),
            'interval' => 'Cách '.(int) $this->interval_days.' ngày',
            default => 'Hằng ngày',
        };
    }
}
