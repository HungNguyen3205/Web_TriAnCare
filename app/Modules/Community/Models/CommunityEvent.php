<?php

namespace App\Modules\Community\Models;

use Illuminate\Database\Eloquent\Model;

class CommunityEvent extends Model
{
    protected $table = 'community_events';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_online' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }

    public function registrations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(EventRegistration::class, 'community_event_id');
    }

    public function kindLabel(): string
    {
        return ['class' => 'Lớp học', 'event' => 'Sự kiện', 'activity' => 'Hoạt động'][$this->kind] ?? 'Sự kiện';
    }
}
