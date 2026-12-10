<?php

namespace App\Modules\Commerce\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $table = 'product_variants';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'track_serial' => 'boolean',
            'active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function available(): int
    {
        return max(0, (int) $this->stock_quantity - (int) $this->reserved_quantity);
    }
}
