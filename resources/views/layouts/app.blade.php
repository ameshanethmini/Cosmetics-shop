<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Critical assets preload -->
    <link rel="preload" href="{{ asset('images/logo.png') }}" as="image">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <!-- Font Awesome: load async to avoid blocking render -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"></noscript>
    @stack('styles')
</head>
<body class="@yield('body-class', request()->routeIs('home') ? 'page-home' : '')">
    <div id="app">
        <!-- Modern Header Section -->
        <header class="shadow-sm fixed-top bg-white">
            <!-- Top Bar -->
            <div class="top-bar bg-danger text-white py-1">
                <div class="container-fluid header-px d-flex justify-content-between align-items-center">
                    <div class="small">
                        <i class="fas fa-phone-alt text-white mr-2"></i> Call: <span class="font-weight-bold">+94 71 607 7000</span>
                    </div>
                    <div class="small d-none d-md-flex align-items-center">
                        <a href="#" class="text-white mr-3 hover-opacity"><i class="fas fa-dollar-sign text-white mr-1"></i> Earn with Us</a>
                        <span class="text-white-50 mr-3">|</span>
                        @auth
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="text-white mr-3 hover-opacity">Admin</a>
                            @endif
                            <a href="{{ route('account.dashboard') }}" class="text-white mr-3 hover-opacity"><i class="far fa-user mr-1"></i> My Account</a>
                            <span class="text-white mr-2">{{ auth()->user()->name }}</span>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 text-white hover-opacity small">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-white mr-3 hover-opacity"><i class="far fa-user mr-1"></i> Sign In</a>
                            <a href="{{ route('register') }}" class="text-white hover-opacity">Register</a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Main Header -->
            <div class="main-header py-2 py-md-3">
                <div class="container-fluid header-px">
                    <div class="row align-items-center">
                        <!-- Logo -->
                        <div class="col-4 col-md-3">
                            <a href="{{ url('/') }}" class="text-decoration-none">
                                <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="header-logo" width="180" height="60" decoding="async" fetchpriority="high">
                            </a>
                        </div>
                        
                        <!-- Search Bar -->
                        <div class="col-md-6 d-none d-md-block">
                            <form action="{{ route('shop') }}" method="GET" class="search-form position-relative">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control border-right-0 bg-light" placeholder="Search products..." value="{{ request('search') }}" aria-label="Search" style="border-radius: 50px 0 0 50px;">
                                    <div class="input-group-append">
                                        <button class="btn btn-danger px-4" type="submit" style="border-radius: 0 50px 50px 0;">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- User Actions -->
                        <div class="col-8 col-md-3 text-right">
                            <div class="d-flex justify-content-end align-items-center">
                                <!-- Mobile search toggle -->
                                <a href="#" class="text-dark d-md-none mr-3" data-toggle="collapse" data-target="#mobileSearch">
                                    <i class="fas fa-search fa-lg"></i>
                                </a>
                                @php $cartItemCount = array_sum(session('cart', [])); @endphp
                                <div class="cart-wrapper position-relative">
                                    <a href="{{ route('cart') }}" class="text-dark d-flex align-items-center text-decoration-none group-hover">
                                        <div class="icon-circle bg-light rounded-circle p-2 mr-2 transition-transform position-relative">
                                            <i class="fas fa-shopping-basket text-danger fa-lg"></i>
                                            @if($cartItemCount > 0)
                                            <span class="position-absolute badge badge-danger rounded-circle" style="top: -2px; right: -2px; min-width: 18px; height: 18px; font-size: 0.7rem; display: flex; align-items: center; justify-content: center; padding: 0 4px;">{{ $cartItemCount > 99 ? '99+' : $cartItemCount }}</span>
                                            @endif
                                        </div>
                                        <div class="cart-details text-left d-none d-sm-block">
                                            <span class="d-block small text-muted line-height-1">My Cart</span>
                                            <span class="font-weight-bold text-dark">{{ $cartItemCount > 0 ? $cartItemCount . ' item' . ($cartItemCount !== 1 ? 's' : '') : 'View Cart' }}</span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Mobile Search (collapsible) -->
                    <div class="collapse d-md-none mt-2" id="mobileSearch">
                        <form action="{{ route('shop') }}" method="GET">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control bg-light" placeholder="Search products..." value="{{ request('search') }}" style="border-radius: 50px 0 0 50px;">
                                <div class="input-group-append">
                                    <button class="btn btn-danger px-3" type="submit" style="border-radius: 0 50px 50px 0;"><i class="fas fa-search"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-top py-0">
                <div class="container-fluid header-px">
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="mainNav">
                        <ul class="navbar-nav mr-auto align-items-center">
                            <li class="nav-item dropdown mr-2 category-dropdown">
                                 <a class="nav-link dropdown-toggle font-weight-bold bg-danger px-4 py-3" href="#" role="button" data-toggle="dropdown" style="border-radius: 5px 5px 0 0; color: #fff !important;">
                                    <i class="fas fa-bars mr-2"></i> SHOP BY CATEGORY
                                </a>
                                <div class="dropdown-menu dropdown-menu-left shadow border-0 py-2">
                                    @foreach($menuCategories as $cat)
                                        <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('shop', ['category' => $cat->slug]) }}">
                                            @if($cat->icon)<i class="fas {{ $cat->icon }} mr-2 text-danger"></i>@endif
                                            <span>{{ $cat->name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </li>
                            <li class="nav-item active">
                                <a class="nav-link font-weight-bold text-uppercase mx-2 nav-animate" href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="nav-separator">|</li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold text-uppercase mx-2 nav-animate" href="{{ route('shop') }}">Shop</a>
                            </li>
                            <li class="nav-separator">|</li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold text-uppercase mx-2 nav-animate" href="{{ route('about') }}">About Us</a>
                            </li>
                            <li class="nav-separator">|</li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold text-uppercase mx-2 nav-animate" href="{{ route('contact') }}">Contact Us</a>
                            </li>
                            <li class="nav-separator">|</li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold text-uppercase mx-2 nav-animate" href="{{ route('special-offers') }}">Special Offers</a>
                            </li>
                            <li class="nav-separator">|</li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold text-uppercase mx-2 nav-animate" href="{{ route('auctions') }}">Auctions</a>
                            </li>
                        </ul>
                         <div class="delivery-promo text-danger font-weight-bold small animate-pulse">
                            <i class="fas fa-truck mr-1"></i> ISLAND WIDE DELIVERY AVAILABLE
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <!-- Spacer for fixed header -->
        <div class="header-spacer"></div>

        <main class="py-4">
            @yield('content')
        </main>

        <!-- Modern Footer -->
        <footer class="footer-section mt-5">
            <!-- Main Footer -->
            <div class="footer-main bg-dark text-white pt-5 pb-4">
                <div class="container-fluid px-5">
                    <div class="row">
                        <!-- Brand Column -->
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="footer-brand mb-3">
                                <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" width="180" height="55" loading="lazy" decoding="async" style="height: 55px; filter: brightness(0) invert(1);">
                            </div>
                            <p class="text-white-50 mb-3" style="font-size: 0.9rem; line-height: 1.8;">
                                Your one-stop online destination for premium cosmetics, skincare, fragrances, and beauty essentials. We deliver island-wide across Sri Lanka.
                            </p>
                            <div class="social-icons">
                                <a href="#" class="social-icon mr-2"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-icon mr-2"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="social-icon mr-2"><i class="fab fa-whatsapp"></i></a>
                                <a href="#" class="social-icon mr-2"><i class="fab fa-youtube"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-tiktok"></i></a>
                            </div>
                        </div>

                        <!-- Quick Links -->
                        <div class="col-lg-2 col-md-6 mb-4">
                            <h6 class="footer-heading text-white font-weight-bold mb-3">QUICK LINKS</h6>
                            <ul class="list-unstyled footer-links">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('shop') }}">Shop</a></li>
                                <li><a href="{{ route('about') }}">About Us</a></li>
                                <li><a href="{{ route('special-offers') }}">Special Offers</a></li>
                                <li><a href="{{ route('auctions') }}">Auctions</a></li>
                            </ul>
                        </div>

                        <!-- Customer Service -->
                        <div class="col-lg-2 col-md-6 mb-4">
                            <h6 class="footer-heading text-white font-weight-bold mb-3">CUSTOMER SERVICE</h6>
                            <ul class="list-unstyled footer-links">
                                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                                <li><a href="{{ route('refund-policy') }}">Refund Policy</a></li>
                                <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                                <li><a href="{{ route('terms-and-conditions') }}">Terms &amp; Conditions</a></li>
                                <li><a href="{{ url('/admin') }}">Admin</a></li>
                            </ul>
                        </div>

                        <!-- Contact Info & Newsletter -->
                        <div class="col-lg-4 col-md-6 mb-4">
                            <h6 class="footer-heading text-white font-weight-bold mb-3">GET IN TOUCH</h6>
                            <ul class="list-unstyled footer-contact">
                                <li class="mb-2">
                                    <i class="fas fa-phone-alt text-danger mr-2"></i>
                                    <span class="text-white-50">+94 71 607 7000</span>
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-envelope text-danger mr-2"></i>
                                    <span class="text-white-50">info@cosmeticshop.lk</span>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-map-marker-alt text-danger mr-2"></i>
                                    <span class="text-white-50">167, Horana Road, Kottawa, Sri Lanka</span>
                                </li>
                            </ul>
                            <h6 class="text-white font-weight-bold mb-2" style="font-size: 0.85rem;">SUBSCRIBE TO NEWSLETTER</h6>
                            <form class="d-flex">
                                <input type="email" class="form-control form-control-sm rounded-left-pill border-0" placeholder="Your email address" style="background: rgba(255,255,255,0.1); color: #fff;">
                                <button class="btn btn-danger btn-sm rounded-right-pill px-3" type="submit">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom py-3" style="background: #1a1a2e;">
                <div class="container-fluid px-5">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <p class="text-white-50 mb-0 small">&copy; {{ date('Y') }} CosmeticShop.lk. All rights reserved. | Developed By <a href="#" class="text-white" style="text-decoration: none;">E media Solution (Pvt) Ltd</a></p>
                        </div>
                        <div class="col-md-6 text-right">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" alt="Visa" width="40" height="20" loading="lazy" decoding="async" style="height: 20px; filter: brightness(0) invert(0.7); margin-right: 10px;">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard" width="40" height="20" loading="lazy" decoding="async" style="height: 20px; filter: brightness(0) invert(0.7); margin-right: 10px;">
                            <span class="text-white-50 small ml-2"><i class="fas fa-lock mr-1"></i>Secure Payments</span>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        @php
            $waNumber = preg_replace('/[^0-9]/', '', config('services.whatsapp_number', '94716077000'));
            $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Hi, I have a question about CosmeticShop.lk');
        @endphp
        <!-- Mobile bottom navigation (mobile only) -->
        <nav class="mobile-bottom-nav d-md-none" aria-label="Mobile menu">
            <a href="{{ route('home') }}" class="mobile-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <span class="mobile-nav-icon"><i class="fas fa-home"></i></span>
                <span class="mobile-nav-label">HOME</span>
            </a>
            <a href="{{ route('shop') }}" class="mobile-nav-item {{ request()->routeIs('shop') ? 'active' : '' }}">
                <span class="mobile-nav-icon"><i class="fas fa-shopping-cart"></i></span>
                <span class="mobile-nav-label">SHOP</span>
            </a>
            <a href="{{ route('special-offers') }}" class="mobile-nav-item {{ request()->routeIs('special-offers') ? 'active' : '' }}">
                <span class="mobile-nav-icon"><i class="fas fa-percent"></i></span>
                <span class="mobile-nav-label">Offers</span>
            </a>
            <a href="{{ route('auctions') }}" class="mobile-nav-item {{ request()->routeIs('auctions') ? 'active' : '' }}">
                <span class="mobile-nav-icon"><i class="fas fa-gavel"></i></span>
                <span class="mobile-nav-label">Auctions</span>
            </a>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="mobile-nav-item mobile-nav-chat">
                <span class="mobile-nav-icon"><i class="fab fa-whatsapp"></i></span>
                <span class="mobile-nav-label">Chat</span>
            </a>
        </nav>
    </div>

    <!-- WhatsApp floating button (desktop & mobile) -->
    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="whatsapp-float" aria-label="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Make entire product cards clickable
        document.addEventListener('click', function(e) {
            var card = e.target.closest('.clickable-card');
            if (card && !e.target.closest('a, button')) {
                window.location.href = card.getAttribute('data-href');
            }
        });
        // Deals of the Day – manual carousel (prev/next only, no auto-slide)
        (function() {
            var prev = document.querySelector('.deals-prev');
            var next = document.querySelector('.deals-next');
            var track = document.getElementById('dealsCarouselTrack');
            if (!track || !prev || !next) return;
            var step = 300;
            prev.addEventListener('click', function() {
                track.scrollBy({ left: -step, behavior: 'smooth' });
            });
            next.addEventListener('click', function() {
                track.scrollBy({ left: step, behavior: 'smooth' });
            });
        })();
    </script>
</body>
</html>
