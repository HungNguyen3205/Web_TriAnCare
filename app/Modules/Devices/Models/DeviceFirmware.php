<?php

namespace App\Modules\Devices\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceFirmware extends Model
{
    protected $table = 'device_firmwares';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'released_on' => 'date',
        ];
    }

    public function deviceModel(): BelongsTo
    {
        return $this->belongsTo(DeviceModel::class, 'device_model_id');
    }
}
