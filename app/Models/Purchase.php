<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    protected $fillable = [
        'number', 'status', 'supplier_id', 'supplier_invoice_number', 'payment_method',
        'subtotal', 'tax_mode', 'tax_rate', 'tax_amount', 'total', 'paid', 'change',
        'notes', 'user_id', 'posted_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'paid' => 'decimal:2',
            'change' => 'decimal:2',
            'posted_at' => 'datetime',
        ];
    }

    public function getRemainingAttribute(): string
    {
        $returns = $this->relationLoaded('returns') ? $this->returns : $this->returns()->get();
        $creditedReturns = $returns->where('settlement_method', 'supplier_credit')->sum('total');

        return number_format(max(0, (float) $this->total - (float) $this->paid - (float) $creditedReturns), 2, '.', '');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(PurchasePayment::class);
    }

    public function payableReceiptItems(): HasMany
    {
        return $this->hasMany(PayableReceiptItem::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(PurchaseReturn::class);
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(PurchaseCorrection::class);
    }
}
