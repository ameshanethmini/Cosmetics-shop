<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = ['code', 'label', 'is_active', 'sort_order'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public const CODE_COD = 'cod';
    public const CODE_CARD = 'card';
    public const CODE_BANK = 'bank';

    public static function activeForCheckout(): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('is_active', true)->orderBy('sort_order')->get();
    }

    public static function isActive(string $code): bool
    {
        return static::where('code', $code)->where('is_active', true)->exists();
    }
}
