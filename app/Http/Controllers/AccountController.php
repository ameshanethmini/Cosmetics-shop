<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $orders = $user->orders()->with('items')->latest()->take(5)->get();
        $totalOrders = $user->orders()->count();
        $totalSpent = (float) $user->orders()->sum('total');
        return view('account.dashboard', compact('orders', 'totalOrders', 'totalSpent'));
    }

    public function orders()
    {
        $orders = auth()->user()->orders()->with('items')->latest()->paginate(10);
        return view('account.orders.index', compact('orders'));
    }

    public function showOrder(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(404);
        }
        $order->load('items');
        $bankConfig = $order->payment_method === 'bank' ? PaymentSetting::getBankConfig() : null;
        return view('account.orders.show', compact('order', 'bankConfig'));
    }

    public function uploadSlip(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(404);
        }
        if ($order->payment_method !== 'bank') {
            return back()->with('error', 'This order is not a bank transfer order.');
        }
        if ($order->payment_status === 'paid') {
            return back()->with('info', 'This order is already paid.');
        }
        if ($order->deposit_slip_path) {
            return back()->with('info', 'A deposit slip has already been uploaded.');
        }
        $request->validate(['deposit_slip' => 'required|file|image|max:5120']);
        $path = $request->file('deposit_slip')->store('deposit-slips', 'public');
        $order->update(['deposit_slip_path' => $path]);
        return back()->with('success', 'Deposit slip uploaded. We will confirm payment after verification.');
    }
}
