<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductsFromImagesSeeder extends Seeder
{
    private array $categories = [
        'Fragrance',
        'Colour Cosmetics',
        'Sun Protection',
        'Vitamins & Supplements',
        'Tools & Accessories',
        'Mother & Baby Care',
        'Hair Care',
        'Face Care',
        'Body Care',
    ];

    public function run(): void
    {
        $productDir = public_path('images/product');

        if (!is_dir($productDir)) {
            $this->command->warn('Folder not found: public/images/product');
            return;
        }

        $files = scandir($productDir);
        $count = 0;

        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                continue;
            }

            $rawName = pathinfo($file, PATHINFO_FILENAME);
            $name = str_replace(['-', '_'], ' ', $rawName);
            $name = ucwords($name);
            $slug = Str::slug($rawName) . '-' . substr(md5($file), 0, 6);

            if (strlen(Str::slug($rawName)) < 2) {
                $slug = 'product-' . substr(uniqid(), -6);
            }

            $seed = crc32($file);
            srand($seed);
            $price = rand(500, 8500);
            $category = $this->categories[array_rand($this->categories)];
            srand();

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => null,
                    'price' => $price,
                    'image' => 'images/product/' . $file,
                    'category' => $category,
                    'is_active' => true,
                    'stock' => 0,
                    'sku' => null,
                ]
            );
            $count++;
        }

        $this->command->info("Imported {$count} products from images/product into database.");
    }
}
