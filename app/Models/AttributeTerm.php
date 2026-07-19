<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttributeTerm extends Model
{
    protected $fillable = ['attribute_id', 'name', 'slug', 'sort_order'];

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    public function variations()
    {
        return $this->belongsToMany(ProductVariation::class, 'product_variation_attribute', 'attribute_term_id', 'product_variation_id')->withTimestamps();
    }
}
