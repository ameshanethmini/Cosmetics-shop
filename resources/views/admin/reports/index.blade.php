@extends('admin.layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')
<div class="row mb-4">
    <div class="col-md-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Revenue Today</div>
                <div class="h4 mb-0 font-weight-bold text-success">Rs {{ number_format($revenueToday, 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Revenue (Week)</div>
                <div class="h4 mb-0 font-weight-bold text-success">Rs {{ number_format($revenueWeek, 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Revenue (Month)</div>
                <div class="h4 mb-0 font-weight-bold text-success">Rs {{ number_format($revenueMonth, 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Revenue</div>
                <div class="h4 mb-0 font-weight-bold text-primary">Rs {{ number_format($revenueAll, 0) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Orders Today</div>
                <div class="h4 mb-0 font-weight-bold">{{ $ordersToday }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Orders (Week)</div>
                <div class="h4 mb-0 font-weight-bold">{{ $ordersWeek }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Orders (Month)</div>
                <div class="h4 mb-0 font-weight-bold">{{ $ordersMonth }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Orders</div>
                <div class="h4 mb-0 font-weight-bold">{{ $ordersAll }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3"><h5 class="mb-0 font-weight-bold">Orders by Status</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Status</th><th class="text-right">Count</th></tr></thead>
                    <tbody>
                        @foreach(\App\Models\Order::statuses() as $key => $label)
                        <tr>
                            <td><span class="badge status-{{ $key }}">{{ $label }}</span></td>
                            <td class="text-right font-weight-bold">{{ $ordersByStatus[$key] ?? 0 }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3"><h5 class="mb-0 font-weight-bold">Top Selling Products</h5></div>
            <div class="card-body p-0">
                @if($topProducts->isEmpty())
                    <p class="text-muted p-4 mb-0">No sales data yet.</p>
                @else
                    <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Product</th><th class="text-right">Qty Sold</th><th class="text-right">Revenue</th></tr></thead>
                        <tbody>
                            @foreach($topProducts as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td class="text-right">{{ $item->total_qty }}</td>
                                <td class="text-right">Rs {{ number_format($item->total_sales, 0) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
