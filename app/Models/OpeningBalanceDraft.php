<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpeningBalanceDraft extends Model
{
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'user_id',
        'status',
        'start_date',
        'cash',
        'bank',
        'receivables',
        'payables',
        'posted_at',
        'posted_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'cash' => 'decimal:2',
            'bank' => 'decimal:2',
            'receivables' => 'decimal:2',
            'payables' => 'decimal:2',
            'posted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function poster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }
}
