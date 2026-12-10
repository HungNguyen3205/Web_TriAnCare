<?php

namespace App\Modules\Platform\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderConfiguration extends Model
{
    protected $table = 'provider_configurations';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'settings' => 'encrypted:array',
            'last_health_check_at' => 'datetime',
        ];
    }
}
