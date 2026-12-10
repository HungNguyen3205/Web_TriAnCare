<?php

namespace App\Modules\Commerce\Models;

use App\Modules\Devices\Models\DeviceModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $table = 'products';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'brochure_specs' => 'array',
            'is_demo' => 'boolean',
        ];
    }

    public function deviceModel(): BelongsTo
    {
        return $this->belongsTo(DeviceModel::class, 'device_model_id');
    }

    public function productCategory(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function variants(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

    public function minPrice(): ?int
    {
        $prices = $this->variants->where('active', true)->pluck('price_vnd');

        return $prices->isEmpty() ? null : (int) $prices->min();
    }

    /** Kiểu minh họa SVG (không dùng ảnh thương hiệu bên ngoài). */
    public function artKind(): string
    {
        if ($this->device_model_id) {
            return 'watch';
        }

        return match (true) {
            str_contains($this->slug, 'huyet-ap') => 'cuff',
            str_contains($this->slug, 'thuoc') => 'pillbox',
            str_contains($this->slug, 'nhiet') => 'thermo',
            str_contains($this->slug, 'day') => 'strap',
            default => 'box',
        };
    }
}
