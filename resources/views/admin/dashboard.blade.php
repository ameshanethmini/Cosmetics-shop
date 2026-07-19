@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
@if(isset($stats['low_stock']) && $stats['low_stock'] > 0)
    <div class="alert alert-warning mb-3">
        <i class="fas fa-exclamation-triangle mr-2"></i><strong>Low stock:</strong> {{ $stats['low_stock'] }} product(s) have stock &le; 5. <a href="{{ route('admin.products.index') }}">Manage products</a>
    </div>
@endif
<div class="row mb-4">
    <div class="col-md-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-light p-3 mr-3"><i class="fas fa-box text-primary fa-lg"></i></div>
                    <div>
                        <div class="text-muted small">Products</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $stats['products'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-light p-3 mr-3"><i class="fas fa-shopping-cart text-primary fa-lg"></i></div>
                    <div>
                        <div class="text-muted small">Orders Today</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $stats['orders_today'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-light p-3 mr-3"><i class="fas fa-clock text-warning fa-lg"></i></div>
                    <div>
                        <div class="text-muted small">Pending Orders</div>
                        <div class="h4 mb-0 font-weight-bold">{{ $stats['orders_pending'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-light p-3 mr-3"><i class="fas fa-rupee-sign text-success fa-lg"></i></div>
                    <div>
                        <div class="text-muted small">Revenue (Month)</div>
                        <div class="h4 mb-0 font-weight-bold">Rs {{ number_format($stats['revenue_month'], 0) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(isset($lowStockProducts) && $lowStockProducts->isNotEmpty())
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold"><i class="fas fa-box-open text-warning mr-2"></i>Low Stock Products</h5>
        <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Stock</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowStockProducts as $p)
                    <tr>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->sku ?? '-' }}</td>
                        <td><span class="badge badge-warning">{{ $p->stock ?? 0 }}</span></td>
                        <td><a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="mb-0 font-weight-bold">Recent Orders</h5>
    </div>
    <div class="card-body p-0">
        @if($recentOrders->isEmpty())
            <p class="text-muted p-4 mb-0">No orders yet.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td><strong>{{ $order->order_number }}</strong></td>
                                <td>{{ $order->customer_name }}</td>
                                <td>Rs {{ number_format($order->total, 0) }}</td>
                                <td><span class="badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
