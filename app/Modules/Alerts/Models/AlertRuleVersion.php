<?php

namespace App\Modules\Alerts\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlertRuleVersion extends Model
{
    protected $table = 'alert_rule_versions';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'condition' => 'array',
            'approved_at' => 'datetime',
            'effective_from' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    public function approvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }
}
