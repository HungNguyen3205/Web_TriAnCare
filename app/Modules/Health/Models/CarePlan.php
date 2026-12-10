<?php

namespace App\Modules\Health\Models;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarePlan extends Model
{
    protected $table = 'care_plans';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'shared_at' => 'datetime',
        ];
    }

    public function authorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_user_id');
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function supersedes(): BelongsTo
    {
        return $this->belongsTo(CarePlan::class, 'supersedes_id');
    }
}
