<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentSetting;

class OrderConfirmationController extends Controller
{
    public function show(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->with('items')->first();

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        $bankConfig = null;
        $bankInstruction = '';
        if ($order->payment_method === 'bank') {
            $bankConfig = PaymentSetting::getBankConfig();
            $locale = app()->getLocale();
            $bankInstruction = $locale === 'si' ? ($bankConfig['instructions_si'] ?: $bankConfig['instructions_en'])
                : ($locale === 'ta' ? ($bankConfig['instructions_ta'] ?: $bankConfig['instructions_en'])
                : ($bankConfig['instructions_en'] ?? ''));
        }

        return view('order-confirmation', compact('order', 'bankConfig', 'bankInstruction'));
    }
}
