@extends('layouts.app')

@section('content')
@php
    $shopParams = array_filter([
        'category' => $selectedCategory !== 'all' ? $selectedCategory : null,
        'brand' => $selectedBrand !== '' ? $selectedBrand : null,
        'sort' => $sort,
        'search' => $search ?: null,
    ], fn($v) => $v !== null && $v !== '');
@endphp
<!-- Shop Page Header -->
<div class="shop-header bg-danger text-white py-4 mb-4">
    <div class="container-fluid home-px">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="font-weight-bold mb-1"><i class="fas fa-store mr-2"></i>Shop</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Shop</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 text-right d-none d-md-block">
                <span class="text-white-50">Showing {{ $products->total() > 0 ? $products->firstItem() . '–' . $products->lastItem() . ' of ' . $products->total() : 0 }} products</span>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid home-px">
    <div class="row">
        <!-- Mobile Filter Toggle -->
        <div class="col-12 d-lg-none mb-3">
            <button class="btn btn-outline-danger btn-block rounded-pill font-weight-bold" type="button" data-toggle="collapse" data-target="#shopFilters">
                <i class="fas fa-sliders-h mr-2"></i>Filters & Categories
            </button>
        </div>

        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            <div class="shop-sidebar collapse d-lg-block" id="shopFilters">
                <!-- Search -->
                <div class="filter-card card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <form action="{{ route('shop') }}" method="GET">
                            @if($selectedCategory !== 'all')<input type="hidden" name="category" value="{{ $selectedCategory }}">@endif
                            @if($selectedBrand !== '')<input type="hidden" name="brand" value="{{ $selectedBrand }}">@endif
                            <input type="hidden" name="sort" value="{{ $sort }}">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ $search }}">
                                <div class="input-group-append">
                                    <button class="btn btn-danger" type="submit"><i class="fas fa-search"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Categories Filter -->
                <div class="filter-card card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="filter-title font-weight-bold mb-3">
                            <i class="fas fa-th-list text-danger mr-2"></i>CATEGORIES
                        </h6>
                        <div class="filter-list">
                            <a href="{{ route('shop', array_filter(['sort' => $sort, 'search' => $search ?: null])) }}" 
                               class="filter-item d-flex justify-content-between align-items-center {{ $selectedCategory === 'all' && $selectedBrand === '' ? 'active' : '' }}">
                                <span>All Products</span>
                                <span class="badge badge-light">{{ $products->total() }}</span>
                            </a>
                            @foreach($categories as $category)
                            <a href="{{ route('shop', array_merge($shopParams, ['category' => $category->slug])) }}" 
                               class="filter-item d-flex justify-content-between align-items-center {{ $selectedCategory === $category->slug ? 'active' : '' }}">
                                <span>{{ $category->name }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Brands Filter -->
                @if($brands->isNotEmpty())
                <div class="filter-card card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="filter-title font-weight-bold mb-3">
                            <i class="fas fa-copyright text-danger mr-2"></i>BRANDS
                        </h6>
                        <div class="filter-list">
                            @foreach($brands as $brand)
                            <a href="{{ route('shop', array_merge($shopParams, ['brand' => $brand->slug])) }}" 
                               class="filter-item d-flex justify-content-between align-items-center {{ $selectedBrand === $brand->slug ? 'active' : '' }}">
                                <span>{{ $brand->name }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Price Filter -->
                <div class="filter-card card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="filter-title font-weight-bold mb-3">
                            <i class="fas fa-tags text-danger mr-2"></i>PRICE RANGE
                        </h6>
                        <div class="filter-list">
                            <a href="{{ route('shop', array_merge($shopParams, ['sort' => 'price_low'])) }}" 
                               class="filter-item {{ $sort === 'price_low' ? 'active' : '' }}">
                                <i class="fas fa-arrow-up mr-1 small"></i> Low to High
                            </a>
                            <a href="{{ route('shop', array_merge($shopParams, ['sort' => 'price_high'])) }}" 
                               class="filter-item {{ $sort === 'price_high' ? 'active' : '' }}">
                                <i class="fas fa-arrow-down mr-1 small"></i> High to Low
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Sort By -->
                <div class="filter-card card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="filter-title font-weight-bold mb-3">
                            <i class="fas fa-sort text-danger mr-2"></i>SORT BY
                        </h6>
                        <div class="filter-list">
                            <a href="{{ route('shop', array_merge($shopParams, ['sort' => 'default'])) }}" 
                               class="filter-item {{ $sort === 'default' ? 'active' : '' }}">
                                Default
                            </a>
                            <a href="{{ route('shop', array_merge($shopParams, ['sort' => 'name'])) }}" 
                               class="filter-item {{ $sort === 'name' ? 'active' : '' }}">
                                Name (A-Z)
                            </a>
                            <a href="{{ route('shop', array_merge($shopParams, ['sort' => 'price_low'])) }}" 
                               class="filter-item {{ $sort === 'price_low' ? 'active' : '' }}">
                                Price: Low to High
                            </a>
                            <a href="{{ route('shop', array_merge($shopParams, ['sort' => 'price_high'])) }}" 
                               class="filter-item {{ $sort === 'price_high' ? 'active' : '' }}">
                                Price: High to Low
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Promo Banner -->
                <div class="card border-0 shadow-sm overflow-hidden d-none d-lg-block">
                    <div class="bg-danger text-white text-center py-4 px-3">
                        <i class="fas fa-percentage fa-2x mb-2"></i>
                        <h5 class="font-weight-bold mb-1">SALE UP TO</h5>
                        <h2 class="font-weight-bold mb-2">50% OFF</h2>
                        <p class="small mb-3 text-white-50">On selected beauty products</p>
                        <a href="{{ route('shop') }}" class="btn btn-light btn-sm rounded-pill px-4 font-weight-bold text-danger">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <!-- Top Bar -->
            <div class="shop-topbar d-flex justify-content-between align-items-center mb-3 p-3 bg-white rounded shadow-sm">
                <div class="d-flex align-items-center">
                    <span class="text-muted mr-2 small d-none d-sm-inline">View:</span>
                    <button class="btn btn-sm btn-outline-danger active mr-1 view-btn" data-view="grid">
                        <i class="fas fa-th"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-secondary view-btn" data-view="list">
                        <i class="fas fa-list"></i>
                    </button>
                    <span class="text-muted small ml-3 d-lg-none">{{ count($products) }} items</span>
                </div>
                <div class="d-flex align-items-center">
                    <span class="text-muted small mr-2 d-none d-sm-inline">Sort by:</span>
                    <select class="custom-select custom-select-sm" style="width: auto;" onchange="window.location.href=this.value">
                        @php $sortParams = array_merge($shopParams, ['sort' => 'default']); @endphp
                        <option value="{{ route('shop', array_merge($sortParams, ['sort' => 'default'])) }}" {{ $sort === 'default' ? 'selected' : '' }}>Default</option>
                        <option value="{{ route('shop', array_merge($sortParams, ['sort' => 'name'])) }}" {{ $sort === 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                        <option value="{{ route('shop', array_merge($sortParams, ['sort' => 'price_low'])) }}" {{ $sort === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="{{ route('shop', array_merge($sortParams, ['sort' => 'price_high'])) }}" {{ $sort === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>
            </div>

            @if(count($products) > 0)
            <!-- Products -->
            <div class="row" id="productsGrid">
                @foreach($products as $product)
                @php
                    $stock = is_object($product) ? (int)($product->stock ?? 0) : (int)($product['stock'] ?? 1);
                    $isOutOfStock = $stock <= 0;
                @endphp
                <div class="col-lg-4 col-md-6 col-6 mb-4 product-col">
                    <div class="product-card card border-0 h-100 clickable-card" data-href="{{ route('product.show', is_object($product) ? $product->slug : $product['slug']) }}" style="cursor: pointer;">
                        <div class="product-img-wrapper position-relative overflow-hidden">
                            <img src="{{ asset(is_object($product) ? $product->image : $product['image']) }}" class="card-img-top product-img" alt="{{ is_object($product) ? $product->name : $product['name'] }}" width="300" height="300" loading="lazy" decoding="async">
                            <div class="product-overlay d-flex align-items-center justify-content-center">
                                @if($isOutOfStock)
                                    <span class="btn btn-sm btn-secondary rounded-pill px-3 mr-2" style="opacity: 0.6; cursor: not-allowed; pointer-events: none;"><i class="fas fa-shopping-cart mr-1"></i><span class="d-none d-sm-inline">Add to Cart</span></span>
                                @else
                                <form action="{{ route('cart.add') }}" method="POST" class="d-inline" onclick="event.stopPropagation();">
                                    @csrf
                                    <input type="hidden" name="slug" value="{{ is_object($product) ? $product->slug : $product['slug'] }}">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3 mr-2">
                                        <i class="fas fa-shopping-cart mr-1"></i><span class="d-none d-sm-inline">Add to Cart</span>
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('product.show', is_object($product) ? $product->slug : $product['slug']) }}" class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="event.stopPropagation();">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                            @if($isOutOfStock)
                                <span class="badge badge-secondary position-absolute" style="top: 10px; right: 10px;">Out of stock</span>
                            @else
                                <span class="badge badge-success position-absolute" style="top: 10px; right: 10px;">In stock</span>
                            @endif
                            <span class="badge badge-danger position-absolute product-badge">NEW</span>
                            <button class="btn btn-sm btn-light rounded-circle position-absolute wishlist-btn" onclick="event.stopPropagation();">
                                <i class="far fa-heart text-danger"></i>
                            </button>
                        </div>
                        <div class="card-body text-center px-2 px-sm-3 pb-3 pt-3">
                            <span class="badge badge-light text-muted small mb-2 d-none d-sm-inline-block">{{ is_object($product) ? $product->category : $product['category'] }}</span>
                            <h6 class="product-name mb-2">{{ is_object($product) ? $product->name : $product['name'] }}</h6>
                            <div class="product-price">
                                <span class="font-weight-bold text-danger" style="font-size: 1.1rem;">LKR {{ number_format(is_object($product) ? $product->price : $product['price'], 2) }}</span>
                            </div>
                            <div class="product-rating mt-2">
                                <i class="fas fa-star text-warning small"></i>
                                <i class="fas fa-star text-warning small"></i>
                                <i class="fas fa-star text-warning small"></i>
                                <i class="fas fa-star text-warning small"></i>
                                <i class="fas fa-star-half-alt text-warning small"></i>
                                <span class="text-muted small ml-1 d-none d-sm-inline">({{ rand(5, 120) }})</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No products found</h5>
                <p class="text-muted">Try a different category or filter</p>
                <a href="{{ route('shop') }}" class="btn btn-danger rounded-pill px-4">View All Products</a>
            </div>
            @endif

            @if($products->hasPages())
            <div class="d-flex justify-content-center mt-4">
                <nav aria-label="Shop pagination">
                    {{ $products->links('pagination::bootstrap-4') }}
                </nav>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
