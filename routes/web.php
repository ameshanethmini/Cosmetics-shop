<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\SmsCampaignController as AdminSmsCampaignController;
use App\Http\Controllers\Admin\ReportsController as AdminReportsController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\PaymentMethodsController as AdminPaymentMethodsController;
use App\Http\Controllers\Admin\AttributeController as AdminAttributeController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SpecialOffersController;
use App\Http\Controllers\PayHereController;
use App\Http\Controllers\OrderConfirmationController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
Route::post('/checkout/place', [CartController::class, 'placeOrder'])->name('checkout.place');
Route::get('/checkout/payhere/redirect/{order}', [PayHereController::class, 'redirectToPayHere'])->name('checkout.payhere.redirect');
Route::post('/checkout/payhere/notify', [PayHereController::class, 'notify'])->name('checkout.payhere.notify');
Route::get('/checkout/payhere/return', [PayHereController::class, 'return'])->name('checkout.payhere.return');
Route::get('/checkout/payhere/cancel', [PayHereController::class, 'cancel'])->name('checkout.payhere.cancel');

Route::get('/order-confirmation/{orderNumber}', [OrderConfirmationController::class, 'show'])->name('order.confirmation');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/special-offers', [SpecialOffersController::class, 'index'])->name('special-offers');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/refund-policy', function () {
    return view('refund-policy');
})->name('refund-policy');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');

Route::get('/terms-and-conditions', function () {
    return view('terms-and-conditions');
})->name('terms-and-conditions');

Route::get('/auctions', function () {
    return view('auctions');
})->name('auctions');

// Customer auth (Sign In / Register)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Customer account (dashboard, orders, payment history)
Route::middleware(['auth'])->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [AccountController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{order}', [AccountController::class, 'showOrder'])->name('orders.show');
    Route::post('/orders/{order}/upload-slip', [AccountController::class, 'uploadSlip'])->name('orders.uploadSlip');
});

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login']);
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('reports', [AdminReportsController::class, 'index'])->name('reports.index');
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::get('attributes', [AdminAttributeController::class, 'index'])->name('attributes.index');
        Route::post('attributes', [AdminAttributeController::class, 'store'])->name('attributes.store');
        Route::put('attributes/{attribute}', [AdminAttributeController::class, 'update'])->name('attributes.update');
        Route::delete('attributes/{attribute}', [AdminAttributeController::class, 'destroy'])->name('attributes.destroy');
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::post('orders/{order}/mark-paid', [AdminOrderController::class, 'markPaymentPaid'])->name('orders.markPaid');
        Route::get('customers', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::get('sms-campaign', [AdminSmsCampaignController::class, 'index'])->name('sms-campaign.index');
        Route::post('sms-campaign/send-one', [AdminSmsCampaignController::class, 'sendToOne'])->name('sms-campaign.send-one');
        Route::post('sms-campaign/send-customer', [AdminSmsCampaignController::class, 'sendToCustomer'])->name('sms-campaign.send-customer');
        Route::post('sms-campaign/send-all', [AdminSmsCampaignController::class, 'sendToAll'])->name('sms-campaign.send-all');
        Route::get('shipping', [ShippingController::class, 'index'])->name('shipping.index');
        Route::post('shipping/districts', [ShippingController::class, 'updateDistrictRates'])->name('shipping.districts.update');
        Route::post('shipping/zones', [ShippingController::class, 'storeZone'])->name('shipping.zones.store');
        Route::put('shipping/zones/{shippingZone}', [ShippingController::class, 'updateZone'])->name('shipping.zones.update');
        Route::delete('shipping/zones/{shippingZone}', [ShippingController::class, 'destroyZone'])->name('shipping.zones.destroy');
        Route::post('shipping/rates', [ShippingController::class, 'storeRate'])->name('shipping.rates.store');
        Route::put('shipping/rates/{shippingRate}', [ShippingController::class, 'updateRate'])->name('shipping.rates.update');
        Route::delete('shipping/rates/{shippingRate}', [ShippingController::class, 'destroyRate'])->name('shipping.rates.destroy');
        Route::get('settings', [AdminSettingsController::class, 'index'])->name('settings.index');
        Route::get('payment-methods', [AdminPaymentMethodsController::class, 'index'])->name('payment-methods.index');
        Route::get('payment-methods/card', [AdminPaymentMethodsController::class, 'configureCard'])->name('payment-methods.configureCard');
        Route::get('payment-methods/bank', [AdminPaymentMethodsController::class, 'configureBank'])->name('payment-methods.configureBank');
        Route::post('payment-methods/update-method', [AdminPaymentMethodsController::class, 'updateMethod'])->name('payment-methods.updateMethod');
        Route::post('payment-methods/update-card', [AdminPaymentMethodsController::class, 'updateCard'])->name('payment-methods.updateCard');
        Route::post('payment-methods/update-bank', [AdminPaymentMethodsController::class, 'updateBank'])->name('payment-methods.updateBank');
    });
});
