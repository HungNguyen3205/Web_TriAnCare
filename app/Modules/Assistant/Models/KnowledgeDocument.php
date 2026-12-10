<?php

namespace App\Modules\Assistant\Models;

use Illuminate\Database\Eloquent\Model;

class KnowledgeDocument extends Model
{
    protected $table = 'knowledge_documents';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'source_date' => 'date',
            'is_demo' => 'boolean',
        ];
    }
}
