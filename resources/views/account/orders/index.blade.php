@extends('layouts.app')

@section('content')
<div class="shop-header bg-danger text-white py-4 mb-4">
    <div class="container-fluid px-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="font-weight-bold mb-1"><i class="fas fa-receipt mr-2"></i>My Orders and Payment History</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('account.dashboard') }}" class="text-white-50">My Account</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Orders</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-5">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($orders->isEmpty())
                <div class="p-5 text-center text-muted">
                    <i class="fas fa-box-open fa-4x mb-3 opacity-50"></i>
                    <p class="mb-0">You have not placed any orders yet.</p>
                    <a href="{{ route('shop') }}" class="btn btn-danger mt-3">Start Shopping</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Subtotal</th>
                                <th>Shipping</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td class="font-weight-bold">{{ $order->order_number }}</td>
                                    <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                    <td>{{ $order->items->sum('quantity') }} item(s)</td>
                                    <td>Rs {{ number_format($order->subtotal, 0) }}</td>
                                    <td>Rs {{ number_format($order->shipping_cost, 0) }}</td>
                                    <td class="font-weight-bold">Rs {{ number_format($order->total, 0) }}</td>
                                    <td><span class="badge badge-light text-capitalize">{{ $order->payment_method ?? 'cod' }}</span></td>
                                    <td><span class="badge badge-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'secondary' : 'warning') }}">{{ ucfirst($order->status) }}</span></td>
                                    <td><a href="{{ route('account.orders.show', $order) }}" class="btn btn-sm btn-outline-danger">View</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3 border-top">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
    <p class="mt-3 mb-0">
        <a href="{{ route('account.dashboard') }}" class="text-danger"><i class="fas fa-arrow-left mr-1"></i> Back to Dashboard</a>
    </p>
</div>
@endsection
