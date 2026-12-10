<?php

namespace App\Modules\Health\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HabitLog extends Model
{
    protected $table = 'habit_logs';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'logged_on' => 'date',
            'value' => 'float',
        ];
    }

    public function habitGoal(): BelongsTo
    {
        return $this->belongsTo(HabitGoal::class, 'habit_goal_id');
    }

    public function loggedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by_user_id');
    }
}
