<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand']);
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%")
                    ->orWhereHas('category', fn($c) => $c->where('name', 'like', "%{$q}%"));
            });
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('low_stock')) {
            $query->where('is_active', true)->whereRaw('COALESCE(stock, 0) <= 5');
        }
        $products = $query->orderBy('sort_order')->orderBy('id')->paginate(15);
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();
        $brands = Brand::orderBy('sort_order')->orderBy('name')->get();
        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $attributes = Attribute::with('terms')->orderBy('name')->get();
        return view('admin.products.create', compact('categories', 'brands', 'attributes'));
    }

    public function store(Request $request)
    {
        $productType = $request->input('product_type', 'single');
        $rules = [
            'name' => 'required|string|max:255',
            'product_type' => 'in:single,variable',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'is_deal_of_the_day' => 'boolean',
            'free_shipping' => 'boolean',
            'follow_shipping_rules' => 'boolean',
        ];
        if ($productType === 'single') {
            $rules['price'] = 'required|numeric|min:0';
            $rules['stock'] = 'nullable|integer|min:0';
            $rules['sku'] = 'nullable|string|max:50';
            $rules['barcode'] = 'nullable|string|max:64';
        }
        $data = $request->validate($rules);
        $data['product_type'] = $productType;
        $data['slug'] = Str::slug($data['name']) . '-' . substr(uniqid(), -4);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = (int) $request->input('sort_order', 0);
        $data['is_deal_of_the_day'] = $request->boolean('is_deal_of_the_day', false);
        $data['free_shipping'] = $request->boolean('free_shipping', false);
        $data['follow_shipping_rules'] = $request->boolean('follow_shipping_rules', true);
        if (!empty($data['category_id'])) {
            $data['category'] = Category::find($data['category_id'])->name;
        }
        if ($productType === 'single') {
            $data['price'] = $request->input('price', 0);
            $data['stock'] = (int) $request->input('stock', 0);
            $data['sku'] = $request->input('sku');
            $data['barcode'] = $request->input('barcode');
        } else {
            $data['price'] = 0;
            $data['stock'] = 0;
        }

        $product = Product::create($data);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            ProductImage::create([
                'product_id' => $product->id,
                'path' => 'storage/' . $path,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
            $product->update(['image' => 'storage/' . $path]);
        }
        if ($request->hasFile('gallery')) {
            $sortOrder = $product->images()->count();
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => 'storage/' . $path,
                    'is_primary' => false,
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        if ($productType === 'variable') {
            $attributeTermIds = array_filter(array_map('intval', explode(',', $request->input('attribute_term_ids', ''))));
            $product->attributeTerms()->sync($attributeTermIds);
            $variations = $request->input('variations', []);
            foreach ($variations as $v) {
                if (!isset($v['price']) || (string)$v['price'] === '') continue;
                $imagePath = null;
                if ($request->hasFile('variations.'.$idx.'.image')) {
                    $path = $request->file('variations.'.$idx.'.image')->store('products', 'public');
                    $imagePath = 'storage/' . $path;
                }
                $var = ProductVariation::create([
                    'product_id' => $product->id,
                    'price' => $v['price'],
                    'stock' => (int) ($v['stock'] ?? 0),
                    'sku' => $v['sku'] ?? null,
                    'barcode' => $v['barcode'] ?? null,
                    'image' => $imagePath,
                ]);
                $termIds = $v['attribute_term_ids'] ?? [];
                if (is_array($termIds)) {
                    $var->attributeTerms()->sync($termIds);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'variations.attributeTerms', 'attributeTerms']);
        $categories = Category::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $attributes = Attribute::with('terms')->orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories', 'brands', 'attributes'));
    }

    public function update(Request $request, Product $product)
    {
        $productType = $request->input('product_type', $product->product_type ?? 'single');
        $rules = [
            'name' => 'required|string|max:255',
            'product_type' => 'in:single,variable',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
            'is_deal_of_the_day' => 'boolean',
            'free_shipping' => 'boolean',
            'follow_shipping_rules' => 'boolean',
        ];
        if ($productType === 'single') {
            $rules['price'] = 'required|numeric|min:0';
            $rules['stock'] = 'nullable|integer|min:0';
            $rules['sku'] = 'nullable|string|max:50';
            $rules['barcode'] = 'nullable|string|max:64';
        }
        $data = $request->validate($rules);
        $data['product_type'] = $productType;
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = (int) $request->input('sort_order', 0);
        $data['is_deal_of_the_day'] = $request->boolean('is_deal_of_the_day', false);
        $data['free_shipping'] = $request->boolean('free_shipping', false);
        $data['follow_shipping_rules'] = $request->boolean('follow_shipping_rules', true);
        if (isset($data['category_id']) && $data['category_id']) {
            $data['category'] = Category::find($data['category_id'])->name;
        } else {
            $data['category_id'] = null;
            $data['category'] = null;
        }
        if ($productType === 'single') {
            $data['price'] = $request->input('price', 0);
            $data['stock'] = (int) $request->input('stock', 0);
            $data['sku'] = $request->input('sku');
            $data['barcode'] = $request->input('barcode');
        }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = 'storage/' . $path;
            $oldPrimary = $product->images()->where('is_primary', true)->first();
            if ($oldPrimary) {
                $oldPrimary->delete();
            }
            ProductImage::create([
                'product_id' => $product->id,
                'path' => 'storage/' . $path,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }
        $removeImageIds = $request->input('remove_image_ids', []);
        if (!empty($removeImageIds)) {
            $product->images()->whereIn('id', $removeImageIds)->delete();
            if ($product->images()->where('is_primary', true)->doesntExist()) {
                $first = $product->images()->orderBy('sort_order')->first();
                if ($first) {
                    $first->update(['is_primary' => true]);
                    $data['image'] = $first->path;
                } else {
                    $data['image'] = null;
                }
            }
        }
        if ($request->hasFile('gallery')) {
            $sortOrder = $product->images()->max('sort_order') + 1;
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => 'storage/' . $path,
                    'is_primary' => false,
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        $product->update($data);

        if ($productType === 'variable') {
            $attributeTermIds = array_filter(array_map('intval', explode(',', $request->input('attribute_term_ids', ''))));
            $product->attributeTerms()->sync($attributeTermIds);
            $variations = $request->input('variations', []);
            $existingIds = [];
            foreach ($variations as $idx => $v) {
                if (!isset($v['price']) || (string)$v['price'] === '') continue;
                $termIds = $v['attribute_term_ids'] ?? [];
                if (!is_array($termIds)) $termIds = [];
                if (!empty($v['id'])) {
                    $var = ProductVariation::where('product_id', $product->id)->find($v['id']);
                    if ($var) {
                        $imagePath = $var->image;
                        if ($request->hasFile('variations.'.$v['id'].'.image')) {
                            $path = $request->file('variations.'.$v['id'].'.image')->store('products', 'public');
                            $imagePath = 'storage/' . $path;
                        }
                        $var->update([
                            'price' => $v['price'],
                            'stock' => (int) ($v['stock'] ?? 0),
                            'sku' => $v['sku'] ?? null,
                            'barcode' => $v['barcode'] ?? null,
                            'image' => $imagePath,
                        ]);
                        $var->attributeTerms()->sync($termIds);
                        $existingIds[] = $var->id;
                    }
                } else {
                    $imagePath = null;
                    if ($request->hasFile('variations.'.$idx.'.image')) {
                        $path = $request->file('variations.'.$idx.'.image')->store('products', 'public');
                        $imagePath = 'storage/' . $path;
                    }
                    $var = ProductVariation::create([
                        'product_id' => $product->id,
                        'price' => $v['price'],
                        'stock' => (int) ($v['stock'] ?? 0),
                        'sku' => $v['sku'] ?? null,
                        'barcode' => $v['barcode'] ?? null,
                        'image' => $imagePath,
                    ]);
                    $var->attributeTerms()->sync($termIds);
                    $existingIds[] = $var->id;
                }
            }
            $product->variations()->whereNotIn('id', $existingIds)->delete();
        } else {
            $product->variations()->delete();
            $product->attributeTerms()->detach();
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }
}
