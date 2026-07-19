@extends('layouts.app')

@section('content')
<style>
.policy-header { background: linear-gradient(135deg, #E60023 0%, #b8001a 50%, #1a1a2e 100%); }
.policy-section { border-left: 4px solid #E60023; padding-left: 1rem; margin-bottom: 1.5rem; transition: transform 0.2s ease, box-shadow 0.2s ease; }
.policy-section:hover { transform: translateX(4px); }
.policy-section .policy-icon { width: 48px; height: 48px; border-radius: 12px; background: rgba(230,0,35,0.1); color: #E60023; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 0.75rem; }
.policy-card { animation: fadeInUp 0.5s ease; }
@keyframes fadeInUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="policy-header bg-danger text-white py-4 mb-4">
    <div class="container-fluid px-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="font-weight-bold mb-1"><i class="fas fa-undo-alt mr-2"></i>Refund Policy</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Refund Policy</li>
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
                        Thank you for shopping at <strong>CosmeticShop.lk</strong> (www.cosmeticshop.lk). We value your satisfaction and strive to provide you with the best online shopping experience possible. If, for any reason, you are not completely satisfied with your purchase, we are here to help.
                    </p>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-box-open fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Returns</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            We accept returns within <strong>14 days</strong> from the date of purchase. To be eligible for a return, your item must be unused and in the same condition that you received it. It must also be in the original packaging.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-money-bill-wave fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Refunds</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            Once we receive your return and inspect the item, we will notify you of the status of your refund. If your return is approved, we will initiate a refund to your original method of payment. Please note that the refund amount will exclude any shipping charges incurred during the initial purchase.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-exchange-alt fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Exchanges</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            If you would like to exchange your item for a different size, color, or style, please contact our customer support team within <strong>14 days</strong> of receiving your order. We will provide you with further instructions on how to proceed with the exchange.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-ban fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Non-Returnable Items</h5>
                        <p class="text-muted mb-2" style="line-height: 1.8;">Certain items are non-returnable and non-refundable. These include:</p>
                        <ul class="text-muted mb-0" style="line-height: 2;">
                            <li>Gift cards</li>
                            <li>Downloadable software products</li>
                            <li>Personalized or custom-made items</li>
                            <li>Perishable goods</li>
                        </ul>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-tools fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Damaged or Defective Items</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            In the unfortunate event that your item arrives damaged or defective, please contact us immediately at <a href="mailto:info@cosmeticshop.lk" class="text-danger">info@cosmeticshop.lk</a> or call <strong>+94 71 607 7000</strong>. We will arrange for a replacement or issue a refund, depending on your preference and product availability.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-shipping-fast fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Return Shipping</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            You will be responsible for paying the shipping costs for returning your item unless the return is due to our error (e.g., wrong item shipped, defective product). In such cases, we will provide you with a prepaid shipping label.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-clock fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Processing Time</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            Refunds and exchanges will be processed within <strong>5–7 business days</strong> after we receive your returned item. Please note that it may take additional time for the refund to appear in your account, depending on your payment provider.
                        </p>
                    </div>

                    <div class="policy-section">
                        <div class="policy-icon"><i class="fas fa-headset fa-lg"></i></div>
                        <h5 class="font-weight-bold text-dark mb-2">Contact Us</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            If you have any questions or concerns regarding our refund policy, please contact our customer support team at <a href="{{ route('contact') }}" class="text-danger font-weight-bold">Contact Us</a>, email <a href="mailto:info@cosmeticshop.lk" class="text-danger">info@cosmeticshop.lk</a>, or call <strong>+94 71 607 7000</strong>. We are here to assist you and ensure your shopping experience with CosmeticShop.lk is enjoyable and hassle-free.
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
