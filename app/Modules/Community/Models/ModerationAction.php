<?php

namespace App\Modules\Community\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModerationAction extends Model
{
    protected $table = 'moderation_actions';

    protected $guarded = [];

    public function contentReport(): BelongsTo
    {
        return $this->belongsTo(ContentReport::class, 'content_report_id');
    }

    public function moderatorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderator_user_id');
    }
}
