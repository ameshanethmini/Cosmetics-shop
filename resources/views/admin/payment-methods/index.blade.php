@extends('admin.layouts.app')

@section('title', 'Payment Methods')
@section('page-title', 'Payment Methods')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3"><h5 class="mb-0 font-weight-bold"><i class="fas fa-credit-card text-primary mr-2"></i>Manage Payment Methods</h5></div>
    <div class="card-body">
        <p class="text-muted small mb-4">Enable or disable each method. Disabled methods will not appear at checkout. Use Configure to set PayHere (Card) or Bank Transfer details.</p>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($methods as $method)
                    <tr>
                        <td>
                            <strong>{{ $method->label }}</strong>
                            <span class="text-muted small">({{ $method->code }})</span>
                        </td>
                        <td>
                            <form action="{{ route('admin.payment-methods.updateMethod') }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="code" value="{{ $method->code }}">
                                <input type="hidden" name="is_active" value="{{ $method->is_active ? '0' : '1' }}">
                                @if($method->is_active)
                                    <span class="badge badge-success mr-1">Enabled</span>
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Disable</button>
                                @else
                                    <span class="badge badge-secondary mr-1">Disabled</span>
                                    <button type="submit" class="btn btn-sm btn-outline-success">Enable</button>
                                @endif
                            </form>
                        </td>
                        <td>
                            @if($method->code === 'card')
                                <a href="{{ route('admin.payment-methods.configureCard') }}" class="btn btn-sm btn-primary">Configure PayHere</a>
                            @elseif($method->code === 'bank')
                                <a href="{{ route('admin.payment-methods.configureBank') }}" class="btn btn-sm btn-primary">Configure Bank</a>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
