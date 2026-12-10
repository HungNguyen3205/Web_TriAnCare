<?php

namespace App\Modules\Measurements\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BloodPressureReading extends Model
{
    protected $table = 'blood_pressure_readings';

    protected $guarded = [];

    public function measurement(): BelongsTo
    {
        return $this->belongsTo(Measurement::class, 'measurement_id');
    }
}
