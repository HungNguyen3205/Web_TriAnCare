<?php

namespace App\Modules\Assistant\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssistantMessage extends Model
{
    protected $table = 'assistant_messages';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'sources' => 'array',
            'is_simulated' => 'boolean',
        ];
    }

    public function assistantConversation(): BelongsTo
    {
        return $this->belongsTo(AssistantConversation::class, 'assistant_conversation_id');
    }
}
