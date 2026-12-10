<?php

namespace App\Modules\Platform\Models;

use Illuminate\Database\Eloquent\Model;

class SystemHeartbeat extends Model
{
    protected $table = 'system_heartbeats';

    protected $guarded = [];

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected function casts(): array
    {
        return [
            'last_ran_at' => 'datetime',
            'meta' => 'array',
        ];
    }
}
