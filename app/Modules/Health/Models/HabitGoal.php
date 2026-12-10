<?php

namespace App\Modules\Health\Models;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HabitGoal extends Model
{
    protected $table = 'habit_goals';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'target_value' => 'float',
            'reminder_times' => 'array',
            'active' => 'boolean',
        ];
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function setByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'set_by_user_id');
    }

    public const TYPES = [
        'water' => ['Uống nước', 'glass-water', 'ly'],
        'exercise' => ['Vận động nhẹ', 'footprints', 'phút'],
        'sleep' => ['Giấc ngủ', 'moon', 'giờ'],
        'breathing' => ['Bài thở', 'wind', 'phút'],
        'yoga' => ['Yoga nhẹ', 'flower-2', 'phút'],
    ];

    public function logs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(HabitLog::class);
    }
}
