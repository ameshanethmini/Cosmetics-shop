@extends('layouts.app')

@push('styles')
<style>
.checkout-page { --ch-primary: #E60023; --ch-bg: #f8f9fa; --ch-card: #fff; --ch-border: #e9ecef; --ch-text: #212529; --ch-muted: #6c757d; }
.checkout-page .checkout-hero { background: linear-gradient(135deg, #E60023 0%, #c41223 100%); color: #fff; padding: 1.75rem 0; margin-bottom: 2rem; }
.checkout-page .checkout-hero h1 { font-size: 1.75rem; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 0.35rem; }
.checkout-page .checkout-hero .breadcrumb { background: transparent; padding: 0; }
.checkout-page .checkout-hero .breadcrumb-item a { color: rgba(255,255,255,0.85); text-decoration: none; }
.checkout-page .checkout-hero .breadcrumb-item.active { color: #fff; font-weight: 500; }
.checkout-page .section-card { background: var(--ch-card); border-radius: 12px; border: 1px solid var(--ch-border); box-shadow: 0 1px 3px rgba(0,0,0,0.04); overflow: hidden; margin-bottom: 1.5rem; }
.checkout-page .section-card .section-title { font-size: 0.95rem; font-weight: 600; color: var(--ch-text); padding: 1rem 1.25rem; border-bottom: 1px solid var(--ch-border); background: #fafafa; display: flex; align-items: center; gap: 0.5rem; }
.checkout-page .section-card .section-title i { color: var(--ch-primary); opacity: 0.9; }
.checkout-page .section-card .section-body { padding: 1.25rem 1.25rem 1.5rem; }
.checkout-page .form-label { font-size: 0.8rem; font-weight: 600; color: var(--ch-text); margin-bottom: 0.4rem; }
.checkout-page .form-control { border-radius: 8px; border: 1px solid var(--ch-border); padding: 0.6rem 0.85rem; font-size: 0.9rem; }
.checkout-page .form-control:focus { border-color: var(--ch-primary); box-shadow: 0 0 0 3px rgba(230,0,35,0.12); }
.checkout-page .payment-option { border-radius: 10px; border: 2px solid var(--ch-border); padding: 1rem 1.15rem; margin-bottom: 0.75rem; cursor: pointer; transition: all 0.2s; background: #fff; }
.checkout-page .payment-option:hover { border-color: #dee2e6; background: #f8f9fa; }
.checkout-page .payment-option.active-payment { border-color: var(--ch-primary); background: rgba(230,0,35,0.04); }
.checkout-page .payment-option input { cursor: pointer; }
.checkout-page .payment-option label { cursor: pointer; margin-bottom: 0; width: 100%; }
.checkout-page .order-summary-card { background: var(--ch-card); border-radius: 12px; border: 1px solid var(--ch-border); box-shadow: 0 1px 3px rgba(0,0,0,0.04); overflow: hidden; position: sticky; top: 140px; }
.checkout-page .order-summary-card .summary-header { padding: 1rem 1.25rem; border-bottom: 1px solid var(--ch-border); font-weight: 600; font-size: 0.95rem; background: #fafafa; }
.checkout-page .order-items-wrap { padding: 1rem 1.25rem; max-height: 280px; overflow-y: auto; }
.checkout-page .order-item { display: flex; align-items: center; gap: 0.85rem; padding: 0.6rem 0; border-bottom: 1px solid #f0f0f0; }
.checkout-page .order-item:last-child { border-bottom: none; }
.checkout-page .order-item img { width: 56px; height: 56px; object-fit: cover; border-radius: 8px; }
.checkout-page .order-item .item-name { font-size: 0.85rem; color: var(--ch-text); flex: 1; }
.checkout-page .order-item .item-price { font-size: 0.85rem; font-weight: 600; color: var(--ch-text); }
.checkout-page .order-totals { padding: 1rem 1.25rem 1.25rem; border-top: 1px solid var(--ch-border); background: #fafafa; }
.checkout-page .order-totals .row-total { display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 0.5rem; }
.checkout-page .order-totals .row-total.final { font-size: 1.1rem; font-weight: 700; margin-top: 0.5rem; padding-top: 0.75rem; border-top: 1px solid var(--ch-border); }
.checkout-page .order-totals .row-total.final .val { color: var(--ch-primary); }
.checkout-page .btn-place-order { background: linear-gradient(135deg, #E60023 0%, #c41223 100%); border: none; border-radius: 10px; padding: 0.9rem 1.5rem; font-weight: 600; font-size: 1rem; letter-spacing: 0.01em; box-shadow: 0 2px 8px rgba(230,0,35,0.35); transition: transform 0.15s, box-shadow 0.15s; }
.checkout-page .btn-place-order:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(230,0,35,0.4); color: #fff; }
.checkout-page .secure-note { font-size: 0.75rem; color: var(--ch-muted); margin-top: 0.75rem; display: flex; align-items: center; justify-content: center; gap: 0.35rem; }
.checkout-page #bank-details-box { border-radius: 10px; border: 1px solid var(--ch-border); padding: 1rem; background: #f8f9fa; margin-top: 0.75rem; }
.checkout-page .district-search-wrap { position: relative; }
.checkout-page #district-search { border-radius: 8px 8px 0 0; border-bottom: 0; }
.checkout-page #district { border-radius: 0 0 8px 8px; }
.checkout-page .guest-hint { font-size: 0.8rem; color: var(--ch-muted); padding: 0.6rem 0.75rem; background: #f0f4f8; border-radius: 8px; margin-bottom: 1rem; }
.checkout-page .empty-cart-icon { opacity: 0.2; }
</style>
@endpush

@section('content')
<div class="checkout-page">
    <div class="checkout-hero">
        <div class="container-fluid px-4 px-md-5">
            <h1><i class="fas fa-lock mr-2" style="opacity:0.9;"></i>Checkout</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cart') }}">Cart</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container-fluid px-4 px-md-5 pb-5">
        @if(count($cartItems) > 0)
        @php
            $hasBank = $paymentMethods->contains('code', 'bank');
            $locale = app()->getLocale();
            $bankInstruction = $locale === 'si' ? ($bankConfig['instructions_si'] ?: $bankConfig['instructions_en']) : ($locale === 'ta' ? ($bankConfig['instructions_ta'] ?: $bankConfig['instructions_en']) : ($bankConfig['instructions_en'] ?? ''));
        @endphp
        <form action="{{ route('checkout.place') }}" method="POST" id="checkout-form" @if($hasBank) enctype="multipart/form-data" @endif>
            @csrf
            <div class="row">
                <div class="col-lg-7">
                    <!-- Billing -->
                    <div class="section-card">
                        <div class="section-title"><i class="fas fa-user"></i> Contact & delivery</div>
                        <div class="section-body">
                            @guest
                                <p class="guest-hint mb-3"><i class="fas fa-info-circle mr-1"></i> Guest checkout – enter your details below, or <a href="{{ route('login') }}">sign in</a> to use your account.</p>
                            @else
                                @if(!auth()->user()->isAdmin())
                                    <p class="guest-hint mb-3 text-success"><i class="fas fa-user mr-1"></i> Signed in as <strong>{{ auth()->user()->name }}</strong></p>
                                @endif
                            @endguest
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="form-label">Full name <span class="text-danger">*</span></label>
                                    <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" placeholder="John Doe" value="{{ old('customer_name', auth()->check() && !auth()->user()->isAdmin() ? auth()->user()->name : '') }}" required>
                                    @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="customer_email" class="form-control @error('customer_email') is-invalid @enderror" placeholder="john@example.com" value="{{ old('customer_email', auth()->check() && !auth()->user()->isAdmin() ? auth()->user()->email : '') }}" required>
                                    @error('customer_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="tel" name="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror" placeholder="+94 7X XXX XXXX" value="{{ old('customer_phone') }}" required>
                                @error('customer_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Delivery address <span class="text-danger">*</span></label>
                                <textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror" rows="2" placeholder="Street, area, landmark" required>{{ old('shipping_address') }}</textarea>
                                @error('shipping_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">District <span class="text-danger">*</span></label>
                                <div class="district-search-wrap">
                                    <input type="text" id="district-search" class="form-control" placeholder="Search district..." autocomplete="off">
                                    <select name="district" id="district" class="form-control @error('district') is-invalid @enderror" required>
                                        @foreach($districts as $d)
                                        <option value="{{ $d->name }}" data-price="{{ (float)$d->price }}" {{ (old('district', $selectedDistrict) === $d->name) ? 'selected' : '' }}>{{ $d->name }} — Rs {{ number_format($d->price, 0) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('district') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="form-label">City / area</label>
                                    <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" placeholder="e.g. Colombo 03" value="{{ old('city') }}">
                                    @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="form-label">Postal code</label>
                                    <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" placeholder="00100" value="{{ old('postal_code') }}">
                                    @error('postal_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="form-group mb-0">
                                <label class="form-label">Order notes</label>
                                <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="2" placeholder="Delivery instructions (optional)">{{ old('notes') }}</textarea>
                                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Payment -->
                    <div class="section-card">
                        <div class="section-title"><i class="fas fa-credit-card"></i> Payment method</div>
                        <div class="section-body">
                            @foreach($paymentMethods as $index => $pm)
                            <div class="custom-control custom-radio payment-option {{ $index === 0 ? 'active-payment' : '' }}" style="border: 2px solid {{ $index === 0 ? 'var(--ch-primary)' : 'var(--ch-border)' }};">
                                <input type="radio" id="pm-{{ $pm->code }}" name="payment_method" value="{{ $pm->code }}" class="custom-control-input" {{ $index === 0 ? 'checked' : '' }}>
                                <label class="custom-control-label d-flex justify-content-between align-items-center" for="pm-{{ $pm->code }}">
                                    <div>
                                        <span class="font-weight-bold d-block">
                                            @if($pm->code === 'cod') Cash on delivery
                                            @elseif($pm->code === 'card') Card (PayHere)
                                            @else Bank transfer
                                            @endif
                                        </span>
                                        <span class="small text-muted">
                                            @if($pm->code === 'cod') Pay when you receive
                                            @elseif($pm->code === 'card') Visa, Mastercard, Amex
                                            @else Direct bank transfer
                                            @endif
                                        </span>
                                    </div>
                                    @if($pm->code === 'cod') <i class="fas fa-money-bill-wave text-success fa-lg"></i>
                                    @elseif($pm->code === 'card') <span><i class="fab fa-cc-visa text-primary fa-lg mr-1"></i><i class="fab fa-cc-mastercard text-danger fa-lg"></i></span>
                                    @else <i class="fas fa-university text-muted fa-lg"></i>
                                    @endif
                                </label>
                            </div>
                            @endforeach

                            @if($hasBank && ($bankConfig['account_number'] ?? '') !== '')
                            <div id="bank-details-box" style="display: none;">
                                <h6 class="font-weight-bold mb-2 small">Bank details</h6>
                                <p class="mb-1 small"><strong>Account:</strong> {{ $bankConfig['account_number'] }} &nbsp;|&nbsp; <strong>Holder:</strong> {{ $bankConfig['holder_name'] }}</p>
                                <p class="mb-2 small"><strong>Bank:</strong> {{ $bankConfig['bank_name'] }}@if(!empty($bankConfig['branch'])) — {{ $bankConfig['branch'] }}@endif</p>
                                @if($bankInstruction)<p class="small text-muted mb-2">{{ $bankInstruction }}</p>@endif
                                <hr class="my-2">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" name="upload_later" id="upload_later" value="1" class="custom-control-input">
                                    <label class="custom-control-label small" for="upload_later">Upload slip later (My Account → Order)</label>
                                </div>
                                <div id="slip-upload-wrap">
                                    <input type="file" name="deposit_slip" class="form-control-file form-control-sm" accept="image/*">
                                    <small class="text-muted">Image, max 5MB</small>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Order summary -->
                <div class="col-lg-5">
                    <div class="order-summary-card">
                        <div class="summary-header"><i class="fas fa-shopping-bag mr-2 text-danger"></i>Your order</div>
                        <div class="order-items-wrap">
                            @foreach($cartItems as $item)
                            <div class="order-item">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" loading="lazy">
                                <div class="item-name">{{ Str::limit($item['name'], 32) }}</div>
                                <span class="badge badge-danger rounded-pill px-2">{{ $item['qty'] }}</span>
                                <div class="item-price">Rs {{ number_format($item['subtotal'], 0) }}</div>
                            </div>
                            @endforeach
                        </div>
                        <div class="order-totals">
                            <div class="row-total"><span class="text-muted">Subtotal</span> <span>Rs {{ number_format($subtotal, 0) }}</span></div>
                            <div class="row-total"><span class="text-muted">Shipping</span> <span id="checkout-shipping">Rs {{ number_format($shipping, 0) }}</span></div>
                            <div class="row-total final"><span>Total</span> <span class="val" id="checkout-total">Rs {{ number_format($total, 0) }}</span></div>
                            <button type="submit" class="btn btn-danger btn-place-order btn-block mt-3">
                                <i class="fas fa-check-circle mr-2"></i>Place order
                            </button>
                            <p class="secure-note mb-0"><i class="fas fa-lock"></i> Secure checkout</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        @php
            $allFreeShipping = collect($cartItems)->every(fn($i) => $i['free_shipping'] ?? false);
            $districtPrices = $districts->pluck('price', 'name')->map(fn($p) => (float)$p)->all();
        @endphp
        <script>
        (function(){
            var districtSelect = document.getElementById('district');
            var districtSearch = document.getElementById('district-search');
            var shippingEl = document.getElementById('checkout-shipping');
            var totalEl = document.getElementById('checkout-total');
            var subtotal = {{ $subtotal }};
            var districtPrices = @json($districtPrices);
            var allFreeShipping = @json($allFreeShipping);
            function formatNum(n){ return n.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 }); }
            function updateShippingTotal(){
                if (!shippingEl || !totalEl) return;
                var district = districtSelect ? districtSelect.value : '';
                var shipCost = allFreeShipping ? 0 : (districtPrices[district] != null ? districtPrices[district] : 0);
                var total = subtotal + shipCost;
                shippingEl.textContent = 'Rs ' + formatNum(shipCost);
                totalEl.textContent = 'Rs ' + formatNum(total);
            }
            if (districtSelect) districtSelect.addEventListener('change', updateShippingTotal);
            if (districtSearch && districtSelect){
                districtSearch.addEventListener('input', function(){
                    var q = this.value.toLowerCase();
                    [].forEach.call(districtSelect.options, function(opt){
                        opt.style.display = (q === '' || opt.text.toLowerCase().indexOf(q) >= 0) ? '' : 'none';
                    });
                });
            }
            document.querySelectorAll('.payment-option').forEach(function(el){
                el.addEventListener('click', function(){ document.querySelectorAll('.payment-option').forEach(function(o){ o.classList.remove('active-payment'); o.style.borderColor = ''; }); this.classList.add('active-payment'); this.style.borderColor = 'var(--ch-primary)'; });
            });
        })();
        </script>
        @if($hasBank)
        <script>
        (function(){
            var form = document.getElementById('checkout-form');
            var bankBox = document.getElementById('bank-details-box');
            var uploadLater = document.getElementById('upload_later');
            var slipWrap = document.getElementById('slip-upload-wrap');
            if (!bankBox) return;
            function updateBankBox(){
                var bankRadio = form.querySelector('input[name="payment_method"][value="bank"]');
                bankBox.style.display = bankRadio && bankRadio.checked ? 'block' : 'none';
            }
            function updateSlip(){
                if (slipWrap) slipWrap.style.display = uploadLater && uploadLater.checked ? 'none' : 'block';
                var slipInput = slipWrap && slipWrap.querySelector('input[name="deposit_slip"]');
                if (slipInput) slipInput.disabled = uploadLater && uploadLater.checked;
            }
            form.querySelectorAll('input[name="payment_method"]').forEach(function(r){ r.addEventListener('change', updateBankBox); });
            if (uploadLater) uploadLater.addEventListener('change', updateSlip);
            updateBankBox(); updateSlip();
        })();
        </script>
        @endif
        @else
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted empty-cart-icon mb-3"></i>
            <h4 class="font-weight-bold text-dark mb-2">Your cart is empty</h4>
            <p class="text-muted mb-4">Add products before checkout.</p>
            <a href="{{ route('shop') }}" class="btn btn-danger rounded-pill px-4 py-2 font-weight-bold">
                <i class="fas fa-shopping-bag mr-2"></i>Continue shopping
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
