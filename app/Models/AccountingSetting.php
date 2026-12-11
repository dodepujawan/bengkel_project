<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountingSetting extends Model
{
    public $timestamps = false;

    protected $fillable = ['start_date', 'initialized_at', 'user_id'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'initialized_at' => 'datetime'];
    }
}
