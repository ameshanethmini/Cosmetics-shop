@extends('admin.layouts.app')

@section('title', 'SMS Campaign')
@section('page-title', 'SMS Campaign')

@section('content')
@if(!$smsEnabled)
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle mr-2"></i>SMS is not configured. Set <code>SMS_DRIVER=textlk</code> and <code>TEXTLK_API_KEY</code> in .env
    </div>
@endif

<div class="row">
    <div class="col-lg-6">
        <!-- 1. Send to one number -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="fas fa-mobile-alt text-primary mr-2"></i>Send to one number</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.sms-campaign.send-one') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Phone number</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="07X XXX XXXX or 947XXXXXXXX" value="{{ old('phone') }}" required>
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="3" maxlength="500" placeholder="Type your SMS here..." required>{{ old('message') }}</textarea>
                        <small class="text-muted">Max 500 characters</small>
                        @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary" @if(!$smsEnabled) disabled @endif>Send SMS</button>
                </form>
            </div>
        </div>

        <!-- 2. Search customer & send -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="fas fa-search text-primary mr-2"></i>Search customer & send</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.sms-campaign.index') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search by name, email or phone..." value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </div>
                </form>
                @if(request('search'))
                    @if($customers->isEmpty())
                        <p class="text-muted mb-0">No customers found.</p>
                    @else
                        <p class="small text-muted mb-2">Found {{ $customers->count() }} customer(s). Enter message and click Send next to each.</p>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($customers as $c)
                                    <tr>
                                        <td>{{ $c->name }}</td>
                                        <td>{{ $c->phone }}</td>
                                        <td>
                                            <form action="{{ route('admin.sms-campaign.send-customer') }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="phone" value="{{ $c->phone }}">
                                                <input type="text" name="message" class="form-control form-control-sm d-inline-block" style="width: 180px;" placeholder="Message" required maxlength="500">
                                                <button type="submit" class="btn btn-sm btn-primary ml-1">Send</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                @else
                    <p class="text-muted small mb-0">Search by customer name, email or phone to find and send SMS.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <!-- 3. Send to all customers -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="fas fa-broadcast-tower text-primary mr-2"></i>Send to all customers</h5>
            </div>
            <div class="card-body">
                <p class="text-muted small">Sends the same message to every unique phone number from orders (all customers who have ordered).</p>
                <form action="{{ route('admin.sms-campaign.send-all') }}" method="POST" onsubmit="return confirm('Send this message to ALL customers?');">
                    @csrf
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="4" maxlength="500" placeholder="Type your SMS here..." required>{{ old('message') }}</textarea>
                        <small class="text-muted">Max 500 characters. Same message to all.</small>
                        @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-danger" @if(!$smsEnabled) disabled @endif>
                        <i class="fas fa-paper-plane mr-1"></i> Send to all customers
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
