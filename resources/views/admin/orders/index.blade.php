@extends('admin.layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <form method="GET" class="form-inline flex-wrap">
            <input type="text" name="search" class="form-control form-control-sm mr-2 mb-2" placeholder="Order #, customer..." value="{{ request('search') }}">
            <select name="status" class="form-control form-control-sm mr-2 mb-2">
                <option value="">All statuses</option>
                @foreach(\App\Models\Order::statuses() as $key => $label)
                    <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary mb-2">Filter</button>
        </form>
    </div>
    <div class="card-body p-0">
        @if($orders->isEmpty())
            <p class="text-muted p-4 mb-0">No orders found.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            @php
                                $payStatus = $order->payment_status ?? 'pending';
                                $payBadge = $payStatus === 'paid' ? 'success' : ($payStatus === 'failed' ? 'danger' : 'secondary');
                                $methodLabel = $order->payment_method === 'card' ? 'Card (PayHere)' : (($order->payment_method === 'bank' ? 'Bank Transfer' : 'Cash on Delivery'));
                            @endphp
                            <tr>
                                <td><strong>{{ $order->order_number }}</strong></td>
                                <td>{{ $order->customer_name }}<br><small class="text-muted">{{ $order->customer_email }}</small></td>
                                <td>Rs {{ number_format($order->total, 0) }}</td>
                                <td><span class="badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                                <td>
                                    <span class="badge badge-{{ $payBadge }}">{{ ucfirst($payStatus) }}</span>
                                    <br><small class="text-muted">{{ $methodLabel }}</small>
                                </td>
                                <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">View</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    @if($orders->hasPages())
        <div class="card-footer bg-white border-0">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
