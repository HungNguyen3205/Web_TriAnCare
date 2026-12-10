<?php

namespace App\Modules\Membership\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $table = 'plans';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_demo_price' => 'boolean',
            'highlights' => 'array',
        ];
    }

    public function entitlements(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Entitlement::class, 'plan_id');
    }

    public function isFree(): bool
    {
        return (int) $this->price_vnd === 0;
    }
}
