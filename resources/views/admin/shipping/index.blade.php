@extends('admin.layouts.app')

@section('title', 'Shipping')
@section('page-title', 'Shipping Zones & Rates')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="mb-0"><i class="fas fa-map-marker-alt text-primary mr-2"></i>Shipping by District (Sri Lanka – 25 districts)</h5>
    </div>
    <div class="card-body">
        <p class="text-muted small mb-3">Set shipping price per district. Checkout will use the selected district to calculate shipping. Products with "Free shipping" skip this; products with "Follow shipping rules" use the district price.</p>
        <form action="{{ route('admin.shipping.districts.update') }}" method="POST">
            @csrf
            <div class="row">
                @foreach($districts as $d)
                <div class="col-md-4 col-lg-3 form-group mb-2">
                    <label class="small mb-0">{{ $d->name }}</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text">Rs</span></div>
                        <input type="number" name="prices[{{ $d->id }}]" class="form-control" step="0.01" min="0" value="{{ $d->price }}" placeholder="0">
                    </div>
                </div>
                @endforeach
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Save district prices</button>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="mb-0">Add Shipping Zone</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.shipping.zones.store') }}" method="POST" class="row">
            @csrf
            <div class="col-md-4 form-group">
                <label>Zone Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Island Wide" value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 form-group">
                <label>Regions (optional)</label>
                <input type="text" name="regions" class="form-control @error('regions') is-invalid @enderror" placeholder="e.g. Colombo, Kandy, Galle" value="{{ old('regions') }}">
                @error('regions') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 form-group d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Add Zone</button>
            </div>
        </form>
    </div>
</div>

@foreach($zones as $zone)
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h5 class="mb-1">{{ $zone->name }}</h5>
            @if($zone->regions)<small class="text-muted">{{ $zone->regions }}</small>@endif
        </div>
        <div class="d-flex align-items-center gap-2">
            <form action="{{ route('admin.shipping.zones.update', $zone) }}" method="POST" class="d-inline">
                @csrf
                @method('PUT')
                <div class="custom-control custom-switch d-inline-block mr-2">
                    <input type="hidden" name="name" value="{{ $zone->name }}">
                    <input type="hidden" name="regions" value="{{ $zone->regions }}">
                    <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="zone-{{ $zone->id }}" {{ $zone->is_active ? 'checked' : '' }} onchange="this.form.submit()">
                    <label class="custom-control-label" for="zone-{{ $zone->id }}">Active</label>
                </div>
            </form>
            <form action="{{ route('admin.shipping.zones.destroy', $zone) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this zone and its rates?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Delete Zone</button>
            </form>
        </div>
    </div>
    <div class="card-body">
        <h6 class="font-weight-bold mb-3">Rates</h6>
        <form action="{{ route('admin.shipping.rates.store') }}" method="POST" class="row mb-3">
            @csrf
            <input type="hidden" name="shipping_zone_id" value="{{ $zone->id }}">
            <div class="col-md-3 form-group mb-0">
                <input type="text" name="name" class="form-control form-control-sm" placeholder="Rate name (e.g. Standard)" required>
            </div>
            <div class="col-md-2 form-group mb-0">
                <input type="number" name="price" step="0.01" min="0" class="form-control form-control-sm" placeholder="Price (Rs)" required>
            </div>
            <div class="col-md-2 form-group mb-0">
                <input type="number" name="min_order_amount" step="0.01" min="0" class="form-control form-control-sm" placeholder="Free above (Rs)">
            </div>
            <div class="col-md-2 form-group mb-0">
                <input type="number" name="estimated_days" min="0" class="form-control form-control-sm" placeholder="Days">
            </div>
            <div class="col-md-2 form-group mb-0">
                <button type="submit" class="btn btn-sm btn-primary">Add Rate</button>
            </div>
        </form>
        @if($zone->rates->isEmpty())
            <p class="text-muted small mb-0">No rates. Add one above.</p>
        @else
            <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Free above</th>
                        <th>Est. days</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($zone->rates as $rate)
                        <tr>
                            <td>{{ $rate->name }}</td>
                            <td>Rs {{ number_format($rate->price, 0) }}</td>
                            <td>{{ $rate->min_order_amount ? 'Rs ' . number_format($rate->min_order_amount, 0) : '—' }}</td>
                            <td>{{ $rate->estimated_days ? $rate->estimated_days . ' days' : '—' }}</td>
                            <td>
                                <form action="{{ route('admin.shipping.rates.destroy', $rate) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this rate?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        @endif
    </div>
</div>
@endforeach

@if($zones->isEmpty())
    <p class="text-muted">Add a shipping zone above to get started.</p>
@endif
@endsection
