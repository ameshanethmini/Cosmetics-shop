@extends('layouts.app')

@section('content')
<div class="shop-header bg-danger text-white py-4 mb-4">
    <div class="container-fluid px-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="font-weight-bold mb-1"><i class="fas fa-user-circle mr-2"></i>My Account</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Dashboard</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-5">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <div class="rounded-circle bg-danger text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-shopping-bag fa-2x"></i>
                    </div>
                    <h4 class="font-weight-bold mb-1">{{ $totalOrders }}</h4>
                    <p class="text-muted mb-0 small">Total Orders</p>
                    <a href="{{ route('account.orders.index') }}" class="btn btn-outline-danger btn-sm mt-3">View All</a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-rupee-sign fa-2x"></i>
                    </div>
                    <h4 class="font-weight-bold mb-1">Rs {{ number_format($totalSpent, 0) }}</h4>
                    <p class="text-muted mb-0 small">Total Spent</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4">
                    <p class="mb-2"><strong>{{ auth()->user()->name }}</strong></p>
                    <p class="text-muted small mb-0">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-receipt text-danger mr-2"></i>Recent Orders</h5>
            <a href="{{ route('account.orders.index') }}" class="btn btn-sm btn-outline-danger">View All Orders</a>
        </div>
        <div class="card-body p-0">
            @if($orders->isEmpty())
                <div class="p-4 text-center text-muted">
                    <i class="fas fa-box-open fa-3x mb-3 opacity-50"></i>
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
                                <th>Total</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td class="font-weight-bold">{{ $order->order_number }}</td>
                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                    <td>{{ $order->items->sum('quantity') }} item(s)</td>
                                    <td>Rs {{ number_format($order->total, 0) }}</td>
                                    <td><span class="badge badge-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'secondary' : 'warning') }}">{{ ucfirst($order->status) }}</span></td>
                                    <td><a href="{{ route('account.orders.show', $order) }}" class="btn btn-sm btn-outline-danger">View</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
