@extends('admin.layouts.app')

@section('title', 'Configure PayHere (Card)')
@section('page-title', 'Configure PayHere (Card)')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3"><h5 class="mb-0 font-weight-bold"><i class="fab fa-cc-visa text-primary mr-2"></i>PayHere Settings</h5></div>
    <div class="card-body">
        <p class="text-muted small mb-3">Store Merchant ID and Secret in the database (no .env needed). Return URL is built from your app URL when empty. Toggle Sandbox for testing or Live for production.</p>

        <div class="alert alert-light border mb-4">
            <h6 class="font-weight-bold mb-2">PayHere Action URL (checkout endpoint)</h6>
            <ul class="mb-0 pl-3">
                <li class="mb-1">
                    <strong>Live:</strong> <code>https://www.payhere.lk/pay/checkout</code>
                    @if($sandbox === '0')
                        <span class="badge badge-success ml-1">Currently in use</span>
                    @endif
                </li>
                <li class="mb-0">
                    <strong>Sandbox:</strong> <code>https://sandbox.payhere.lk/pay/checkout</code>
                    @if($sandbox !== '0')
                        <span class="badge badge-success ml-1">Currently in use</span>
                    @endif
                </li>
            </ul>
            <p class="small text-muted mb-0 mt-2">The mode you select below determines which URL is used when customers pay by card.</p>
        </div>

        <form action="{{ route('admin.payment-methods.updateCard') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Merchant ID</label>
                <input type="text" name="payhere_merchant_id" class="form-control" value="{{ old('payhere_merchant_id', $merchantId) }}" placeholder="122XXXX">
            </div>
            <div class="form-group">
                <label>Merchant Secret</label>
                <input type="text" name="payhere_merchant_secret" class="form-control" value="{{ old('payhere_merchant_secret', $merchantSecret) }}">
            </div>
            <div class="form-group">
                <label>Mode</label>
                <select name="payhere_sandbox" class="form-control">
                    <option value="1" {{ $sandbox === '1' ? 'selected' : '' }}>Sandbox (testing)</option>
                    <option value="0" {{ $sandbox === '0' ? 'selected' : '' }}>Live (production)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Return URL <small class="text-muted">(optional; leave blank to use app URL)</small></label>
                <input type="url" name="payhere_return_url" class="form-control" value="{{ old('payhere_return_url', $returnUrl) }}">
            </div>
            <button type="submit" class="btn btn-primary">Save PayHere Settings</button>
            <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
