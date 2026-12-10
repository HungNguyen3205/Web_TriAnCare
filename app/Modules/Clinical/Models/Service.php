<?php

namespace App\Modules\Clinical\Models;

use App\Modules\Identity\Models\Organization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $table = 'services';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }

    public function doctorProfile(): BelongsTo
    {
        return $this->belongsTo(DoctorProfile::class, 'doctor_profile_id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function modeLabel(): string
    {
        return ['video' => 'Tư vấn video', 'clinic' => 'Tại phòng khám', 'home' => 'Tại nhà'][$this->mode] ?? $this->mode;
    }
}
