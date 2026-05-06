<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'external_id', 'category_id', 'name', 'slug', 'botanical_name', 'description',
        'extraction_method', 'country_of_origin', 'volume_ml', 'price', 'stock_quantity',
        'is_active', 'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'volume_ml' => 'decimal:2',
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'is_active' => 'boolean',
            'last_synced_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function attributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class)->orderBy('sort_order');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function mainImage(): ?string
    {
        $image = $this->images->firstWhere('is_main', true) ?? $this->images->first();
        return $image?->path;
    }

    public function isAvailable(): bool
    {
        return $this->is_active && $this->stock_quantity > 0;
    }
}
