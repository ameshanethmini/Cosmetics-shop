<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingDistrict;
use App\Models\ShippingRate;
use App\Models\ShippingZone;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $zones = ShippingZone::with('rates')->orderBy('sort_order')->get();
        $districts = ShippingDistrict::orderBy('sort_order')->orderBy('name')->get();
        return view('admin.shipping.index', compact('zones', 'districts'));
    }

    public function updateDistrictRates(Request $request)
    {
        $request->validate([
            'prices' => 'required|array',
            'prices.*' => 'nullable|numeric|min:0',
        ]);
        foreach ($request->input('prices', []) as $id => $price) {
            ShippingDistrict::where('id', $id)->update(['price' => (float) $price]);
        }
        return redirect()->route('admin.shipping.index')->with('success', 'District shipping prices updated.');
    }

    public function storeZone(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'regions' => 'nullable|string|max:500',
        ]);
        $data['sort_order'] = ShippingZone::max('sort_order') + 1;
        ShippingZone::create($data);
        return redirect()->route('admin.shipping.index')->with('success', 'Shipping zone added.');
    }

    public function updateZone(Request $request, ShippingZone $shippingZone)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'regions' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $shippingZone->update($data);
        return redirect()->route('admin.shipping.index')->with('success', 'Zone updated.');
    }

    public function destroyZone(ShippingZone $shippingZone)
    {
        $shippingZone->delete();
        return redirect()->route('admin.shipping.index')->with('success', 'Zone deleted.');
    }

    public function storeRate(Request $request)
    {
        $data = $request->validate([
            'shipping_zone_id' => 'required|exists:shipping_zones,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'estimated_days' => 'nullable|integer|min:0',
        ]);
        $data['is_active'] = true;
        ShippingRate::create($data);
        return redirect()->route('admin.shipping.index')->with('success', 'Shipping rate added.');
    }

    public function updateRate(Request $request, ShippingRate $shippingRate)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'estimated_days' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $shippingRate->update($data);
        return redirect()->route('admin.shipping.index')->with('success', 'Rate updated.');
    }

    public function destroyRate(ShippingRate $shippingRate)
    {
        $shippingRate->delete();
        return redirect()->route('admin.shipping.index')->with('success', 'Rate deleted.');
    }
}
