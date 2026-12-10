<?php

namespace App\Modules\Devices\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceModel extends Model
{
    protected $table = 'device_models';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'brochure_specs' => 'array',
            'is_medical_device' => 'boolean',
        ];
    }

    public function capabilities(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DeviceCapability::class, 'device_model_id');
    }

    public function firmwares(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DeviceFirmware::class, 'device_model_id')->orderByDesc('released_on');
    }
}
