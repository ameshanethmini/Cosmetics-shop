@extends('layouts.app')

@section('content')
<!-- Cart Header -->
<div class="shop-header bg-danger text-white py-4 mb-4">
    <div class="container-fluid px-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="font-weight-bold mb-1"><i class="fas fa-shopping-cart mr-2"></i>Shopping Cart</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Cart</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-5">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
    @endif

    @if(count($cartItems) > 0)
    <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="font-weight-bold mb-0">Cart Items ({{ count($cartItems) }})</h6>
                    <a href="{{ route('shop') }}" class="text-danger small"><i class="fas fa-arrow-left mr-1"></i>Continue Shopping</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0 cart-table">
                            <thead class="bg-light">
                                <tr>
                                    <th class="pl-4" style="width: 45%;">Product</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">Subtotal</th>
                                    <th class="text-center" style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                <tr class="cart-item-row">
                                    <td class="pl-4">
                                        <div class="d-flex align-items-center">
                                            <div class="cart-item-img mr-3">
                                                <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="rounded" width="80" height="80" loading="lazy" decoding="async">
                                            </div>
                                            <div>
                                                <h6 class="mb-1 font-weight-bold" style="font-size: 0.9rem;">{{ $item['name'] }}</h6>
                                                <span class="badge badge-light text-muted small">In Stock</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="font-weight-bold">LKR {{ number_format($item['price'], 2) }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <form action="{{ route('cart.update') }}" method="POST" class="d-inline-flex align-items-center">
                                            @csrf
                                            <input type="hidden" name="cart_key" value="{{ $item['cart_key'] ?? $item['slug'] }}">
                                            <div class="input-group input-group-sm" style="width: 110px;">
                                                <div class="input-group-prepend">
                                                    <button type="submit" name="qty" value="{{ $item['qty'] - 1 }}" class="btn btn-outline-danger btn-qty">
                                                        <i class="fas fa-minus" style="font-size: 0.6rem;"></i>
                                                    </button>
                                                </div>
                                                <input type="text" class="form-control text-center border-danger" value="{{ $item['qty'] }}" readonly>
                                                <div class="input-group-append">
                                                    <button type="submit" name="qty" value="{{ $item['qty'] + 1 }}" class="btn btn-outline-danger btn-qty">
                                                        <i class="fas fa-plus" style="font-size: 0.6rem;"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="font-weight-bold text-danger">LKR {{ number_format($item['subtotal'], 2) }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="cart_key" value="{{ $item['cart_key'] ?? $item['slug'] }}">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" style="width: 32px; height: 32px; padding: 0;">
                                                <i class="fas fa-trash-alt" style="font-size: 0.7rem;"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm order-summary-card">
                <div class="card-header bg-white py-3">
                    <h6 class="font-weight-bold mb-0">Order Summary</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="font-weight-bold">LKR {{ number_format($total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success font-weight-bold">LKR 350.00</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="font-weight-bold" style="font-size: 1.1rem;">Total</span>
                        <span class="font-weight-bold text-danger" style="font-size: 1.2rem;">LKR {{ number_format($total + 350, 2) }}</span>
                    </div>

                    <!-- Promo Code -->
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="Promo code">
                        <div class="input-group-append">
                            <button class="btn btn-outline-danger" type="button">Apply</button>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" class="btn btn-danger btn-block btn-lg rounded-pill font-weight-bold py-3">
                        <i class="fas fa-lock mr-2"></i>Proceed to Checkout
                    </a>

                    <!-- Trust Badges -->
                    <div class="text-center mt-3">
                        <div class="d-flex justify-content-center align-items-center">
                            <i class="fas fa-shield-alt text-success mr-1"></i>
                            <span class="small text-muted">Secure Checkout</span>
                            <span class="mx-2 text-muted">|</span>
                            <i class="fas fa-truck text-primary mr-1"></i>
                            <span class="small text-muted">Free Delivery</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Empty Cart -->
    <div class="text-center py-5">
        <div class="mb-4">
            <i class="fas fa-shopping-cart fa-4x text-muted" style="opacity: 0.3;"></i>
        </div>
        <h4 class="font-weight-bold text-muted mb-2">Your Cart is Empty</h4>
        <p class="text-muted mb-4">Looks like you haven't added any products yet.</p>
        <a href="{{ route('shop') }}" class="btn btn-danger rounded-pill px-5 py-2 font-weight-bold">
            <i class="fas fa-shopping-bag mr-2"></i>Start Shopping
        </a>
    </div>
    @endif
</div>
@endsection
