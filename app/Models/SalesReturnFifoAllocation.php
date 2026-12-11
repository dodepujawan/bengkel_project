<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesReturnFifoAllocation extends Model
{
    protected $fillable = [
        'sales_return_item_id', 'sale_item_fifo_allocation_id', 'quantity', 'cost_total',
    ];

    protected function casts(): array
    {
        return ['quantity' => 'integer', 'cost_total' => 'decimal:2'];
    }

    public function returnItem(): BelongsTo
    {
        return $this->belongsTo(SalesReturnItem::class, 'sales_return_item_id');
    }

    public function saleAllocation(): BelongsTo
    {
        return $this->belongsTo(SaleItemFifoAllocation::class, 'sale_item_fifo_allocation_id');
    }
}
