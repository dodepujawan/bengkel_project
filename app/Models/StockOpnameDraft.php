<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpnameDraft extends Model
{
    protected $fillable = ['user_id', 'status', 'lines', 'notes'];

    protected function casts(): array
    {
        return ['lines' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
