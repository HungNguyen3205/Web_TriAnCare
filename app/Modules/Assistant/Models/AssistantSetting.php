<?php

namespace App\Modules\Assistant\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssistantSetting extends Model
{
    protected $table = 'assistant_settings';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'memory_enabled' => 'boolean',
            'provider_data_consent_at' => 'datetime',
            'share_health_context' => 'boolean',
            'voice_output_enabled' => 'boolean',
            'microphone_consent_at' => 'datetime',
            'voice_consent_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
