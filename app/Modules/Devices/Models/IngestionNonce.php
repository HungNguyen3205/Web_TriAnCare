<?php

namespace App\Modules\Devices\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IngestionNonce extends Model
{
    protected $table = 'personal_ingestion_nonces';

    protected $guarded = [];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'seen_at' => 'datetime',
        ];
    }

    public function deviceCredential(): BelongsTo
    {
        return $this->belongsTo(DeviceCredential::class, 'device_credential_id');
    }
}
