<?php

namespace App\Modules\Measurements\Models;

use App\Modules\Health\Models\HealthDocument;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EcgSession extends Model
{
    protected $table = 'ecg_sessions';

    protected $guarded = [];

    public function document(): BelongsTo
    {
        return $this->belongsTo(HealthDocument::class, 'document_id');
    }

    public function measurement(): BelongsTo
    {
        return $this->belongsTo(Measurement::class, 'measurement_id');
    }
}
