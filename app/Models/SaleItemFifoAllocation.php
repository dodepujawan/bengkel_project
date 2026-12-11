<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItemFifoAllocation extends Model
{
    protected $fillable = ['sale_item_id', 'inventory_cost_layer_id', 'quantity', 'cost_total'];

    protected function casts(): array
    {
        return ['quantity' => 'integer', 'cost_total' => 'decimal:2'];
    }

    public function saleItem(): BelongsTo
    {
        return $this->belongsTo(SaleItem::class);
    }

    public function layer(): BelongsTo
    {
        return $this->belongsTo(InventoryCostLayer::class, 'inventory_cost_layer_id');
    }
}
