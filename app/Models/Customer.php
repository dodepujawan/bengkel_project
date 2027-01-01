<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\PriceList;

class Customer extends Model
{
    protected $fillable = [
        'code', 'name', 'address', 'phone', 'email', 'vehicle_plate', 'vehicle_color', 'vehicle_year', 'price_list_id',
        'default_price_source',
    ];

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function priceList(): BelongsTo
    {
        return $this->belongsTo(PriceList::class);
    }
}
