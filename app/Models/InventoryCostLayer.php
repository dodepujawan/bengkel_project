<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryCostLayer extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'spare_part_id', 'source_type', 'source_id', 'quantity_received', 'quantity_remaining', 'value_remaining', 'created_at', 'effective_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity_received' => 'integer',
            'quantity_remaining' => 'integer',
            'value_remaining' => 'decimal:2',
            'created_at' => 'datetime',
            'effective_at' => 'datetime',
        ];
    }

    public function sparePart(): BelongsTo
    {
        return $this->belongsTo(SparePart::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(SaleItemFifoAllocation::class);
    }
}
