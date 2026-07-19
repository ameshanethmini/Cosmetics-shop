<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\PaymentSetting;
use App\Services\TextLkSmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PayHereController extends Controller
{
    public function redirectToPayHere(Order $order)
    {
        $payhere = PaymentSetting::getPayHereConfig();
        if (empty($payhere['merchant_id']) || empty($payhere['merchant_secret'])) {
            return redirect()->route('checkout')->with('error', 'Card payment is not configured. Please use another method.');
        }

        if ($order->payment_method !== 'card') {
            return redirect()->route('home')->with('error', 'Invalid payment flow.');
        }

        $merchantId = $payhere['merchant_id'];
        $merchantSecret = $payhere['merchant_secret'];
        $orderId = $order->order_number;
        $amount = number_format((float) $order->total, 2, '.', '');
        $currency = 'LKR';

        $hashedSecret = strtoupper(md5($merchantSecret));
        $hash = strtoupper(md5($merchantId . $orderId . $amount . $currency . $hashedSecret));

        $nameParts = preg_split('/\s+/', trim($order->customer_name), 2);
        $firstName = $nameParts[0] ?? $order->customer_name;
        $lastName = $nameParts[1] ?? '';

        $baseUrl = !empty($payhere['return_url']) ? rtrim($payhere['return_url'], '/') : config('app.url');
        $returnUrl = $baseUrl . '/checkout/payhere/return?order_id=' . urlencode($order->order_number);
        $cancelUrl = $baseUrl . '/checkout/payhere/cancel?order_id=' . urlencode($order->order_number);
        $notifyUrl = url('/checkout/payhere/notify');

        $items = $order->items->pluck('product_name')->take(5)->implode(', ');
        if (strlen($items) > 100) {
            $items = 'Order ' . $order->order_number;
        }
        if (empty($items)) {
            $items = 'Order ' . $order->order_number;
        }

        $params = [
            'merchant_id' => $merchantId,
            'return_url' => $returnUrl,
            'cancel_url' => $cancelUrl,
            'notify_url' => $notifyUrl,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $order->customer_email,
            'phone' => preg_replace('/[^0-9]/', '', $order->customer_phone),
            'address' => $order->shipping_address,
            'city' => $order->city ?? 'Colombo',
            'country' => 'Sri Lanka',
            'order_id' => $orderId,
            'items' => $items,
            'currency' => $currency,
            'amount' => $amount,
            'hash' => $hash,
        ];

        $checkoutUrl = $payhere['checkout_url'];

        return view('payhere.redirect', compact('params', 'checkoutUrl'));
    }

    public function notify(Request $request)
    {
        $merchantId = $request->input('merchant_id');
        $orderId = $request->input('order_id');
        $payhereAmount = $request->input('payhere_amount');
        $payhereCurrency = $request->input('payhere_currency');
        $statusCode = (int) $request->input('status_code');
        $md5sig = $request->input('md5sig');

        $payhere = PaymentSetting::getPayHereConfig();
        if (empty($payhere['merchant_secret'])) {
            Log::warning('PayHere notify: merchant_secret not set');
            return response('', 400);
        }

        $merchantSecret = $payhere['merchant_secret'];
        $localMd5sig = strtoupper(md5(
            (string) $merchantId .
            (string) $orderId .
            (string) $payhereAmount .
            (string) $payhereCurrency .
            (string) $statusCode .
            strtoupper(md5($merchantSecret))
        ));

        if (strtoupper((string) $md5sig) !== $localMd5sig) {
            Log::warning('PayHere notify: invalid md5sig', ['order_id' => $orderId]);
            return response('', 400);
        }

        $order = Order::where('order_number', $orderId)->first();
        if (!$order) {
            Log::warning('PayHere notify: order not found', ['order_id' => $orderId]);
            return response('', 200);
        }

        if ($statusCode === 2) {
            $order->update(['payment_status' => 'paid']);
            Log::info('PayHere payment success', ['order_id' => $orderId]);

            try {
                Mail::to($order->customer_email)->send(new OrderConfirmationMail($order));
            } catch (\Throwable $e) {
                Log::error('Order confirmation email failed: ' . $e->getMessage());
            }

            $smsService = app(TextLkSmsService::class);
            if ($smsService->isEnabled() && !empty($order->customer_phone)) {
                $msg = "Your order #{$order->order_number} has been confirmed. Total: Rs " . number_format($order->total, 0) . ". Thank you - CosmeticShop.lk";
                $smsService->send($order->customer_phone, $msg);
            }
        } elseif (in_array($statusCode, [-1, -2, -3], true)) {
            $order->update(['payment_status' => 'failed']);
        }

        return response('', 200);
    }

    public function return(Request $request)
    {
        $orderId = $request->query('order_id');
        $order = Order::where('order_number', $orderId)->first();

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('order.confirmation', $order->order_number)->with('success', 'Payment successful! Your order has been confirmed.');
        }

        return redirect()->route('order.confirmation', $order->order_number)->with('info', 'Your payment is being processed. We will update you once it is confirmed.');
    }

    public function cancel(Request $request)
    {
        $orderId = $request->query('order_id');
        $order = Order::where('order_number', $orderId)->first();

        if ($order) {
            return redirect()->route('order.confirmation', $order->order_number)->with('info', 'Payment was cancelled. Order #' . $order->order_number . ' is still pending. You can contact us to complete payment.');
        }

        return redirect()->route('home')->with('info', 'Payment was cancelled.');
    }
}
