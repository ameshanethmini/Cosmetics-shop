<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    protected $table = 'product_variations';

    protected $fillable = ['product_id', 'sku', 'price', 'stock', 'barcode', 'image'];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function attributeTerms()
    {
        return $this->belongsToMany(AttributeTerm::class, 'product_variation_attribute', 'product_variation_id', 'attribute_term_id')->withTimestamps();
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        return asset($this->image);
    }
}
