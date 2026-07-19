<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'product_type', 'description', 'price', 'image', 'category', 'category_id', 'brand_id',
        'is_active', 'sort_order', 'is_deal_of_the_day', 'stock', 'sku', 'barcode', 'free_shipping', 'follow_shipping_rules',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_deal_of_the_day' => 'boolean',
        'free_shipping' => 'boolean',
        'follow_shipping_rules' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('is_primary', 'desc')->orderBy('sort_order');
    }

    public function variations()
    {
        return $this->hasMany(ProductVariation::class, 'product_id');
    }

    public function attributeTerms()
    {
        return $this->belongsToMany(AttributeTerm::class, 'product_attribute_term', 'product_id', 'attribute_term_id')->withTimestamps();
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return asset($this->image);
        }
        $primary = $this->images()->where('is_primary', true)->first();
        if ($primary) {
            return asset($primary->path);
        }
        $first = $this->images()->first();
        return $first ? asset($first->path) : null;
    }

    public function getGalleryImagesAttribute()
    {
        return $this->images()->orderBy('is_primary', 'desc')->orderBy('sort_order')->get();
    }

    public function getDisplayPriceAttribute()
    {
        if ($this->product_type === 'variable' && $this->variations->isNotEmpty()) {
            $min = $this->variations->min('price');
            $max = $this->variations->max('price');
            return $min == $max ? $min : ['min' => $min, 'max' => $max];
        }
        return $this->price;
    }

    public function isVariable(): bool
    {
        return $this->product_type === 'variable';
    }
}
