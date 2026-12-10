<?php

namespace App\Modules\Alerts\Models;

use App\Modules\Care\Models\CareProfile;
use App\Modules\Identity\Models\Organization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EscalationPolicy extends Model
{
    protected $table = 'escalation_policies';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'steps' => 'array',
            'is_default' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }
}
