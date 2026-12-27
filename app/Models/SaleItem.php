<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id', 'item_type', 'service_id', 'spare_part_id', 'parent_sale_item_id',
        'installation_quantity', 'price_source', 'code', 'name',
        'quantity', 'unit_price', 'is_manual_price', 'discount_percent', 'discount_amount', 'subtotal',
        'cost_total',
    ];

    protected function casts(): array
    {
        return [
            'parent_sale_item_id' => 'integer',
            'installation_quantity' => 'integer',
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'is_manual_price' => 'boolean',
            'discount_percent' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'cost_total' => 'decimal:2',
        ];
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function sparePart(): BelongsTo
    {
        return $this->belongsTo(SparePart::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(SaleItem::class, 'parent_sale_item_id');
    }

    public function installations(): HasMany
    {
        return $this->hasMany(SaleItem::class, 'parent_sale_item_id');
    }
}
