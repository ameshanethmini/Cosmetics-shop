@extends('admin.layouts.app')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')
@if(request('low_stock'))
    <div class="alert alert-warning mb-3">
        <i class="fas fa-box-open mr-2"></i>Showing only products with stock &le; 5. <a href="{{ route('admin.products.index') }}">View all products</a>
    </div>
@endif
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex flex-wrap align-items-center justify-content-between">
        <form method="GET" class="form-inline mb-2 mb-md-0">
            @if(request('low_stock'))<input type="hidden" name="low_stock" value="1">@endif
            <input type="text" name="search" class="form-control form-control-sm mr-2" placeholder="Search..." value="{{ request('search') }}">
            <select name="category" class="form-control form-control-sm mr-2">
                <option value="">All categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Search</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Add Product</a>
    </div>
    <div class="card-body p-0">
        @if($products->isEmpty())
            <p class="text-muted p-4 mb-0">No products. <a href="{{ route('admin.products.create') }}">Add one</a>.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th width="140">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    @if($product->image)
                                        <img src="{{ asset($product->image) }}" alt="" width="50" height="50" loading="lazy" decoding="async" style="width:50px;height:50px;object-fit:cover;border-radius:6px;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:50px;height:50px;"><i class="fas fa-image text-muted"></i></div>
                                    @endif
                                </td>
                                <td><strong>{{ $product->name }}</strong></td>
<td>{{ $product->category?->name ?? $product->category ?? '—' }}</td>
                                <td>{{ $product->brand?->name ?? '—' }}</td>
                                <td>Rs {{ number_format($product->price, 0) }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>{{ $product->sort_order ?? 0 }}</td>
                                <td>
                                    @if($product->is_active)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    @if($products->hasPages())
        <div class="card-footer bg-white border-0">{{ $products->links() }}</div>
    @endif
</div>
@endsection
