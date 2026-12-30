<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseCorrection extends Model
{
    protected $fillable = [
        'number', 'purchase_id', 'correction_date', 'subtotal_before', 'subtotal_after',
        'tax_before', 'tax_after', 'total_before', 'total_after', 'reason', 'journal_entry_id', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'correction_date' => 'date',
            'subtotal_before' => 'decimal:2',
            'subtotal_after' => 'decimal:2',
            'tax_before' => 'decimal:2',
            'tax_after' => 'decimal:2',
            'total_before' => 'decimal:2',
            'total_after' => 'decimal:2',
        ];
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseCorrectionItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class);
    }
}
