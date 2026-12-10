<?php

namespace App\Modules\Devices\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceCapability extends Model
{
    protected $table = 'device_capabilities';

    protected $guarded = [];

    public function deviceModel(): BelongsTo
    {
        return $this->belongsTo(DeviceModel::class, 'device_model_id');
    }
}
