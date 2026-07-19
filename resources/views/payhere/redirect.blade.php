@extends('layouts.app')

@section('content')
<div class="container-fluid px-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card border-0 shadow-sm">
                <div class="card-body py-5">
                    <i class="fas fa-credit-card fa-4x text-danger mb-3"></i>
                    <h4 class="font-weight-bold mb-2">Redirecting to PayHere</h4>
                    <p class="text-muted mb-4">You will be redirected to the secure payment page to complete your card payment.</p>
                    <p class="small text-muted">If you are not redirected automatically, click the button below.</p>
                    <form id="payhere-form" method="POST" action="{{ $checkoutUrl }}" style="display:inline;">
                        @foreach($params as $name => $value)
                            <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                        @endforeach
                        <button type="submit" id="payhere-btn" class="btn btn-danger rounded-pill px-5 font-weight-bold">
                            <i class="fas fa-lock mr-2"></i>Continue to PayHere
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
(function() {
    function submitForm() {
        var form = document.getElementById('payhere-form');
        if (form) form.submit();
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() { setTimeout(submitForm, 100); });
    } else {
        setTimeout(submitForm, 100);
    }
})();
</script>
@endsection
