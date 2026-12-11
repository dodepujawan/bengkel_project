<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JournalEntry extends Model
{
    public $timestamps = false;

    protected $fillable = ['entry_date', 'reference', 'description', 'source_type', 'source_id', 'user_id', 'status'];

    protected function casts(): array
    {
        return ['entry_date' => 'date', 'created_at' => 'datetime'];
    }

    public function lines(): HasMany
    {
        return $this->hasMany(JournalLine::class);
    }
}
