<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->with('category')->orderBy('sort_order')->orderBy('id')->limit(8)->get();
        if ($products->isEmpty()) {
            $productDir = public_path('images/product');
            $products = collect();
            if (is_dir($productDir)) {
                $files = array_values(array_filter(scandir($productDir), function ($f) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                }));
                foreach (array_slice($files, 0, 8) as $file) {
                    $rawName = pathinfo($file, PATHINFO_FILENAME);
                    $name = str_replace(['-', '_'], ' ', $rawName);
                    $slug = strtolower(str_replace([' ', '.'], '-', $rawName)) . '-' . substr(md5($file), 0, 6);
                    srand(crc32($file));
                    $price = rand(500, 8500);
                    srand();
                    $products->push((object) [
                        'name' => $name,
                        'slug' => $slug,
                        'image' => 'images/product/' . $file,
                        'price' => $price,
                    ]);
                }
            }
        }

        $dealOfTheDay = Product::where('is_active', true)->where('is_deal_of_the_day', true)->with(['category', 'brand', 'variations'])->orderBy('sort_order')->orderBy('id')->limit(12)->get();

        $brands = Brand::where('is_active', true)->orderBy('sort_order')->orderBy('name')->withCount(['products' => fn($q) => $q->where('is_active', true)])->get();

        $categories = Category::where('is_active', true)->orderBy('sort_order')->orderBy('name')->withCount(['products' => fn($q) => $q->where('is_active', true)])->get();

        return view('home', compact('products', 'dealOfTheDay', 'brands', 'categories'));
    }
}


