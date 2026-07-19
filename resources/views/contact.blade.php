@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="contact-hero position-relative overflow-hidden text-white py-5" style="background: linear-gradient(135deg, #E60023 0%, #b8001a 40%, #1a1a2e 100%);">
    <div class="container-fluid px-5 position-relative" style="z-index: 2;">
        <div class="row align-items-center py-4">
            <div class="col-lg-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-3">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Contact Us</li>
                    </ol>
                </nav>
                <h2 class="font-weight-bold mb-3" style="font-size: 2.5rem;">Get in Touch <span style="color: #ffcdd2;">With Us</span></h2>
                <p class="text-white-50 mb-0" style="font-size: 1.1rem; line-height: 1.8;">
                    We'd love to hear from you! Whether you have a question about our products, 
                    pricing, or anything else — our team is ready to help.
                </p>
            </div>
            <div class="col-lg-6 text-right d-none d-lg-block">
                <i class="fas fa-headset" style="font-size: 8rem; opacity: 0.15;"></i>
            </div>
        </div>
    </div>
    <!-- Decorative shapes -->
    <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -80px; left: 10%; width: 300px; height: 300px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
</div>

<!-- Floating Contact Cards -->
<div class="container-fluid px-5" style="margin-top: -40px; position: relative; z-index: 3;">
    <div class="row">
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="contact-card card border-0 shadow-lg text-center h-100" style="border-radius: 16px;">
                <div class="card-body py-4 px-4">
                    <div class="contact-icon-circle mx-auto mb-3">
                        <i class="fas fa-map-marker-alt fa-2x text-danger"></i>
                    </div>
                    <h6 class="font-weight-bold mb-2">Visit Our Store</h6>
                    <p class="text-muted mb-1" style="font-size: 0.9rem;">167, Horana Road</p>
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">Kottawa, Sri Lanka</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="contact-card card border-0 shadow-lg text-center h-100" style="border-radius: 16px;">
                <div class="card-body py-4 px-4">
                    <div class="contact-icon-circle mx-auto mb-3">
                        <i class="fas fa-phone-alt fa-2x text-danger"></i>
                    </div>
                    <h6 class="font-weight-bold mb-2">Call Us Anytime</h6>
                    <p class="text-muted mb-1" style="font-size: 0.9rem;">+94 71 607 7000</p>
                    <p class="text-muted mb-0 small"><i class="far fa-clock mr-1"></i>Mon - Sat: 9AM - 6PM</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="contact-card card border-0 shadow-lg text-center h-100" style="border-radius: 16px;">
                <div class="card-body py-4 px-4">
                    <div class="contact-icon-circle mx-auto mb-3">
                        <i class="fas fa-envelope fa-2x text-danger"></i>
                    </div>
                    <h6 class="font-weight-bold mb-2">Email Us</h6>
                    <p class="text-muted mb-1" style="font-size: 0.9rem;">info@cosmeticshop.lk</p>
                    <p class="text-muted mb-0 small"><i class="fas fa-reply mr-1"></i>We reply within 24 hours</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container-fluid px-5 mt-3">
    <div class="row">
        <!-- Contact Form -->
        <div class="col-lg-7 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                <div class="card-body p-0">
                    <!-- Form Header -->
                    <div class="px-4 pt-4 pb-3" style="background: linear-gradient(135deg, #fff5f5, #ffffff);">
                        <div class="d-flex align-items-center">
                            <div class="mr-3" style="width: 50px; height: 50px; background: var(--primary-color); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-paper-plane text-white fa-lg"></i>
                            </div>
                            <div>
                                <h5 class="font-weight-bold mb-0">Send Us a Message</h5>
                                <p class="text-muted small mb-0">Fill in the form below and we'll get back to you</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="small font-weight-bold text-muted">FULL NAME</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0"><i class="fas fa-user text-danger"></i></span>
                                        </div>
                                        <input type="text" name="name" class="form-control border-left-0 bg-light @error('name') is-invalid @enderror" placeholder="John Doe" value="{{ old('name') }}" required>
                                    </div>
                                    @error('name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="small font-weight-bold text-muted">EMAIL ADDRESS</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0"><i class="fas fa-envelope text-danger"></i></span>
                                        </div>
                                        <input type="email" name="email" class="form-control border-left-0 bg-light @error('email') is-invalid @enderror" placeholder="john@example.com" value="{{ old('email') }}" required>
                                    </div>
                                    @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="small font-weight-bold text-muted">PHONE NUMBER</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0"><i class="fas fa-phone text-danger"></i></span>
                                        </div>
                                        <input type="tel" name="phone" class="form-control border-left-0 bg-light" placeholder="+94 7X XXX XXXX" value="{{ old('phone') }}">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="small font-weight-bold text-muted">SUBJECT</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0"><i class="fas fa-tag text-danger"></i></span>
                                        </div>
                                        <select name="subject" class="form-control border-left-0 bg-light @error('subject') is-invalid @enderror" required>
                                            <option value="General Inquiry" {{ old('subject') == 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                                            <option value="Product Question" {{ old('subject') == 'Product Question' ? 'selected' : '' }}>Product Question</option>
                                            <option value="Order Issue" {{ old('subject') == 'Order Issue' ? 'selected' : '' }}>Order Issue</option>
                                            <option value="Returns & Refunds" {{ old('subject') == 'Returns & Refunds' ? 'selected' : '' }}>Returns & Refunds</option>
                                            <option value="Partnership" {{ old('subject') == 'Partnership' ? 'selected' : '' }}>Partnership</option>
                                        </select>
                                    </div>
                                    @error('subject') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="small font-weight-bold text-muted">YOUR MESSAGE</label>
                                <textarea name="message" class="form-control bg-light @error('message') is-invalid @enderror" rows="5" placeholder="Tell us how we can help you..." required style="resize: none;">{{ old('message') }}</textarea>
                                @error('message') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <button type="submit" class="btn btn-danger btn-lg rounded-pill px-5 font-weight-bold shadow-sm" style="transition: all 0.3s ease;">
                                <i class="fas fa-paper-plane mr-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-5 mb-4">
            <!-- Google Map -->
            <div class="card border-0 shadow-sm mb-4 overflow-hidden" style="border-radius: 16px;">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.5!2d79.9600!3d6.8400!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25a500e03b5af%3A0x7decbecc2e8c4c30!2sHorana%20Rd%2C%20Kottawa!5e0!3m2!1sen!2slk!4v1708000000000!5m2!1sen!2slk"
                    width="100%" 
                    height="280" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <!-- Business Hours -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3" style="width: 40px; height: 40px; background: #fff5f5; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-clock text-danger"></i>
                        </div>
                        <h6 class="font-weight-bold mb-0">Business Hours</h6>
                    </div>
                    <div class="d-flex justify-content-between py-2" style="border-bottom: 1px dashed #eee;">
                        <span class="text-muted">Monday - Friday</span>
                        <span class="font-weight-bold text-dark">9:00 AM - 6:00 PM</span>
                    </div>
                    <div class="d-flex justify-content-between py-2" style="border-bottom: 1px dashed #eee;">
                        <span class="text-muted">Saturday</span>
                        <span class="font-weight-bold text-dark">9:00 AM - 4:00 PM</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Sunday</span>
                        <span class="font-weight-bold text-danger">Closed</span>
                    </div>
                </div>
            </div>

            <!-- Connect With Us -->
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, #1a1a2e, #2d2d44);">
                <div class="card-body p-4 text-white">
                    <h6 class="font-weight-bold mb-2">Connect With Us</h6>
                    <p class="small mb-3" style="color: rgba(255,255,255,0.6);">Follow us for latest products & beauty tips!</p>
                    <div class="d-flex">
                        <a href="#" class="social-btn-modern mr-2" style="background: #1877F2;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-btn-modern mr-2" style="background: linear-gradient(135deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-btn-modern mr-2" style="background: #25D366;">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="social-btn-modern mr-2" style="background: #FF0000;">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="social-btn-modern" style="background: #000;">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
