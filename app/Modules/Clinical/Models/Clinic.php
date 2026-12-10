<?php

namespace App\Modules\Clinical\Models;

use App\Modules\Identity\Models\Organization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Clinic extends Model
{
    protected $table = 'clinics';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_demo' => 'boolean',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }
}
