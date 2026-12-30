<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SparePart extends Model
{
    protected $fillable = [
        'sku', 'name', 'brand', 'brand_id', 'vehicle_model', 'unit', 'stock', 'minimum_stock',
        'purchase_price', 'selling_price', 'service_price', 'hj1', 'hj1_description', 'hj2', 'hj2_description', 'hj3', 'hj3_description', 'hj4', 'hj4_description', 'hj5', 'hj5_description', 'location', 'category_id', 'supplier_id', 'fifo_opening_confirmed', 'image_path',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'minimum_stock' => 'integer',
            'purchase_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'service_price' => 'decimal:2',
            'hj1' => 'decimal:0',
            'hj2' => 'decimal:0',
            'hj3' => 'decimal:0',
            'hj4' => 'decimal:0',
            'hj5' => 'decimal:0',
            'fifo_opening_confirmed' => 'boolean',
            'opening_notice_sent_at' => 'datetime',
        ];
    }

    public function getMinHjPriceAttribute(): float
    {
        $prices = collect([$this->hj1, $this->hj2, $this->hj3, $this->hj4, $this->hj5])
            ->map(fn ($value) => (float) $value)
            ->filter(fn ($value) => $value > 0);

        return $prices->isEmpty() ? (float) $this->selling_price : $prices->min();
    }

    public function brandRelation(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function units(): HasMany
    {
        return $this->hasMany(SparePartUnit::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function inventoryCostLayers(): HasMany
    {
        return $this->hasMany(InventoryCostLayer::class);
    }
}
