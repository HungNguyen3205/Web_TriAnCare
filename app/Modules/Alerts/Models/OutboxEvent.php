<?php

namespace App\Modules\Alerts\Models;

use App\Support\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;

class OutboxEvent extends Model
{
    use HasPublicUuid;

    protected $table = 'outbox_events';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'available_at' => 'datetime',
            'locked_until' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }
}
