<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingDistrict extends Model
{
    protected $fillable = ['name', 'price', 'sort_order'];

    protected $casts = [
        'price' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public static function listForCheckout(): \Illuminate\Database\Eloquent\Collection
    {
        return static::orderBy('sort_order')->orderBy('name')->get();
    }

    public static function priceForDistrict(?string $districtName): float
    {
        if (empty($districtName)) {
            $first = static::orderBy('sort_order')->orderBy('name')->first();
            return $first ? (float) $first->price : 0;
        }
        $d = static::where('name', $districtName)->first();
        return $d ? (float) $d->price : 0;
    }
}
