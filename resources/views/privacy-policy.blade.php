@extends('layouts.app')

@section('content')
<style>
.policy-header { background: linear-gradient(135deg, #E60023 0%, #b8001a 50%, #1a1a2e 100%); }
.policy-section { border-left: 4px solid #E60023; padding-left: 1rem; margin-bottom: 1.5rem; transition: transform 0.2s ease; }
.policy-section:hover { transform: translateX(4px); }
.policy-section .policy-icon { width: 48px; height: 48px; border-radius: 12px; background: rgba(230,0,35,0.1); color: #E60023; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 0.75rem; }
.policy-card { animation: fadeInUp 0.5s ease; }
@keyframes fadeInUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="policy-header bg-danger text-white py-4 mb-4">
    <div class="container-fluid px-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="font-weight-bold mb-1"><i class="fas fa-shield-alt mr-2"></i>Privacy Policy</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Privacy Policy</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-5 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm policy-card mb-4">
                <div class="card-body p-4 p-md-5">
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        At <strong>CosmeticShop.lk</strong> (www.cosmeticshop.lk), we are committed to protecting the privacy and security of our customers' personal information. This Privacy Policy outlines how we collect, use, and safeguard your information when you visit or make a purchase on our website. By using our website, you consent to the practices described in this policy.
                    </p>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-database fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Information We Collect</h5>
                        <p class="text-muted mb-2" style="line-height: 1.8;">When you visit our website, we may collect:</p>
                        <ul class="text-muted mb-0" style="line-height: 2;">
                            <li>Personal identification information (name, email, phone) provided during registration or checkout.</li>
                            <li>Payment and billing information, securely handled by trusted third-party payment processors.</li>
                            <li>Browsing information (IP address, browser type, device) via cookies and similar technologies.</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-cogs fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Use of Information</h5>
                        <p class="text-muted mb-2" style="line-height: 1.8;">We use the collected information to:</p>
                        <ul class="text-muted mb-0" style="line-height: 2;">
                            <li>Process and fulfill your orders, including shipping and delivery.</li>
                            <li>Communicate with you, provide customer support, and respond to inquiries.</li>
                            <li>Personalize your shopping experience and present relevant product recommendations.</li>
                            <li>Improve our website, products, and services.</li>
                            <li>Detect and prevent fraud and unauthorized activities.</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-share-alt fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Information Sharing</h5>
                        <p class="text-muted mb-2" style="line-height: 1.8;">We do not sell or trade your personal information. We may share information with:</p>
                        <ul class="text-muted mb-0" style="line-height: 2;">
                            <li>Trusted service providers who assist in operating our website, processing payments, and delivering products (under strict confidentiality).</li>
                            <li>When required by law or in response to valid legal requests.</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-lock fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Data Security</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            We implement industry-standard security measures to protect your personal information. No method of transmission over the internet is 100% secure; we cannot guarantee absolute security.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-cookie-bite fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Cookies and Tracking</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            We use cookies and similar technologies to enhance your experience, analyze traffic, and gather preferences. You may disable cookies in your browser, but some site features may be limited.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-edit fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Changes to This Policy</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            We may update this Privacy Policy at any time. Changes will be posted on this page with a revised "last updated" date. Please review this policy periodically.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-headset fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Contact Us</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            For questions about our Privacy Policy or your personal information, contact us at <a href="{{ route('contact') }}" class="text-danger font-weight-bold">Contact Us</a>, <a href="mailto:info@cosmeticshop.lk" class="text-danger">info@cosmeticshop.lk</a>, or +94 71 607 7000. Address: 167, Horana Road, Kottawa, Sri Lanka.
                        </p>
                    </div>

                    <hr class="my-4">
                    <p class="text-muted small mb-0">Last updated: {{ date('F Y') }}. CosmeticShop.lk – www.cosmeticshop.lk</p>
                </div>
            </div>
            <p class="text-center mb-4">
                <a href="{{ route('home') }}" class="btn btn-outline-danger rounded-pill px-4"><i class="fas fa-arrow-left mr-2"></i>Back to Home</a>
                <a href="{{ route('contact') }}" class="btn btn-danger rounded-pill px-4 ml-2"><i class="fas fa-envelope mr-2"></i>Contact Us</a>
            </p>
        </div>
    </div>
</div>
@endsection
