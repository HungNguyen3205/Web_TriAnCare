<?php

namespace App\Modules\Messaging\Models;

use App\Modules\Clinical\Models\Appointment;
use App\Support\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoSession extends Model
{
    use HasPublicUuid;

    protected $table = 'video_sessions';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'recording_consented' => 'boolean',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }
}
