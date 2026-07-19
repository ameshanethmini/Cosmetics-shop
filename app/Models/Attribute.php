<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    protected $fillable = ['name', 'slug'];

    public function terms()
    {
        return $this->hasMany(AttributeTerm::class)->orderBy('sort_order')->orderBy('name');
    }

    // Products use this attribute via attribute_terms -> product_attribute_term
}
