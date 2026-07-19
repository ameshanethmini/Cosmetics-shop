<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeTerm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AttributeController extends Controller
{
    public function index()
    {
        $attributes = Attribute::with('terms')->orderBy('name')->get();
        return view('admin.attributes.index', compact('attributes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'terms' => 'nullable|string', // comma or newline separated
        ]);
        $slug = Str::slug($data['name']);
        if (Attribute::where('slug', $slug)->exists()) {
            return redirect()->route('admin.attributes.index')->with('error', 'An attribute with that name already exists.');
        }
        $attr = Attribute::create(['name' => $data['name'], 'slug' => $slug]);
        $termsRaw = preg_split('/[\s,]+/', trim($data['terms'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
        foreach (array_unique($termsRaw) as $i => $name) {
            $termSlug = Str::slug($name);
            if ($termSlug && !$attr->terms()->where('slug', $termSlug)->exists()) {
                AttributeTerm::create([
                    'attribute_id' => $attr->id,
                    'name' => $name,
                    'slug' => $termSlug,
                    'sort_order' => $i,
                ]);
            }
        }
        return redirect()->route('admin.attributes.index')->with('success', 'Attribute added.');
    }

    public function update(Request $request, Attribute $attribute)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'terms' => 'nullable|string',
        ]);
        $slug = Str::slug($data['name']);
        if (Attribute::where('slug', $slug)->where('id', '!=', $attribute->id)->exists()) {
            return redirect()->route('admin.attributes.index')->with('error', 'An attribute with that name already exists.');
        }
        $attribute->update(['name' => $data['name'], 'slug' => $slug]);
        $termsRaw = preg_split('/[\s,]+/', trim($data['terms'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
        $existing = $attribute->terms()->pluck('slug', 'id')->toArray();
        $seen = [];
        foreach (array_unique($termsRaw) as $i => $name) {
            $termSlug = Str::slug($name);
            if (!$termSlug) continue;
            $seen[] = $termSlug;
            $term = $attribute->terms()->where('slug', $termSlug)->first();
            if ($term) {
                $term->update(['name' => $name, 'sort_order' => $i]);
            } else {
                AttributeTerm::create([
                    'attribute_id' => $attribute->id,
                    'name' => $name,
                    'slug' => $termSlug,
                    'sort_order' => $i,
                ]);
            }
        }
        foreach ($attribute->terms as $t) {
            if (!in_array($t->slug, $seen)) {
                $t->delete();
            }
        }
        return redirect()->route('admin.attributes.index')->with('success', 'Attribute updated.');
    }

    public function destroy(Attribute $attribute)
    {
        $attribute->delete();
        return redirect()->route('admin.attributes.index')->with('success', 'Attribute deleted.');
    }
}
