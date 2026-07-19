@extends('layouts.app')

@section('content')
<div class="shop-header bg-danger text-white py-4 mb-4">
    <div class="container-fluid px-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="font-weight-bold mb-1"><i class="fas fa-receipt mr-2"></i>Order {{ $order->order_number }}</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('account.dashboard') }}" class="text-white-50">My Account</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('account.orders.index') }}" class="text-white-50">Orders</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">{{ $order->order_number }}</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 text-md-right mt-2 mt-md-0">
                <span class="badge badge-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'secondary' : 'warning') }} px-3 py-2">{{ ucfirst($order->status) }}</span>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-5">
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-shopping-bag text-danger mr-2"></i>Order Items</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>Rs {{ number_format($item->price, 0) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rs {{ number_format($item->total, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3"><h5 class="mb-0"><i class="fas fa-map-marker-alt text-danger mr-2"></i>Shipping Address</h5></div>
                <div class="card-body">
                    <p class="mb-1"><strong>{{ $order->customer_name }}</strong></p>
                    <p class="mb-1">{{ $order->customer_email }}</p>
                    <p class="mb-1">{{ $order->customer_phone }}</p>
                    <p class="mb-0">{{ $order->shipping_address }}@if($order->district), {{ $order->district }}@endif @if($order->city), {{ $order->city }}@endif @if($order->postal_code) {{ $order->postal_code }}@endif</p>
                    @if($order->notes)
                        <hr><p class="mb-0 text-muted"><strong>Notes:</strong> {{ $order->notes }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3"><h5 class="mb-0">Order Summary</h5></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2"><span>Subtotal</span> Rs {{ number_format($order->subtotal, 0) }}</div>
                    <div class="d-flex justify-content-between mb-2"><span>Shipping</span> Rs {{ number_format($order->shipping_cost, 0) }}</div>
                    <hr>
                    <div class="d-flex justify-content-between font-weight-bold"><span>Total</span> Rs {{ number_format($order->total, 0) }}</div>
                </div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3"><h5 class="mb-0">Payment</h5></div>
                <div class="card-body">
                    <p class="mb-1"><strong>Method:</strong> <span class="text-capitalize">{{ $order->payment_method === 'card' ? 'Card (PayHere)' : ($order->payment_method === 'bank' ? 'Bank Transfer' : ($order->payment_method ?? 'Cash on Delivery')) }}</span></p>
                    <p class="mb-2"><strong>Status:</strong> <span class="badge badge-{{ $order->payment_status === 'paid' ? 'success' : 'secondary' }}">{{ ucfirst($order->payment_status ?? 'pending') }}</span></p>
                    @if($order->payment_method === 'bank' && $order->payment_status !== 'paid')
                        @if($order->deposit_slip_path)
                            <p class="mb-1 small text-success"><i class="fas fa-check-circle mr-1"></i> Deposit slip uploaded. We will confirm payment after verification.</p>
                            <p class="mb-0"><a href="{{ asset('storage/' . $order->deposit_slip_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">View slip</a></p>
                        @else
                            <hr class="my-2">
                            <p class="small font-weight-bold mb-2">Upload deposit slip</p>
                            @if($bankConfig)
                            <p class="small text-muted mb-2">Account: {{ $bankConfig['account_number'] }} | {{ $bankConfig['holder_name'] }} | {{ $bankConfig['bank_name'] }} @if(!empty($bankConfig['branch'])) – {{ $bankConfig['branch'] }} @endif</p>
                            @endif
                            <form action="{{ route('account.orders.uploadSlip', $order) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="file" name="deposit_slip" class="form-control-file mb-2" accept="image/*" required>
                                <button type="submit" class="btn btn-sm btn-primary">Upload slip</button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
    <p class="mb-4">
        <a href="{{ route('account.orders.index') }}" class="text-danger"><i class="fas fa-arrow-left mr-1"></i> Back to Orders</a>
        &nbsp;|&nbsp;
        <a href="{{ route('account.dashboard') }}" class="text-danger">Dashboard</a>
    </p>
</div>
@endsection
