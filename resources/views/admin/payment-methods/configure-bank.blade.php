@extends('admin.layouts.app')

@section('title', 'Configure Bank Transfer')
@section('page-title', 'Configure Bank Transfer')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3"><h5 class="mb-0 font-weight-bold"><i class="fas fa-university text-primary mr-2"></i>Bank Account & Instructions</h5></div>
    <div class="card-body">
        <p class="text-muted small mb-4">These details are shown to customers when they choose Bank Transfer at checkout. Add instructions in Sinhala, English and Tamil; the one matching the site language (or English) will be shown.</p>
        <form action="{{ route('admin.payment-methods.updateBank') }}" method="POST">
            @csrf
            <h6 class="font-weight-bold mb-2">Bank Account</h6>
            <div class="form-row">
                <div class="col-md-6 form-group">
                    <label>Account Number</label>
                    <input type="text" name="bank_account_number" class="form-control" value="{{ old('bank_account_number', $bank['account_number']) }}" placeholder="1234567890">
                </div>
                <div class="col-md-6 form-group">
                    <label>Account Holder Name</label>
                    <input type="text" name="bank_holder_name" class="form-control" value="{{ old('bank_holder_name', $bank['holder_name']) }}" placeholder="CosmeticShop.lk">
                </div>
            </div>
            <div class="form-row">
                <div class="col-md-6 form-group">
                    <label>Bank Name</label>
                    <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name', $bank['bank_name']) }}" placeholder="Commercial Bank">
                </div>
                <div class="col-md-6 form-group">
                    <label>Branch</label>
                    <input type="text" name="bank_branch" class="form-control" value="{{ old('bank_branch', $bank['branch']) }}" placeholder="Colombo">
                </div>
            </div>
            <h6 class="font-weight-bold mt-4 mb-2">Instructions (shown at checkout)</h6>
            <div class="form-group">
                <label>English</label>
                <textarea name="bank_instructions_en" class="form-control" rows="3" placeholder="Transfer the total amount to the account above. Upload your deposit slip after checkout or from My Account > Order.">{{ old('bank_instructions_en', $bank['instructions_en']) }}</textarea>
            </div>
            <div class="form-group">
                <label>සිංහල (Sinhala)</label>
                <textarea name="bank_instructions_si" class="form-control" rows="3" placeholder="ඉහත ගිණුමට මුළු මුදල බාර්ගන්න. ගෙවීමෙන් පසු හෝ මගේ ගිණුම > ඇණවුමෙන් ඔබේ තැන්පතු ස්ලිප් එක උඩුගත කරන්න.">{{ old('bank_instructions_si', $bank['instructions_si']) }}</textarea>
            </div>
            <div class="form-group">
                <label>தமிழ் (Tamil)</label>
                <textarea name="bank_instructions_ta" class="form-control" rows="3" placeholder="மேலுள்ள கணக்கிற்கு மொத்த தொகையை பணம் மாற்றுங்கள். செக்அவுட்டிற்குப் பிறகு அல்லது எனது கணக்கு > ஆர்டரில் உங்கள் டெபாசிட் சீட்டை பதிவேற்றவும்.">{{ old('bank_instructions_ta', $bank['instructions_ta']) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Save Bank Settings</button>
            <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
