<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;

class PaymentMethodsController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::orderBy('sort_order')->get();
        return view('admin.payment-methods.index', compact('methods'));
    }

    public function configureCard()
    {
        $payhere = PaymentSetting::getPayHereConfig();
        $merchantId = $payhere['merchant_id'] ?? '';
        $merchantSecret = $payhere['merchant_secret'] ?? '';
        $sandbox = ($payhere['sandbox'] ?? true) ? '1' : '0';
        $returnUrl = $payhere['return_url'] ?? '';
        if ($returnUrl === '' && $merchantId === '') {
            $returnUrl = url('/'); // default
        }
        return view('admin.payment-methods.configure-card', compact('merchantId', 'merchantSecret', 'sandbox', 'returnUrl'));
    }

    public function configureBank()
    {
        $bank = PaymentSetting::getBankConfig();
        return view('admin.payment-methods.configure-bank', compact('bank'));
    }

    public function updateMethod(Request $request)
    {
        $request->validate(['code' => 'required|in:cod,card,bank', 'is_active' => 'required|boolean']);
        PaymentMethod::where('code', $request->code)->update(['is_active' => (bool) $request->is_active]);
        return back()->with('success', 'Payment method updated.');
    }

    public function updateCard(Request $request)
    {
        $request->validate([
            'payhere_merchant_id' => 'nullable|string|max:255',
            'payhere_merchant_secret' => 'nullable|string|max:255',
            'payhere_sandbox' => 'nullable|in:0,1',
            'payhere_return_url' => 'nullable|string|max:500',
        ]);
        PaymentSetting::set('payhere_merchant_id', $request->payhere_merchant_id ?: null);
        PaymentSetting::set('payhere_merchant_secret', $request->payhere_merchant_secret ?: null);
        PaymentSetting::set('payhere_sandbox', $request->payhere_sandbox ?? '1');
        PaymentSetting::set('payhere_return_url', $request->payhere_return_url ?: null);
        return redirect()->route('admin.payment-methods.index')->with('success', 'PayHere settings saved.');
    }

    public function updateBank(Request $request)
    {
        $request->validate([
            'bank_account_number' => 'nullable|string|max:100',
            'bank_holder_name' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'bank_branch' => 'nullable|string|max:255',
            'bank_instructions_en' => 'nullable|string|max:2000',
            'bank_instructions_si' => 'nullable|string|max:2000',
            'bank_instructions_ta' => 'nullable|string|max:2000',
        ]);
        PaymentSetting::set('bank_account_number', $request->bank_account_number ?: null);
        PaymentSetting::set('bank_holder_name', $request->bank_holder_name ?: null);
        PaymentSetting::set('bank_name', $request->bank_name ?: null);
        PaymentSetting::set('bank_branch', $request->bank_branch ?: null);
        PaymentSetting::set('bank_instructions_en', $request->bank_instructions_en ?: null);
        PaymentSetting::set('bank_instructions_si', $request->bank_instructions_si ?: null);
        PaymentSetting::set('bank_instructions_ta', $request->bank_instructions_ta ?: null);
        return redirect()->route('admin.payment-methods.index')->with('success', 'Bank transfer settings saved.');
    }
}
