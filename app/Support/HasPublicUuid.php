<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Định danh công khai dạng UUID cho URL/API, tránh lộ và dò ID tăng dần.
 */
trait HasPublicUuid
{
    public static function bootHasPublicUuid(): void
    {
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
