<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Frontend product detail page (public). Do NOT use namespace App\Http\Controllers\Admin.
 */
class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::with(['brand', 'images', 'variations.attributeTerms'])->where('slug', $slug)->where('is_active', true)->first();

        if (!$product) {
            $product = $this->getProductFromImages($slug);
        }

        if (!$product) {
            abort(404);
        }

        if ($product instanceof Product) {
            $relatedProducts = Product::where('is_active', true)->where('id', '!=', $product->id)->inRandomOrder()->limit(4)->get();
        } else {
            $all = $this->getAllFromImages();
            $relatedProducts = $all->where('slug', '!=', $slug)->take(4)->values();
        }

        return view('product', compact('product', 'relatedProducts'));
    }

    private function getProductFromImages($slug)
    {
        $all = $this->getAllFromImages();
        return $all->firstWhere('slug', $slug);
    }

    private function getAllFromImages(): \Illuminate\Support\Collection
    {
        $productDir = public_path('images/product');
        $categories = ['Fragrance', 'Colour Cosmetics', 'Sun Protection', 'Face Care', 'Body Care', 'Hair Care'];
        $products = collect();
        if (!is_dir($productDir)) {
            return $products;
        }
        foreach (scandir($productDir) as $file) {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                continue;
            }
            $rawName = pathinfo($file, PATHINFO_FILENAME);
            $name = str_replace(['-', '_'], ' ', $rawName);
            $slug = strtolower(str_replace([' ', '.'], '-', $rawName));
            srand(crc32($file));
            $price = rand(500, 8500);
            $category = $categories[array_rand($categories)];
            srand();
            $products->push([
                'name' => $name,
                'slug' => $slug,
                'image' => 'images/product/' . $file,
                'price' => $price,
                'category' => $category,
            ]);
        }
        return $products;
    }
}
