<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public static function getSetting(string $key, ?string $default = null): ?string
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    public static function setSetting(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function hjPriceNames(): array
    {
        $names = [];
        foreach (['hj1', 'hj2', 'hj3', 'hj4', 'hj5'] as $key) {
            $names[$key] = trim((string) (static::getSetting("{$key}_name") ?: strtoupper($key)));
        }

        return $names;
    }
}
