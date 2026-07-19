<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $selectedCategory = $request->get('category', 'all');
        $selectedBrand = $request->get('brand', '');
        $sort = $request->get('sort', 'default');
        $search = trim((string) $request->get('search', ''));

        $useDb = Product::where('is_active', true)->exists();

        if ($useDb) {
            $query = Product::where('is_active', true);

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            }

            if ($selectedCategory && $selectedCategory !== 'all') {
                $query->whereHas('category', fn($q) => $q->where('slug', $selectedCategory));
            }

            if ($selectedBrand !== '') {
                $query->whereHas('brand', fn($q) => $q->where('slug', $selectedBrand));
            }

            if ($sort === 'price_low') {
                $query->orderBy('price');
            } elseif ($sort === 'price_high') {
                $query->orderByDesc('price');
            } elseif ($sort === 'name') {
                $query->orderBy('name');
            } else {
                $query->orderBy('sort_order')->orderBy('id');
            }
            $products = $query->paginate(16)->withQueryString();
        } else {
            $products = $this->getProductsFromImages();
            if ($search !== '') {
                $products = $products->filter(function ($p) use ($search) {
                    return stripos($p['name'] ?? '', $search) !== false;
                })->values();
            }
            if ($selectedCategory && $selectedCategory !== 'all') {
                $cat = Category::where('slug', $selectedCategory)->first();
                if ($cat) {
                    $products = $products->filter(fn($p) => ($p['category'] ?? '') === $cat->name)->values();
                }
            }
            if ($selectedBrand !== '') {
                $products = $products->filter(fn($p) => isset($p['brand_id']) && $p['brand_id'])->values();
            }
            if ($sort === 'price_low') {
                $products = $products->sortBy('price')->values();
            } elseif ($sort === 'price_high') {
                $products = $products->sortByDesc('price')->values();
            } elseif ($sort === 'name') {
                $products = $products->sortBy('name')->values();
            }
            $page = (int) $request->get('page', 1);
            $perPage = 16;
            $total = $products->count();
            $slice = $products->slice(($page - 1) * $perPage, $perPage)->values();
            $products = new \Illuminate\Pagination\LengthAwarePaginator(
                $slice,
                $total,
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        }

        return view('shop', compact('products', 'categories', 'brands', 'selectedCategory', 'selectedBrand', 'sort', 'search'));
    }

    private function getProductsFromImages(): \Illuminate\Support\Collection
    {
        $productDir = public_path('images/product');
        $catList = Category::where('is_active', true)->pluck('name')->toArray();
        if (empty($catList)) {
            $catList = ['Fragrance', 'Face Care', 'Body Care', 'Hair Care'];
        }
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
            $slug = strtolower(str_replace([' ', '.'], '-', $rawName)) . '-' . substr(md5($file), 0, 6);
            srand(crc32($file));
            $price = rand(500, 8500);
            $category = $catList[array_rand($catList)] ?? 'Face Care';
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
