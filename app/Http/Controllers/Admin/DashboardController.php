<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $lowStockThreshold = 5;
        $stats = [
            'products' => Product::count(),
            'orders_today' => Order::whereDate('created_at', today())->count(),
            'orders_pending' => Order::where('status', Order::STATUS_PENDING)->count(),
            'revenue_month' => Order::whereIn('status', [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_DELIVERED])
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total'),
            'low_stock' => Product::where('is_active', true)->whereRaw('COALESCE(stock, 0) <= ?', [$lowStockThreshold])->count(),
        ];

        $recentOrders = Order::with('items')->latest()->take(8)->get();
        $lowStockProducts = Product::where('is_active', true)->whereRaw('COALESCE(stock, 0) <= ?', [$lowStockThreshold])->orderBy('stock')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockProducts'));
    }
}
