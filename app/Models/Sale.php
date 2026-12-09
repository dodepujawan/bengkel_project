<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'number', 'status', 'customer_id', 'customer_name', 'customer_phone', 'vehicle_plate', 'vehicle_model',
        'payment_method', 'total', 'paid', 'change', 'finished_at', 'notes', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'paid' => 'decimal:2',
            'change' => 'decimal:2',
            'finished_at' => 'datetime',
        ];
    }

    public function getRemainingAttribute(): string
    {
        return number_format(max(0, (float) $this->total - (float) $this->paid), 2, '.', '');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
