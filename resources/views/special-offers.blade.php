@extends('layouts.app')

@section('content')
<div class="shop-header bg-danger text-white py-4 mb-4">
    <div class="container-fluid px-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="font-weight-bold mb-1"><i class="fas fa-tags mr-2"></i>Special Offers</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Special Offers</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-5 py-4">
    @if($products->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-tags fa-4x text-muted mb-3 opacity-50"></i>
            <h5 class="text-muted">No offers at the moment</h5>
            <p class="text-muted">Check back soon for great deals!</p>
            <a href="{{ route('shop') }}" class="btn btn-danger rounded-pill px-4">Browse Shop</a>
        </div>
    @else
        <div class="row">
            @foreach($products as $product)
            @php
                $stock = is_object($product) ? (int)($product->stock ?? 0) : (int)($product['stock'] ?? 1);
                $isOutOfStock = $stock <= 0;
            @endphp
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-card card border-0 h-100 clickable-card" data-href="{{ route('product.show', is_object($product) ? $product->slug : $product['slug']) }}" style="cursor: pointer;">
                    <div class="product-img-wrapper position-relative overflow-hidden">
                        <img src="{{ asset(is_object($product) ? $product->image : $product['image']) }}" class="card-img-top product-img" alt="{{ is_object($product) ? $product->name : $product['name'] }}" width="300" height="300" loading="lazy" decoding="async">
                        <span class="badge badge-danger position-absolute" style="top: 10px; left: 10px;">OFFER</span>
                        @if($isOutOfStock)
                            <span class="badge badge-secondary position-absolute" style="top: 10px; right: 10px;">Out of stock</span>
                        @else
                            <span class="badge badge-success position-absolute" style="top: 10px; right: 10px;">In stock</span>
                        @endif
                        <div class="product-overlay d-flex align-items-center justify-content-center">
                            @if($isOutOfStock)
                                <span class="btn btn-sm btn-secondary rounded-pill px-3 mr-2" style="opacity: 0.6; cursor: not-allowed; pointer-events: none;"><i class="fas fa-shopping-cart mr-1"></i> Add to Cart</span>
                            @else
                            <form action="{{ route('cart.add') }}" method="POST" class="d-inline" onclick="event.stopPropagation();">
                                @csrf
                                <input type="hidden" name="slug" value="{{ is_object($product) ? $product->slug : $product['slug'] }}">
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3 mr-2"><i class="fas fa-shopping-cart mr-1"></i> Add to Cart</button>
                            </form>
                            @endif
                            <a href="{{ route('product.show', is_object($product) ? $product->slug : $product['slug']) }}" class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="event.stopPropagation();"><i class="fas fa-eye"></i></a>
                        </div>
                    </div>
                    <div class="card-body text-center px-3 pb-3 pt-3">
                        <h6 class="product-name mb-2">{{ is_object($product) ? $product->name : $product['name'] }}</h6>
                        <span class="font-weight-bold text-danger" style="font-size: 1.1rem;">LKR {{ number_format(is_object($product) ? $product->price : $product['price'], 2) }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-3">
            <a href="{{ route('shop') }}" class="btn btn-outline-danger rounded-pill px-5 py-2 font-weight-bold">View All Products <i class="fas fa-arrow-right ml-2"></i></a>
        </div>
    @endif
</div>
@endsection
