<?php

namespace App\Modules\Community\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserBlock extends Model
{
    protected $table = 'user_blocks';

    protected $guarded = [];

    public function blockedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocked_user_id');
    }

    public function blockerUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocker_user_id');
    }
}
