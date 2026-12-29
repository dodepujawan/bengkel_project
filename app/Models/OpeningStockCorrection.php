<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpeningStockCorrection extends Model
{
    protected $fillable = [
        'number', 'batch_id', 'part_id', 'type', 'old_value', 'new_value',
        'delta_quantity', 'delta_amount', 'reason', 'correction_date',
        'journal_entry_id', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'delta_quantity' => 'integer',
            'old_value' => 'decimal:2',
            'new_value' => 'decimal:2',
            'delta_amount' => 'decimal:2',
            'correction_date' => 'date',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(OpeningStockBatch::class, 'batch_id');
    }

    public function part(): BelongsTo
    {
        return $this->belongsTo(SparePart::class, 'part_id');
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class, 'journal_entry_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
