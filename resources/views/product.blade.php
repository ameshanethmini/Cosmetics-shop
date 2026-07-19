@extends('layouts.app')

@section('content')
@php
    $productName = is_object($product) ? $product->name : $product['name'];
    $productSlug = is_object($product) ? $product->slug : $product['slug'];
    $galleryImages = [];
    if (is_object($product) && $product->relationLoaded('images') && $product->images->isNotEmpty()) {
        $galleryImages = $product->images->map(fn($i) => asset($i->path))->values()->all();
    } elseif (is_object($product) && $product->image) {
        $galleryImages = [asset($product->image)];
    } else {
        $mainImg = is_object($product) ? ($product->image ?? null) : ($product['image'] ?? null);
        $galleryImages = $mainImg ? [asset($mainImg)] : [];
    }
    if (empty($galleryImages) && isset($product['image'])) {
        $galleryImages = [asset($product['image'])];
    }
    $mainImageUrl = $galleryImages[0] ?? asset('images/placeholder.png');
@endphp
<!-- Breadcrumb -->
<div class="bg-light py-3 mb-4">
    <div class="container-fluid px-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-danger">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('shop') }}" class="text-danger">Shop</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">{{ $productName }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Product Detail Section -->
<div class="container-fluid px-5">
    <div class="row">
        <!-- Product Image + Gallery -->
        <div class="col-lg-5 mb-4">
            <div class="product-detail-img-wrapper bg-white rounded shadow-sm p-4 text-center position-relative">
                <img src="{{ $mainImageUrl }}" alt="{{ $productName }}" class="product-detail-img img-fluid cursor-pointer" id="mainProductImg" width="500" height="500" decoding="async" fetchpriority="high" data-gallery="product-gallery" style="cursor: pointer;">
            </div>
            @if(count($galleryImages) > 1)
            <div class="d-flex mt-3 flex-wrap justify-content-center product-thumbnails" id="productThumbnails">
                @foreach($galleryImages as $idx => $imgUrl)
                <div class="product-thumb mx-1 mb-1 {{ $idx === 0 ? 'active-thumb' : '' }}" data-index="{{ $idx }}" style="cursor: pointer;">
                    <img src="{{ $imgUrl }}" alt="Thumbnail {{ $idx + 1 }}" class="rounded border" width="80" height="80" loading="lazy" decoding="async" style="object-fit: cover;">
                </div>
                @endforeach
            </div>
            @elseif(count($galleryImages) === 1)
            <div class="d-flex mt-3 justify-content-center">
                <div class="product-thumb active-thumb mx-1" data-index="0" style="cursor: pointer;">
                    <img src="{{ $galleryImages[0] }}" alt="Thumbnail" class="rounded border" width="80" height="80" loading="lazy" decoding="async" style="object-fit: cover;">
                </div>
            </div>
            @endif
        </div>

        <!-- Product Info -->
        <div class="col-lg-7">
            <div class="product-detail-info bg-white rounded shadow-sm p-4">
                <span class="badge badge-danger mb-2">NEW ARRIVAL</span>
                <h3 class="font-weight-bold mb-2">{{ $productName }}</h3>
                
                <!-- Rating & Stock -->
                @php
                    $isVariable = is_object($product) && ($product->product_type ?? 'single') === 'variable' && $product->variations->isNotEmpty();
                    $isOutOfStock = false;
                    if ($isVariable) {
                        $isOutOfStock = $product->variations->sum('stock') <= 0;
                    } else {
                        $isOutOfStock = is_object($product) ? ((int) $product->stock <= 0) : (isset($product['stock']) && (int) $product['stock'] <= 0);
                    }
                @endphp
                <div class="d-flex align-items-center mb-3">
                    <div class="mr-2">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star-half-alt text-warning"></i>
                    </div>
                    <span class="text-muted small">({{ rand(12, 150) }} Reviews)</span>
                    <span class="text-muted mx-2">|</span>
                    @if($isOutOfStock)
                        <span class="text-danger font-weight-bold small"><i class="fas fa-times-circle mr-1"></i>Out of Stock</span>
                    @else
                        <span class="text-success small"><i class="fas fa-check-circle mr-1"></i>In Stock</span>
                    @endif
                </div>

                <!-- Price -->
                <div class="product-detail-price mb-4" id="productPriceBlock">
                    @if($isVariable)
                        @php $disp = $product->display_price; @endphp
                        @if(is_array($disp))
                            <span class="h3 font-weight-bold text-danger">LKR {{ number_format($disp['min'], 2) }} – LKR {{ number_format($disp['max'], 2) }}</span>
                        @else
                            <span class="h3 font-weight-bold text-danger">LKR {{ number_format($disp, 2) }}</span>
                        @endif
                        <span class="d-block small text-muted mt-1" id="selectedVariationPrice"></span>
                    @else
                        @php $price = is_object($product) ? (float)$product->price : (float)($product['price'] ?? 0); @endphp
                        <span class="h3 font-weight-bold text-danger">LKR {{ number_format($price, 2) }}</span>
                        <span class="text-muted ml-2" style="text-decoration: line-through; font-size: 1.1rem;">LKR {{ number_format($price * 1.3, 2) }}</span>
                        <span class="badge badge-success ml-2 py-1 px-2">-30% OFF</span>
                    @endif
                </div>

                <!-- Category -->
                <div class="mb-3">
                    <span class="text-muted">Category:</span>
                    @if(is_object($product) && is_object($product->category))
                        <a href="{{ route('shop', ['category' => $product->category->slug]) }}" class="text-danger font-weight-bold">{{ $product->category->name }}</a>
                    @elseif(is_object($product) && $product->category)
                        <span class="font-weight-bold">{{ is_string($product->category) ? $product->category : '—' }}</span>
                    @else
                        <span class="font-weight-bold">{{ $product['category'] ?? '—' }}</span>
                    @endif
                </div>
                @if(is_object($product) && $product->brand)
                <!-- Brand -->
                <div class="mb-3">
                    <span class="text-muted">Brand:</span>
                    <span class="font-weight-bold">{{ $product->brand->name }}</span>
                </div>
                @endif

                @if($isVariable)
                <!-- Variation selectors -->
                <div class="mb-4" id="variationSelectors">
                    @php
                        $attrs = $product->attributeTerms->groupBy('attribute_id');
                    @endphp
                    @foreach($attrs as $attrId => $terms)
                        @php $attr = $terms->first()->attribute; @endphp
                        <div class="form-group mb-2">
                            <label class="font-weight-bold">{{ $attr->name }}</label>
                            <div class="d-flex flex-wrap">
                                @foreach($terms as $t)
                                    <button type="button" class="btn btn-outline-secondary btn-sm mr-2 mb-1 variation-option" data-attribute-id="{{ $attr->id }}" data-term-id="{{ $t->id }}">{{ $t->name }}</button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                    <input type="hidden" name="variation_id" id="selectedVariationId" value="">
                </div>
                @endif

                <hr>

                @if($isOutOfStock)
                    <div class="alert alert-warning mb-3">
                        <i class="fas fa-exclamation-triangle mr-2"></i><strong>Out of Stock.</strong> This product is currently unavailable. Check back later or contact us.
                    </div>
                @endif

                @if(!$isOutOfStock)
                <!-- Quantity Selector -->
                <div class="d-flex align-items-center mb-4">
                    <span class="mr-3 font-weight-bold">Quantity:</span>
                    <div class="input-group quantity-selector" style="width: 140px;">
                        <div class="input-group-prepend">
                            <button class="btn btn-outline-danger btn-qty" type="button" onclick="changeQty(-1)">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                        <input type="number" class="form-control text-center border-danger" value="1" min="1" id="qtyInput">
                        <div class="input-group-append">
                            <button class="btn btn-outline-danger btn-qty" type="button" onclick="changeQty(1)">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="d-flex flex-wrap mb-4">
                    @if($isOutOfStock)
                        <button type="button" class="btn btn-secondary btn-lg rounded-pill px-5 mr-3 mb-2" disabled style="opacity: 0.5; cursor: not-allowed; pointer-events: none;">
                            <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                        </button>
                        <button type="button" class="btn btn-secondary btn-lg rounded-pill px-5 mr-3 mb-2" disabled style="opacity: 0.5; cursor: not-allowed; pointer-events: none;">
                            <i class="fas fa-bolt mr-2"></i> Buy Now
                        </button>
                    @else
                    <form action="{{ route('cart.add') }}" method="POST" class="mr-3 mb-2" id="addToCartForm">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $productSlug }}">
                        <input type="hidden" name="qty" id="cartQty" value="1">
                        @if($isVariable)
                        <input type="hidden" name="variation_id" id="cartVariationId" value="">
                        @endif
                        <button type="submit" class="btn btn-danger btn-lg rounded-pill px-5 btn-add-cart" id="addToCartBtn" {{ $isVariable ? 'disabled' : '' }}>
                            <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                        </button>
                    </form>
                    <form action="{{ route('cart.add') }}" method="POST" class="mr-3 mb-2" id="buyNowForm">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $productSlug }}">
                        <input type="hidden" name="qty" id="buyQty" value="1">
                        <input type="hidden" name="buy_now" value="1">
                        @if($isVariable)
                        <input type="hidden" name="variation_id" id="buyNowVariationId" value="">
                        @endif
                        <button type="submit" class="btn btn-dark btn-lg rounded-pill px-5 btn-buy-now" id="buyNowBtn" {{ $isVariable ? 'disabled' : '' }}>
                            <i class="fas fa-bolt mr-2"></i> Buy Now
                        </button>
                    </form>
                    @endif
                    <button class="btn btn-outline-danger btn-lg rounded-circle mb-2 btn-wishlist-detail">
                        <i class="far fa-heart"></i>
                    </button>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <h6 class="font-weight-bold mb-2">Description</h6>
                    <p class="text-muted" style="line-height: 1.8;">
                        @if(is_object($product) && $product->description)
                            {!! nl2br(e($product->description)) !!}
                        @else
                            Premium quality {{ strtolower($productName) }}. This product is carefully curated for the best beauty experience.
                            Made with high-quality ingredients, suitable for all skin types. Perfect for daily use,
                            this product delivers exceptional results with gentle care for your skin.
                        @endif
                    </p>
                </div>

                <!-- Features -->
                <div class="row text-center mt-3">
                    <div class="col-4">
                        <div class="feature-box p-3 rounded bg-light">
                            <i class="fas fa-truck text-danger mb-2 fa-lg"></i>
                            <p class="small mb-0 font-weight-bold">Free Delivery</p>
                            <p class="small text-muted mb-0">Island Wide</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="feature-box p-3 rounded bg-light">
                            <i class="fas fa-undo text-danger mb-2 fa-lg"></i>
                            <p class="small mb-0 font-weight-bold">Easy Returns</p>
                            <p class="small text-muted mb-0">7 Days Return</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="feature-box p-3 rounded bg-light">
                            <i class="fas fa-shield-alt text-danger mb-2 fa-lg"></i>
                            <p class="small mb-0 font-weight-bold">100% Original</p>
                            <p class="small text-muted mb-0">Guaranteed</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <div class="mt-5 mb-4">
        <h5 class="text-center font-weight-bold mb-4 section-title">RELATED PRODUCTS</h5>
        <div class="row">
            @foreach($relatedProducts as $related)
            @php
                $relStock = is_object($related) ? (int)($related->stock ?? 0) : (int)($related['stock'] ?? 1);
                $relOutOfStock = $relStock <= 0;
                $relSlug = is_object($related) ? $related->slug : $related['slug'];
            @endphp
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-card card border-0 h-100">
                    <div class="product-img-wrapper position-relative overflow-hidden">
                        <a href="{{ route('product.show', $relSlug) }}">
                            <img src="{{ asset(is_object($related) ? $related->image : $related['image']) }}" class="card-img-top product-img" alt="{{ is_object($related) ? $related->name : $related['name'] }}" width="300" height="300" loading="lazy" decoding="async">
                        </a>
                        @if($relOutOfStock)
                            <span class="badge badge-secondary position-absolute" style="top: 10px; right: 10px;">Out of stock</span>
                        @else
                            <span class="badge badge-success position-absolute" style="top: 10px; right: 10px;">In stock</span>
                        @endif
                        <div class="product-overlay d-flex align-items-center justify-content-center">
                            @if($relOutOfStock)
                                <span class="btn btn-sm btn-secondary rounded-pill px-3 mr-2" style="opacity: 0.6; cursor: not-allowed; pointer-events: none;"><i class="fas fa-shopping-cart mr-1"></i> Add to Cart</span>
                            @else
                            <form action="{{ route('cart.add') }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="slug" value="{{ $relSlug }}">
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3 mr-2">
                                    <i class="fas fa-shopping-cart mr-1"></i> Add to Cart
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('product.show', $relSlug) }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                        <span class="badge badge-danger position-absolute product-badge">NEW</span>
                    </div>
                    <div class="card-body text-center px-3 pb-3 pt-3">
                        <h6 class="product-name mb-2">{{ is_object($related) ? $related->name : $related['name'] }}</h6>
                        <div class="product-price">
                            <span class="font-weight-bold text-danger" style="font-size: 1.1rem;">LKR {{ number_format(is_object($related) ? $related->price : $related['price'], 2) }}</span>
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
    </div>
</div>

<!-- Product image lightbox -->
<div id="productLightbox" class="position-fixed w-100 h-100" style="display: none; left: 0; top: 0; background: rgba(0,0,0,0.9); z-index: 9999; align-items: center; justify-content: center;" tabindex="-1">
    <button type="button" class="position-absolute btn btn-light rounded-circle border-0 shadow" style="top: 15px; right: 15px; z-index: 10001; width: 44px; height: 44px; font-size: 1.5rem; line-height: 1;" id="lightboxClose">&times;</button>
    <button type="button" class="position-absolute btn btn-light rounded-circle border-0 shadow d-none" id="lightboxPrev" style="left: 15px; z-index: 10001; width: 44px; height: 44px;">&lsaquo;</button>
    <button type="button" class="position-absolute btn btn-light rounded-circle border-0 shadow d-none" id="lightboxNext" style="right: 15px; z-index: 10001; width: 44px; height: 44px;">&rsaquo;</button>
    <img src="" alt="Enlarge" id="lightboxImg" class="img-fluid" style="max-height: 90vh; max-width: 90vw;">
</div>

<script>
var productGallery = @json($galleryImages);
var productLightbox = document.getElementById('productLightbox');
var lightboxImg = document.getElementById('lightboxImg');
var mainProductImg = document.getElementById('mainProductImg');
var currentGalleryIndex = 0;

if (productGallery.length) {
    document.getElementById('mainProductImg').addEventListener('click', function() {
        currentGalleryIndex = 0;
        lightboxImg.src = productGallery[0];
        productLightbox.style.display = 'flex';
        productLightbox.focus();
    });
    productLightbox.addEventListener('click', function(e) {
        if (e.target === productLightbox || e.target.id === 'lightboxClose') {
            productLightbox.style.display = 'none';
        }
    });
    document.getElementById('lightboxClose').addEventListener('click', function() { productLightbox.style.display = 'none'; });
    if (productGallery.length > 1) {
        document.getElementById('lightboxPrev').classList.remove('d-none');
        document.getElementById('lightboxNext').classList.remove('d-none');
        document.getElementById('lightboxPrev').addEventListener('click', function(e) { e.stopPropagation(); currentGalleryIndex = (currentGalleryIndex - 1 + productGallery.length) % productGallery.length; lightboxImg.src = productGallery[currentGalleryIndex]; });
        document.getElementById('lightboxNext').addEventListener('click', function(e) { e.stopPropagation(); currentGalleryIndex = (currentGalleryIndex + 1) % productGallery.length; lightboxImg.src = productGallery[currentGalleryIndex]; });
    }
    document.querySelectorAll('.product-thumb').forEach(function(thumb, idx) {
        thumb.addEventListener('click', function() {
            var idx = parseInt(this.getAttribute('data-index'), 10);
            if (productGallery[idx]) {
                mainProductImg.src = productGallery[idx];
                currentGalleryIndex = idx;
                document.querySelectorAll('.product-thumb').forEach(function(t) { t.classList.remove('active-thumb'); });
                this.classList.add('active-thumb');
            }
        });
    });
}

function changeQty(delta) {
    var input = document.getElementById('qtyInput');
    if (!input) return;
    var val = parseInt(input.value, 10) + delta;
    if (val < 1) val = 1;
    input.value = val;
    var cq = document.getElementById('cartQty');
    var bq = document.getElementById('buyQty');
    if (cq) cq.value = val;
    if (bq) bq.value = val;
}

@if($isVariable && is_object($product))
@php
    $variationsDataForJs = $product->variations->map(function($v) {
        return [
            'id' => $v->id,
            'price' => (float) $v->price,
            'stock' => (int) $v->stock,
            'term_ids' => $v->attributeTerms->pluck('id')->sort()->values()->all(),
            'image' => $v->image ? asset($v->image) : null,
        ];
    })->values()->all();
@endphp
var variationsData = @json($variationsDataForJs);
var variationSelectors = document.getElementById('variationSelectors');
if (variationSelectors && variationsData.length) {
    var selectedTerms = {};
    variationSelectors.querySelectorAll('.variation-option').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var attrId = this.getAttribute('data-attribute-id');
            var termId = parseInt(this.getAttribute('data-term-id'), 10);
            selectedTerms[attrId] = termId;
            variationSelectors.querySelectorAll('.variation-option[data-attribute-id="' + attrId + '"]').forEach(function(b) { b.classList.remove('active', 'btn-danger'); b.classList.add('btn-outline-secondary'); });
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-danger', 'active');
            var termIds = Object.keys(selectedTerms).sort().map(function(k) { return selectedTerms[k]; }).sort(function(a,b) { return a - b; });
            var match = variationsData.find(function(v) {
                var vids = v.term_ids.slice().sort(function(a,b) { return a - b; });
                return vids.length === termIds.length && vids.every(function(id, i) { return id === termIds[i]; });
            });
            var priceEl = document.getElementById('selectedVariationPrice');
            var cartVar = document.getElementById('cartVariationId');
            var buyVar = document.getElementById('buyNowVariationId');
            var addBtn = document.getElementById('addToCartBtn');
            var buyBtn = document.getElementById('buyNowBtn');
            if (match) {
                if (priceEl) priceEl.textContent = 'LKR ' + match.price.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                if (cartVar) cartVar.value = match.id;
                if (buyVar) buyVar.value = match.id;
                if (addBtn) { addBtn.disabled = false; addBtn.classList.remove('disabled'); }
                if (buyBtn) { buyBtn.disabled = false; buyBtn.classList.remove('disabled'); }
                if (mainProductImg && match.image) {
                    mainProductImg.src = match.image;
                    document.querySelectorAll('.product-thumb').forEach(function(t) { t.classList.remove('active-thumb'); });
                    var firstThumb = document.querySelector('.product-thumb[data-index="0"]');
                    if (firstThumb) firstThumb.classList.add('active-thumb');
                } else if (mainProductImg && productGallery && productGallery[0]) {
                    mainProductImg.src = productGallery[0];
                }
            } else {
                if (priceEl) priceEl.textContent = '';
                if (cartVar) cartVar.value = '';
                if (buyVar) buyVar.value = '';
                if (addBtn) { addBtn.disabled = true; addBtn.classList.add('disabled'); }
                if (buyBtn) { buyBtn.disabled = true; buyBtn.classList.add('disabled'); }
                if (mainProductImg && productGallery && productGallery[0]) {
                    mainProductImg.src = productGallery[0];
                }
            }
        });
    });
}
@endif
</script>
@endsection
