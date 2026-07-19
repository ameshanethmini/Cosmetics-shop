<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PaymentSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get(string $key, ?string $default = null): ?string
    {
        $cacheKey = 'payment_setting_' . $key;
        return Cache::remember($cacheKey, 3600, function () use ($key, $default) {
            $row = static::where('key', $key)->first();
            return $row ? $row->value : $default;
        });
    }

    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('payment_setting_' . $key);
    }

    /** PayHere: merchant_id, merchant_secret, sandbox (1/0), return_url (optional) */
    public static function getPayHereConfig(): array
    {
        $merchantId = static::get('payhere_merchant_id');
        $merchantSecret = static::get('payhere_merchant_secret');
        $sandbox = (string) static::get('payhere_sandbox', '1');
        $isSandbox = $sandbox !== '0' && $sandbox !== 'false';
        $returnUrl = static::get('payhere_return_url');

        if ($merchantId !== null && $merchantSecret !== null) {
            $checkoutUrl = $isSandbox
                ? 'https://sandbox.payhere.lk/pay/checkout'
                : 'https://www.payhere.lk/pay/checkout';
            return [
                'merchant_id' => $merchantId,
                'merchant_secret' => $merchantSecret,
                'sandbox' => $isSandbox,
                'checkout_url' => $checkoutUrl,
                'return_url' => $returnUrl,
            ];
        }

        return array_merge(config('services.payhere', []), [
            'return_url' => $returnUrl ?? '',
        ]);
    }

    /** Bank: account_number, holder_name, bank_name, branch, instructions_en, instructions_si, instructions_ta */
    public static function getBankConfig(): array
    {
        return [
            'account_number' => static::get('bank_account_number', ''),
            'holder_name' => static::get('bank_holder_name', ''),
            'bank_name' => static::get('bank_name', ''),
            'branch' => static::get('bank_branch', ''),
            'instructions_en' => static::get('bank_instructions_en', ''),
            'instructions_si' => static::get('bank_instructions_si', ''),
            'instructions_ta' => static::get('bank_instructions_ta', ''),
        ];
    }
}
