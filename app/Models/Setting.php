<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Ambil seluruh pengaturan sebagai array asosiatif [key => value].
     */
    public static function getAllKeyed(): array
    {
        return static::query()->pluck('value', 'key')->all();
    }
}
