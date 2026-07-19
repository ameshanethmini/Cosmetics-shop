<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\TextLkSmsService;
use Illuminate\Http\Request;

class SmsCampaignController extends Controller
{
    public function index(Request $request)
    {
        $customers = collect();
        if ($request->filled('search')) {
            $q = $request->search;
            $orders = Order::query()
                ->where(function ($query) use ($q) {
                    $query->where('customer_name', 'like', "%{$q}%")
                        ->orWhere('customer_email', 'like', "%{$q}%")
                        ->orWhere('customer_phone', 'like', "%{$q}%");
                })
                ->orderByDesc('created_at')
                ->get();
            $seen = [];
            foreach ($orders as $order) {
                $phone = preg_replace('/[^0-9]/', '', $order->customer_phone);
                if ($phone === '') continue;
                if (isset($seen[$phone])) continue;
                $seen[$phone] = true;
                $customers->push((object) [
                    'phone' => $order->customer_phone,
                    'name' => $order->customer_name,
                    'email' => $order->customer_email,
                ]);
            }
        }
        $smsEnabled = app(TextLkSmsService::class)->isEnabled();
        return view('admin.sms-campaign.index', compact('customers', 'smsEnabled'));
    }

    public function sendToOne(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
        ]);
        $service = app(TextLkSmsService::class);
        if (!$service->isEnabled()) {
            return back()->with('error', 'SMS is not configured.');
        }
        $ok = $service->send($request->phone, $request->message);
        return back()->with($ok ? 'success' : 'error', $ok ? 'SMS sent.' : 'SMS failed. Check logs.');
    }

    public function sendToCustomer(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
        ]);
        $service = app(TextLkSmsService::class);
        if (!$service->isEnabled()) {
            return back()->with('error', 'SMS is not configured.');
        }
        $ok = $service->send($request->phone, $request->message);
        return back()->with($ok ? 'success' : 'error', $ok ? 'SMS sent to customer.' : 'SMS failed. Check logs.');
    }

    public function sendToAll(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);
        $service = app(TextLkSmsService::class);
        if (!$service->isEnabled()) {
            return back()->with('error', 'SMS is not configured.');
        }
        $phones = Order::query()
            ->whereNotNull('customer_phone')
            ->where('customer_phone', '!=', '')
            ->distinct()
            ->pluck('customer_phone')
            ->filter()
            ->values();
        $total = $phones->count();
        $sent = 0;
        foreach ($phones as $phone) {
            if ($service->send($phone, $request->message)) {
                $sent++;
            }
        }
        return back()->with('success', "SMS sent to {$sent} of {$total} customers.");
    }
}
