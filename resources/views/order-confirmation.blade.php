@extends('layouts.app')

@section('content')
<div class="shop-header bg-danger text-white py-4 mb-4">
    <div class="container-fluid px-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="font-weight-bold mb-1"><i class="fas fa-check-circle mr-2"></i>Order Confirmed</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Order Confirmation</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-5 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('info'))
                <div class="alert alert-info">{{ session('info') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5 text-center">
                    <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-check fa-3x"></i>
                    </div>
                    <h4 class="font-weight-bold text-dark mb-2">Thank you for your order!</h4>
                    <p class="text-muted mb-4">Order number: <strong class="text-danger">{{ $order->order_number }}</strong></p>
                    <p class="text-muted small mb-0">We have received your order and will process it shortly.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 font-weight-bold"><i class="fas fa-receipt text-danger mr-2"></i>Order Summary</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Price</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-right">Rs {{ number_format($item->price, 0) }}</td>
                                    <td class="text-right">Rs {{ number_format($item->total, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="p-3 border-top">
                        <div class="d-flex justify-content-between mb-2"><span>Subtotal</span> Rs {{ number_format($order->subtotal, 0) }}</div>
                        <div class="d-flex justify-content-between mb-2"><span>Shipping</span> Rs {{ number_format($order->shipping_cost, 0) }}</div>
                        <hr>
                        <div class="d-flex justify-content-between font-weight-bold"><span>Total</span> Rs {{ number_format($order->total, 0) }}</div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <p class="mb-1"><strong>Payment method:</strong> <span class="text-capitalize">{{ $order->payment_method === 'card' ? 'Card (PayHere)' : ($order->payment_method === 'bank' ? 'Bank Transfer' : ($order->payment_method ?? 'Cash on Delivery')) }}</span></p>
                            <p class="mb-0"><strong>Payment status:</strong> <span class="badge badge-{{ $order->payment_status === 'paid' ? 'success' : 'secondary' }}">{{ ucfirst($order->payment_status ?? 'pending') }}</span></p>
                            @if($order->payment_method === 'bank' && $order->payment_status !== 'paid')
                                <p class="mt-2 mb-0 small text-muted">Upload your deposit slip from <strong>My Account → Orders → this order</strong>.</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Delivery to:</strong></p>
                            <p class="mb-0 text-muted">{{ $order->customer_name }}, {{ $order->shipping_address }}@if($order->district), {{ $order->district }}@endif @if($order->city), {{ $order->city }}@endif</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($order->payment_method === 'bank' && $bankConfig && ($bankConfig['account_number'] ?? '') !== '')
            <div class="card border-0 shadow-sm mb-4 border-danger">
                <div class="card-header bg-light py-3">
                    <h5 class="mb-0 font-weight-bold"><i class="fas fa-university text-danger mr-2"></i>Bank Transfer – Pay LKR {{ number_format($order->total, 0) }}</h5>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-2">Transfer the order total to the account below, then upload your deposit slip from <strong>My Account → Orders → this order</strong>.</p>
                    <table class="table table-sm table-bordered mb-3">
                        <tbody>
                            <tr><th class="bg-light" style="width: 140px;">Account number</th><td>{{ $bankConfig['account_number'] }}</td></tr>
                            <tr><th class="bg-light">Account holder</th><td>{{ $bankConfig['holder_name'] }}</td></tr>
                            <tr><th class="bg-light">Bank</th><td>{{ $bankConfig['bank_name'] }}@if(!empty($bankConfig['branch'])) – {{ $bankConfig['branch'] }}@endif</td></tr>
                        </tbody>
                    </table>
                    @if($bankInstruction)
                    <div class="rounded p-3 bg-light small">
                        <strong>Instructions:</strong><br>{{ $bankInstruction }}
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <div class="text-center">
                <a href="{{ route('shop') }}" class="btn btn-danger rounded-pill px-5 font-weight-bold">
                    <i class="fas fa-shopping-bag mr-2"></i>Continue Shopping
                </a>
                @if(auth()->check())
                    <a href="{{ route('account.orders.show', $order) }}" class="btn btn-outline-danger rounded-pill px-4 ml-2">View Order</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
