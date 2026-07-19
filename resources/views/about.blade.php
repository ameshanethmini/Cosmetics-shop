@extends('layouts.app')

@section('content')
<div class="shop-header bg-danger text-white py-4 mb-4">
    <div class="container-fluid px-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="font-weight-bold mb-1"><i class="fas fa-info-circle mr-2"></i>About Us</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">About Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-5 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <h4 class="font-weight-bold text-danger mb-3">Welcome to {{ config('app.name') }}</h4>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        Your one-stop online destination for premium cosmetics, skincare, fragrances, and beauty essentials in Sri Lanka. We deliver island-wide so you can shop from anywhere.
                    </p>
                    <h5 class="font-weight-bold mb-2">Our Mission</h5>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        To make quality beauty products accessible to everyone with fast, reliable delivery and excellent customer service.
                    </p>
                    <h5 class="font-weight-bold mb-2">Why Choose Us</h5>
                    <ul class="text-muted mb-4" style="line-height: 2;">
                        <li>Island-wide delivery across Sri Lanka</li>
                        <li>Genuine products from trusted brands</li>
                        <li>Secure checkout and safe packaging</li>
                        <li>Dedicated customer support</li>
                    </ul>
                    <a href="{{ route('shop') }}" class="btn btn-danger rounded-pill px-4 font-weight-bold">Shop Now</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
