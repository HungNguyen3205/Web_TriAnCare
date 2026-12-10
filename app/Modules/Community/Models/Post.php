<?php

namespace App\Modules\Community\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    protected $table = 'posts';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_demo' => 'boolean',
        ];
    }

    public function authorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_user_id');
    }

    public function communityGroup(): BelongsTo
    {
        return $this->belongsTo(CommunityGroup::class, 'community_group_id');
    }

    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Comment::class, 'post_id')->orderBy('id');
    }

    public function reactions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Reaction::class, 'post_id');
    }

    public function authorProfile(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CommunityProfile::class, 'user_id', 'author_user_id');
    }

    /** Tên hiển thị giới hạn của tác giả (không lộ họ tên đầy đủ/số điện thoại). */
    public function authorName(): string
    {
        return $this->authorProfile?->display_name ?? 'Thành viên';
    }
}
