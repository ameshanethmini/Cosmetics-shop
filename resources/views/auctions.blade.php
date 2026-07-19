@extends('layouts.app')

@section('content')
<div class="coming-soon-page d-flex align-items-center justify-content-center" style="min-height: 70vh;">
    <div class="text-center px-3">
        <!-- Animated Icon -->
        <div class="coming-soon-icon mb-4">
            <div class="icon-pulse">
                <i class="fas fa-gavel fa-4x text-danger"></i>
            </div>
        </div>

        <!-- Title -->
        <h2 class="font-weight-bold mb-3" style="font-size: 2.5rem;">
            Live <span class="text-danger">Auctions</span>
        </h2>

        <!-- Coming Soon Badge -->
        <div class="mb-4">
            <span class="badge px-4 py-2 font-weight-bold" style="background: linear-gradient(135deg, #E60023, #b8001a); color: #fff; font-size: 1rem; border-radius: 50px; letter-spacing: 2px;">
                🔥 COMING SOON
            </span>
        </div>

        <!-- Description -->
        <p class="text-muted mb-4 mx-auto" style="max-width: 500px; font-size: 1.05rem; line-height: 1.8;">
            Get ready to bid on exclusive beauty products at unbeatable prices. Our live auction platform is launching soon!
        </p>

        <!-- Countdown Placeholder -->
        <div class="d-flex justify-content-center mb-4">
            <div class="countdown-box mx-2">
                <span class="countdown-num">21</span>
                <span class="countdown-label">Days</span>
            </div>
            <div class="countdown-box mx-2">
                <span class="countdown-num">12</span>
                <span class="countdown-label">Hours</span>
            </div>
            <div class="countdown-box mx-2">
                <span class="countdown-num">45</span>
                <span class="countdown-label">Mins</span>
            </div>
            <div class="countdown-box mx-2">
                <span class="countdown-num">30</span>
                <span class="countdown-label">Secs</span>
            </div>
        </div>

        <!-- Notify Me -->
        <div class="mx-auto" style="max-width: 420px;">
            <form class="d-flex">
                <input type="email" class="form-control rounded-left-pill border-right-0" placeholder="Enter your email for updates" style="border-radius: 50px 0 0 50px;">
                <button class="btn btn-danger rounded-right-pill px-4 font-weight-bold" type="submit" style="border-radius: 0 50px 50px 0; white-space: nowrap;">
                    <i class="fas fa-bell mr-1"></i> Notify Me
                </button>
            </form>
        </div>

        <!-- Back Link -->
        <div class="mt-4">
            <a href="{{ route('home') }}" class="text-danger font-weight-bold"><i class="fas fa-arrow-left mr-2"></i>Back to Home</a>
        </div>
    </div>
</div>
@endsection
