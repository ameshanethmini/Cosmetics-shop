<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingZone extends Model
{
    protected $fillable = ['name', 'description', 'regions', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function rates(): HasMany
    {
        return $this->hasMany(ShippingRate::class)->orderBy('price');
    }
}
