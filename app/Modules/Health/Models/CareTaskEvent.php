<?php

namespace App\Modules\Health\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareTaskEvent extends Model
{
    protected $table = 'care_task_events';

    protected $guarded = [];

    public const UPDATED_AT = null;

    public function actorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    public function careTask(): BelongsTo
    {
        return $this->belongsTo(CareTask::class, 'care_task_id');
    }
}
