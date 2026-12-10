<?php

namespace App\Modules\Assistant\Models;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Support\HasPublicUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssistantActionProposal extends Model
{
    use HasPublicUuid;

    protected $table = 'assistant_action_proposals';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function careProfile(): BelongsTo
    {
        return $this->belongsTo(CareProfile::class, 'care_profile_id');
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(AssistantConversation::class, 'assistant_conversation_id');
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'memory' => 'Ghi nhớ',
            'care_task' => 'Tạo nhắc việc',
            default => 'Thao tác',
        };
    }
}
