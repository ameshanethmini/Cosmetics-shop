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
                <h3 class="font-weight-bold mb-1"><i class="fas fa-file-contract mr-2"></i>Terms &amp; Conditions</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Terms &amp; Conditions</li>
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
                        Welcome to <strong>CosmeticShop.lk</strong> (www.cosmeticshop.lk). These Terms and Conditions govern your use of our website and the purchase and sale of products from our platform. By accessing and using our website, you agree to comply with these terms. Please read them carefully before proceeding with any transactions.
                    </p>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-user-check fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Use of the Website</h5>
                        <ul class="text-muted mb-0" style="line-height: 2;">
                            <li>You must be at least <strong>18 years old</strong> to use our website or make purchases.</li>
                            <li>You are responsible for maintaining the confidentiality of your account information, including your username and password.</li>
                            <li>You agree to provide accurate and current information during the registration and checkout process.</li>
                            <li>You may not use our website for any unlawful or unauthorized purposes.</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-tags fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Product Information and Pricing</h5>
                        <ul class="text-muted mb-0" style="line-height: 2;">
                            <li>We strive to provide accurate product descriptions, images, and pricing information. However, we do not guarantee the accuracy or completeness of such information.</li>
                            <li>Prices are subject to change without notice. Any promotions or discounts are valid for a limited time and may be subject to additional terms and conditions.</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-shopping-cart fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Orders and Payments</h5>
                        <ul class="text-muted mb-0" style="line-height: 2;">
                            <li>By placing an order on our website, you are making an offer to purchase the selected products.</li>
                            <li>We reserve the right to refuse or cancel any order for any reason, including but not limited to product availability, errors in pricing or product information, or suspected fraudulent activity.</li>
                            <li>You agree to provide valid and up-to-date payment information and authorize us to charge the total order amount, including applicable taxes and shipping fees, to your chosen payment method.</li>
                            <li>We use trusted third-party payment processors to handle your payment information securely. We do not store or have access to your full payment details.</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-truck fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Shipping and Delivery</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            We will make reasonable efforts to ensure timely shipping and delivery of your orders. Shipping and delivery times provided are estimates and may vary based on your location and other factors. We deliver island-wide across Sri Lanka.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-undo-alt fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Returns and Refunds</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            Our <a href="{{ route('refund-policy') }}" class="text-danger font-weight-bold">Refund Policy</a> governs the process and conditions for returning products and seeking refunds. Please refer to the policy provided on our website for more information.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-copyright fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Intellectual Property</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            All content and materials on our website, including but not limited to text, images, logos, and graphics, are protected by intellectual property rights and are the property of CosmeticShop.lk or its licensors. You may not use, reproduce, distribute, or modify any content from our website without our prior written consent.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-exclamation-triangle fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Limitation of Liability</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            In no event shall CosmeticShop.lk, its directors, employees, or affiliates be liable for any direct, indirect, incidental, special, or consequential damages arising out of or in connection with your use of our website or the purchase and use of our products. We make no warranties or representations, express or implied, regarding the quality, accuracy, or suitability of the products offered on our website.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-edit fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Amendments and Termination</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            We reserve the right to modify, update, or terminate these Terms and Conditions at any time without prior notice. It is your responsibility to review these terms periodically for any changes.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-headset fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Contact Us</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            For any questions regarding these Terms and Conditions, please contact us at <a href="{{ route('contact') }}" class="text-danger font-weight-bold">Contact Us</a>, email <a href="mailto:info@cosmeticshop.lk" class="text-danger">info@cosmeticshop.lk</a>, or call <strong>+94 71 607 7000</strong>. CosmeticShop.lk – www.cosmeticshop.lk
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
