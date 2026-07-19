@extends('admin.layouts.app')

@section('title', 'Order ' . $order->order_number)
@section('page-title', 'Order ' . $order->order_number)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Items</h5>
                <span class="badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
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
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3"><h5 class="mb-0">Shipping Address</h5></div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ $order->customer_name }}</strong></p>
                <p class="mb-1">{{ $order->customer_email }}</p>
                <p class="mb-1">{{ $order->customer_phone }}</p>
                <p class="mb-0">{{ $order->shipping_address }}<br>
                    @if($order->district){{ $order->district }}@endif
                    @if($order->city){{ $order->city }}@endif
                    @if($order->postal_code) {{ $order->postal_code }}@endif
                </p>
                @if($order->notes)
                    <hr><p class="mb-0 text-muted"><strong>Notes:</strong> {{ $order->notes }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3"><h5 class="mb-0">Summary</h5></div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2"><span>Subtotal</span> Rs {{ number_format($order->subtotal, 0) }}</div>
                <div class="d-flex justify-content-between mb-2"><span>Shipping</span> Rs {{ number_format($order->shipping_cost, 0) }}</div>
                <hr>
                <div class="d-flex justify-content-between font-weight-bold"><span>Total</span> Rs {{ number_format($order->total, 0) }}</div>
            </div>
        </div>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3"><h5 class="mb-0">Payment</h5></div>
            <div class="card-body">
                @php
                    $payStatus = $order->payment_status ?? 'pending';
                    $payBadge = $payStatus === 'paid' ? 'success' : ($payStatus === 'failed' ? 'danger' : 'secondary');
                    $methodLabel = $order->payment_method === 'card' ? 'Card (PayHere)' : (($order->payment_method === 'bank' ? 'Bank Transfer' : 'Cash on Delivery'));
                @endphp
                <p class="mb-2"><strong>Status:</strong> <span class="badge badge-{{ $payBadge }}">{{ ucfirst($payStatus) }}</span></p>
                <p class="mb-3"><strong>Method:</strong> {{ $methodLabel }}</p>
                @if($order->payment_method === 'bank' && $order->deposit_slip_path)
                    <div class="mb-3">
                        <strong>Deposit slip</strong>
                        <div class="mt-1">
                            <a href="{{ asset('storage/' . $order->deposit_slip_path) }}" target="_blank" class="d-inline-block">
                                <img src="{{ asset('storage/' . $order->deposit_slip_path) }}" alt="Slip" class="img-thumbnail" style="max-height: 120px;">
                            </a>
                        </div>
                        @if($order->deposit_slip_approved_at)
                            <small class="text-muted">Approved {{ $order->deposit_slip_approved_at->diffForHumans() }}</small>
                        @endif
                    </div>
                @endif
                @if(($order->payment_method === 'card' || $order->payment_method === 'bank') && ($payStatus === 'pending' || $payStatus === 'failed'))
                    <form action="{{ route('admin.orders.markPaid', $order) }}" method="POST" class="mb-0" onsubmit="return confirm('Mark this order payment as paid?');">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success">{{ $order->payment_method === 'bank' ? 'Approve payment' : 'Mark as paid' }}</button>
                    </form>
                @endif
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3"><h5 class="mb-0">Update Status</h5></div>
            <div class="card-body">
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <select name="status" class="form-control">
                            @foreach(\App\Models\Order::statuses() as $key => $label)
                                <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
<a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">← Back to Orders</a>
@endsection
