<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SparePartUnit extends Model
{
    protected $fillable = ['spare_part_id', 'name', 'conversion_quantity', 'is_default', 'hj1', 'hj2', 'hj3', 'hj4', 'hj5'];

    protected function casts(): array
    {
        return [
            'conversion_quantity' => 'integer',
            'is_default' => 'boolean',
            'hj1' => 'decimal:0',
            'hj2' => 'decimal:0',
            'hj3' => 'decimal:0',
            'hj4' => 'decimal:0',
            'hj5' => 'decimal:0',
        ];
    }

    public function sparePart(): BelongsTo
    {
        return $this->belongsTo(SparePart::class);
    }
}
