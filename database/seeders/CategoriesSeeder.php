<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['name' => 'Men', 'icon' => 'fa-male', 'sort_order' => 1],
            ['name' => 'Women', 'icon' => 'fa-female', 'sort_order' => 2],
            ['name' => 'Fragrance', 'icon' => 'fa-spray-can', 'sort_order' => 3],
            ['name' => 'Colour Cosmetic', 'icon' => 'fa-palette', 'sort_order' => 4],
            ['name' => 'Sun Protection', 'icon' => 'fa-sun', 'sort_order' => 5],
            ['name' => 'Vitamin & Supplements', 'icon' => 'fa-pills', 'sort_order' => 6],
            ['name' => 'Tools | Gadgets & Accessories', 'icon' => 'fa-tools', 'sort_order' => 7],
            ['name' => 'Mother & Baby Care', 'icon' => 'fa-baby', 'sort_order' => 8],
            ['name' => 'Fashion & Style', 'icon' => 'fa-tshirt', 'sort_order' => 9],
            ['name' => 'Home & Life Style', 'icon' => 'fa-home', 'sort_order' => 10],
            ['name' => 'Hair Care', 'icon' => 'fa-cut', 'sort_order' => 11],
            ['name' => 'Face Care', 'icon' => 'fa-spa', 'sort_order' => 12],
            ['name' => 'Body Care', 'icon' => 'fa-hand-sparkles', 'sort_order' => 13],
        ];

        foreach ($defaults as $item) {
            Category::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($item['name'])],
                array_merge($item, ['is_active' => true])
            );
        }

        // Link existing products to category by name
        \App\Models\Product::whereNotNull('category')->get()->each(function ($product) {
            $cat = Category::where('name', $product->category)->first();
            if ($cat) {
                $product->update(['category_id' => $cat->id]);
            }
        });

        $this->command->info('Categories seeded.');
    }
}
