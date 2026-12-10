<?php

namespace App\Modules\Identity\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $table = 'organizations';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'brand_config' => 'array',
            'is_demo' => 'boolean',
        ];
    }
}
