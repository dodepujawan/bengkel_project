<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseCorrectionItem extends Model
{
    protected $fillable = [
        'purchase_correction_id', 'purchase_item_id', 'quantity_before', 'quantity_after',
        'unit_cost_before', 'unit_cost_after', 'subtotal_before', 'subtotal_after',
    ];

    protected function casts(): array
    {
        return [
            'quantity_before' => 'integer',
            'quantity_after' => 'integer',
            'unit_cost_before' => 'decimal:2',
            'unit_cost_after' => 'decimal:2',
            'subtotal_before' => 'decimal:2',
            'subtotal_after' => 'decimal:2',
        ];
    }

    public function correction(): BelongsTo
    {
        return $this->belongsTo(PurchaseCorrection::class, 'purchase_correction_id');
    }

    public function purchaseItem(): BelongsTo
    {
        return $this->belongsTo(PurchaseItem::class);
    }
}
