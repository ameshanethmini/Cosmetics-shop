<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;

class ReportsController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $startOfWeek = now()->startOfWeek()->toDateString();
        $startOfMonth = now()->startOfMonth()->toDateString();

        $revenueToday = Order::whereIn('status', [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_DELIVERED])
            ->whereDate('created_at', $today)->sum('total');
        $revenueWeek = Order::whereIn('status', [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_DELIVERED])
            ->where('created_at', '>=', $startOfWeek)->sum('total');
        $revenueMonth = Order::whereIn('status', [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_DELIVERED])
            ->where('created_at', '>=', $startOfMonth)->sum('total');
        $revenueAll = Order::whereIn('status', [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_DELIVERED])->sum('total');

        $ordersToday = Order::whereDate('created_at', $today)->count();
        $ordersWeek = Order::where('created_at', '>=', $startOfWeek)->count();
        $ordersMonth = Order::where('created_at', '>=', $startOfMonth)->count();
        $ordersAll = Order::count();

        $ordersByStatus = Order::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $topProducts = OrderItem::select('product_name', 'product_slug')
            ->selectRaw('SUM(quantity) as total_qty, SUM(total) as total_sales')
            ->groupBy('product_name', 'product_slug')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        return view('admin.reports.index', compact(
            'revenueToday', 'revenueWeek', 'revenueMonth', 'revenueAll',
            'ordersToday', 'ordersWeek', 'ordersMonth', 'ordersAll',
            'ordersByStatus', 'topProducts'
        ));
    }
}
