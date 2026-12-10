<?php

namespace App\Modules\Community\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'articles';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'reviewed_on' => 'date',
            'published_at' => 'datetime',
            'is_demo' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Khác';
    }

    public const CATEGORIES = [
        'health' => 'Sức khỏe',
        'nutrition' => 'Dinh dưỡng',
        'sleep' => 'Giấc ngủ',
        'movement' => 'Vận động',
        'yoga' => 'Yoga nhẹ',
        'breathing' => 'Bài thở',
        'care_guide' => 'Hướng dẫn chăm sóc',
    ];
}
