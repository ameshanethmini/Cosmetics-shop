@extends('layouts.app')

@section('body-class')
page-home
@endsection

@section('content')
@if(session('success'))
<div class="container-fluid home-px mb-3">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
</div>
@endif
@if(session('error'))
<div class="container-fluid home-px mb-3">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
</div>
@endif
@if(session('info'))
<div class="container-fluid home-px mb-3">
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        {{ session('info') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
</div>
@endif
<div class="container-fluid home-px">
    <div class="row">
        <!-- Sidebar Categories -->
        <div class="col-md-3 d-none d-md-block">
            <div class="card border-0 shadow-sm">
                <div class="list-group list-group-flush">
                    @foreach($categories as $category)
                        <a href="{{ route('shop', ['category' => $category->slug]) }}" class="list-group-item list-group-item-action d-flex align-items-center py-3 border-bottom-0">
                            @if($category->icon)
                                <i class="fas {{ $category->icon }} mr-3 text-danger" style="width: 20px;"></i>
                            @endif
                            <span class="text-dark">{{ $category->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <!-- Hero Slider -->
            <div class="hero-slider mb-4">
                <div class="card border-0">
                     <img src="{{ asset('images/hero1.png') }}" class="card-img-top hero-banner-img" alt="Cosmetic Hero Banner" width="1200" height="400" decoding="async" fetchpriority="high">
                     <div class="card-img-overlay d-flex flex-column justify-content-center align-items-start p-5">
                        <!-- Content overlay if needed -->
                        <a href="{{ route('shop') }}" class="btn btn-danger btn-lg rounded-0 px-4 mt-auto">Shop Now!</a>
                     </div>
                </div>
            </div>

             <!-- Bottom Banners -->
            <div class="row">
                <div class="col-md-6 mb-4">
                     <div class="card border-0">
                        <img src="https://images.unsplash.com/photo-1616683693504-3ea7e9ad6fec?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" class="card-img-top sub-banner-img" alt="Skincare Promo" width="400" height="200" loading="lazy" decoding="async">
                         <div class="card-img-overlay d-flex align-items-end">
                             <a href="{{ route('shop') }}" class="btn btn-danger rounded-0">Shop Now!</a>
                         </div>
                    </div>
                </div>
                 <div class="col-md-6 mb-4">
                     <div class="card border-0">
                        <img src="{{ asset('images/hero2.png') }}" class="card-img-top sub-banner-img" alt="Makeup Promo" width="400" height="200" loading="lazy" decoding="async">
                         <div class="card-img-overlay d-flex align-items-end">
                             <a href="{{ route('shop') }}" class="btn btn-danger rounded-0">Shop Now!</a>
                         </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Shop by Brands (logos: public/images/brandhome – png, jpg, jpeg, gif, webp; filename = slug or name) -->
<div class="category-circles-section brands-section bg-white py-5 mt-3">
    <div class="container-fluid home-px">
        <h5 class="text-center font-weight-bold mb-4">SHOP BY BRANDS</h5>
        <div class="d-flex justify-content-center align-items-start text-center flex-wrap">
            @foreach($brands as $brand)
            <a href="{{ route('shop', ['brand' => $brand->slug]) }}" class="category-circle-item text-decoration-none mx-2 mb-3" style="width: 110px;">
                <div class="category-icon-circle mx-auto mb-2 d-flex align-items-center justify-content-center overflow-hidden" style="background: #fff;">
                    <img src="{{ asset($brand->logo_path) }}" alt="{{ $brand->name }}" class="img-fluid brand-logo-in-circle" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                    <span class="brand-circle-fallback-text text-danger font-weight-bold" style="display: none; font-size: 1.25rem;">{{ strtoupper(mb_substr($brand->name, 0, 1)) }}</span>
                </div>
                <span class="d-block small text-dark font-weight-bold">{{ $brand->name }}</span>
                @if($brand->products_count > 0)
                    <span class="d-block small text-muted">({{ $brand->products_count }})</span>
                @endif
            </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Deals of the Day (site colours: red/danger theme) – manual carousel, no auto-slide -->
@if(isset($dealOfTheDay) && $dealOfTheDay->isNotEmpty())
<div class="deals-of-the-day-section py-5" style="background: linear-gradient(180deg, #fff5f7 0%, #ffe8ec 100%);">
    <div class="container-fluid home-px">
        <h5 class="text-center font-weight-bold mb-4 section-title text-danger">
            <i class="fas fa-bolt text-danger mr-2"></i>DEALS OF THE DAY
        </h5>
        <div class="deals-carousel-wrapper position-relative">
            <button type="button" class="deals-carousel-btn deals-prev" aria-label="Previous deals"><i class="fas fa-chevron-left"></i></button>
            <button type="button" class="deals-carousel-btn deals-next" aria-label="Next deals"><i class="fas fa-chevron-right"></i></button>
            <div class="deals-carousel-track" id="dealsCarouselTrack">
                @foreach($dealOfTheDay as $deal)
                @php
                    $dStock = is_object($deal) ? (int)($deal->stock ?? 0) : (int)($deal['stock'] ?? 1);
                    $dOutOfStock = $dStock <= 0;
                    $dSlug = is_object($deal) ? $deal->slug : $deal['slug'];
                    $dPrice = is_object($deal) ? (float)$deal->price : (float)($deal['price'] ?? 0);
                    $dDisplayPrice = $dPrice;
                    if (is_object($deal) && ($deal->product_type ?? '') === 'variable' && $deal->relationLoaded('variations') && $deal->variations->isNotEmpty()) {
                        $dDisplayPrice = $deal->variations->min('price');
                    }
                @endphp
                <div class="deals-carousel-item">
                    <div class="card border-0 h-100 shadow-sm rounded deal-card">
                        <div class="deal-card-img-wrapper position-relative overflow-hidden rounded-top">
                            <a href="{{ route('product.show', $dSlug) }}" class="d-block h-100">
                                <img src="{{ asset(is_object($deal) ? ($deal->image_url ?? $deal->image) : $deal['image']) }}" class="card-img-top deal-card-img" alt="{{ is_object($deal) ? $deal->name : $deal['name'] }}" loading="lazy" decoding="async">
                            </a>
                            @if($dOutOfStock)
                                <span class="badge badge-secondary position-absolute" style="top: 10px; right: 10px;">Out of stock</span>
                            @else
                                <span class="badge badge-danger position-absolute" style="top: 10px; right: 10px;">Deal</span>
                            @endif
                        </div>
                        <div class="card-body text-center px-3 pb-3 pt-3 bg-white rounded-bottom">
                            @if(is_object($deal) && $deal->brand)
                                <p class="small text-muted mb-1">{{ $deal->brand->name }}</p>
                            @endif
                            <h6 class="product-name mb-2 font-weight-bold text-dark">{{ is_object($deal) ? $deal->name : $deal['name'] }}</h6>
                            <div class="product-price mb-2">
                                <span class="font-weight-bold text-danger" style="font-size: 1.15rem;">LKR {{ number_format($dDisplayPrice, 2) }}</span>
                            </div>
                            @if(!$dOutOfStock)
                            <a href="{{ route('product.show', $dSlug) }}" class="btn btn-danger btn-sm rounded-pill px-4">
                                {{ (is_object($deal) && ($deal->product_type ?? '') === 'variable') ? 'Select options' : 'Add to cart' }} <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                            @else
                            <span class="btn btn-secondary btn-sm rounded-pill px-4 disabled">Out of stock</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

<!-- Featured Products Section -->
<div class="products-section py-5">
    <div class="container-fluid home-px">
        <h5 class="text-center font-weight-bold mb-4 section-title">FEATURED PRODUCTS</h5>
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
                        <div class="product-overlay d-flex align-items-center justify-content-center">
                            @if($isOutOfStock)
                                <span class="btn btn-sm btn-secondary rounded-pill px-3 mr-2" style="opacity: 0.6; cursor: not-allowed; pointer-events: none;"><i class="fas fa-shopping-cart mr-1"></i> Add to Cart</span>
                            @else
                            <form action="{{ route('cart.add') }}" method="POST" class="d-inline" onclick="event.stopPropagation();">
                                @csrf
                                <input type="hidden" name="slug" value="{{ is_object($product) ? $product->slug : $product['slug'] }}">
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3 mr-2">
                                    <i class="fas fa-shopping-cart mr-1"></i> Add to Cart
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
                    </div>
                    <div class="card-body text-center px-3 pb-3 pt-3">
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
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-3">
            <a href="{{ route('shop') }}" class="btn btn-outline-danger rounded-pill px-5 py-2 font-weight-bold">
                View All Products <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</div>

<!-- Featured Brands (same logos as SHOP BY BRANDS – public/images/brandhome) -->
<div class="featured-brands-section py-5 bg-light">
    <div class="container-fluid home-px">
        <h5 class="text-center font-weight-bold mb-4 section-title">FEATURED BRANDS</h5>
        <div class="brands-marquee-wrapper">
            <div class="brands-marquee">
                <div class="brands-track">
                    @foreach($brands as $brand)
                    <a href="{{ route('shop', ['brand' => $brand->slug]) }}" class="brand-item text-decoration-none d-flex align-items-center justify-content-center">
                        <img src="{{ asset($brand->logo_path) }}" alt="{{ $brand->name }}" width="120" height="40" loading="lazy" decoding="async" style="object-fit: contain; max-height: 40px;" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                        <span class="text-muted small font-weight-bold" style="display: none;">{{ $brand->name }}</span>
                    </a>
                    @endforeach
                    @foreach($brands as $brand)
                    <a href="{{ route('shop', ['brand' => $brand->slug]) }}" class="brand-item text-decoration-none d-flex align-items-center justify-content-center">
                        <img src="{{ asset($brand->logo_path) }}" alt="{{ $brand->name }}" width="120" height="40" loading="lazy" decoding="async" style="object-fit: contain; max-height: 40px;" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                        <span class="text-muted small font-weight-bold" style="display: none;">{{ $brand->name }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
