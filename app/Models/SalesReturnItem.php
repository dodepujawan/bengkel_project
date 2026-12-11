<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesReturnItem extends Model
{
    protected $fillable = ['sales_return_id', 'sale_item_id', 'quantity', 'amount', 'cost_total'];

    protected function casts(): array
    {
        return ['quantity' => 'integer', 'amount' => 'decimal:2', 'cost_total' => 'decimal:2'];
    }

    public function salesReturn(): BelongsTo
    {
        return $this->belongsTo(SalesReturn::class, 'sales_return_id');
    }

    public function saleItem(): BelongsTo
    {
        return $this->belongsTo(SaleItem::class);
    }

    public function fifoAllocations(): HasMany
    {
        return $this->hasMany(SalesReturnFifoAllocation::class, 'sales_return_item_id');
    }
}
