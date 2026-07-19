<?php

namespace App\Http\Controllers;

use App\Models\Product;

class SpecialOffersController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->with('category')->latest()->limit(12)->get();
        if ($products->isEmpty()) {
            $productDir = public_path('images/product');
            $products = collect();
            if (is_dir($productDir)) {
                foreach (scandir($productDir) as $file) {
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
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
        }
        return view('special-offers', compact('products'));
    }
}
