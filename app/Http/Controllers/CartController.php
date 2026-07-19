<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\PaymentSetting;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\ShippingDistrict;
use App\Models\ShippingRate;
use App\Services\TextLkSmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class CartController extends Controller
{
    private function getProductsBySlug(): array
    {
        if (Product::where('is_active', true)->exists()) {
            return Product::where('is_active', true)->get()->keyBy('slug')->all();
        }
        return $this->getProductsFromImages();
    }

    private function getProductsFromImages(): array
    {
        $productDir = public_path('images/product');
        $categories = ['Fragrance', 'Colour Cosmetics', 'Sun Protection', 'Face Care', 'Body Care', 'Hair Care'];
        $out = [];
        if (!is_dir($productDir)) {
            return $out;
        }
        foreach (scandir($productDir) as $file) {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                continue;
            }
            $rawName = pathinfo($file, PATHINFO_FILENAME);
            $name = str_replace(['-', '_'], ' ', $rawName);
            $slug = strtolower(str_replace([' ', '.'], '-', $rawName));
            srand(crc32($file));
            $price = rand(500, 8500);
            srand();
            $out[$slug] = (object) [
                'name' => $name,
                'slug' => $slug,
                'image' => 'images/product/' . $file,
                'price' => (float) $price,
                'id' => null,
                'free_shipping' => false,
                'follow_shipping_rules' => true,
            ];
        }
        return $out;
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        $allProducts = $this->getProductsBySlug();
        $cartItems = [];
        $total = 0;

        foreach ($cart as $cartKey => $qty) {
            $slug = $cartKey;
            $variationId = null;
            if (strpos($cartKey, '|') !== false) {
                [$slug, $variationId] = explode('|', $cartKey, 2);
                $variationId = (int) $variationId;
            }
            $product = $allProducts[$slug] ?? null;
            if (!$product) continue;
            $price = (float) $product->price;
            $image = is_object($product) ? ($product->image_url ?? $product->image ?? 'images/placeholder.png') : ($product->image ?? 'images/placeholder.png');
            if ($variationId && is_object($product)) {
                $variation = ProductVariation::where('product_id', $product->id)->find($variationId);
                if ($variation) {
                    $price = (float) $variation->price;
                }
            }
            $cartItems[] = [
                'name' => is_object($product) ? $product->name : $product->name,
                'slug' => $slug,
                'cart_key' => $cartKey,
                'image' => $image,
                'price' => $price,
                'qty' => $qty,
                'subtotal' => $price * $qty,
            ];
            $total += $price * $qty;
        }

        return view('cart', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $slug = $request->input('slug');
        $qty = (int) $request->input('qty', 1);
        $variationId = $request->input('variation_id') ? (int) $request->input('variation_id') : null;

        $products = $this->getProductsBySlug();
        $product = $products[$slug] ?? null;
        if (!$product) {
            return redirect()->route('shop')->with('error', 'Product not found.');
        }

        $cartKey = $slug;
        $price = (float) $product->price;
        $stock = null;

        if ($variationId && is_object($product)) {
            $variation = ProductVariation::where('product_id', $product->id)->find($variationId);
            if (!$variation) {
                return redirect()->back()->with('error', 'Invalid variation.');
            }
            $stock = (int) $variation->stock;
            $price = (float) $variation->price;
            $cartKey = $slug . '|' . $variationId;
        } elseif (is_object($product)) {
            $stock = (int) ($product->stock ?? 0);
        }

        if ($stock !== null && $stock <= 0) {
            return redirect()->back()->with('error', 'This product is out of stock.');
        }

        $cart = session()->get('cart', []);
        $cart[$cartKey] = ($cart[$cartKey] ?? 0) + $qty;
        session()->put('cart', $cart);

        if ($request->input('buy_now')) {
            return redirect()->route('checkout');
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request)
    {
        $cartKey = $request->input('cart_key') ?: $request->input('slug');
        $qty = (int) $request->input('qty', 1);

        $cart = session()->get('cart', []);
        if ($qty > 0) {
            $cart[$cartKey] = $qty;
        } else {
            unset($cart[$cartKey]);
        }
        session()->put('cart', $cart);

        return redirect()->route('cart');
    }

    public function remove(Request $request)
    {
        $cartKey = $request->input('cart_key') ?: $request->input('slug');
        $cart = session()->get('cart', []);
        unset($cart[$cartKey]);
        session()->put('cart', $cart);

        return redirect()->route('cart')->with('success', 'Product removed from cart.');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        $products = $this->getProductsBySlug();
        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $cartKey => $qty) {
            $slug = $cartKey;
            $variationId = null;
            if (strpos($cartKey, '|') !== false) {
                [$slug, $variationId] = explode('|', $cartKey, 2);
                $variationId = (int) $variationId;
            }
            $product = $products[$slug] ?? null;
            if (!$product) continue;
            $price = (float) $product->price;
            if ($variationId && is_object($product)) {
                $variation = ProductVariation::where('product_id', $product->id)->find($variationId);
                if ($variation) {
                    $price = (float) $variation->price;
                }
            }
            $freeShipping = is_object($product) && isset($product->free_shipping) ? (bool) $product->free_shipping : false;
            $followRules = is_object($product) && isset($product->follow_shipping_rules) ? (bool) $product->follow_shipping_rules : true;
            $cartItems[] = [
                'name' => is_object($product) ? $product->name : $product->name,
                'slug' => $slug,
                'cart_key' => $cartKey,
                'variation_id' => $variationId,
                'image' => is_object($product) ? ($product->image_url ?? $product->image ?? 'images/placeholder.png') : ($product->image ?? 'images/placeholder.png'),
                'price' => $price,
                'qty' => $qty,
                'subtotal' => $price * $qty,
                'free_shipping' => $freeShipping,
                'follow_shipping_rules' => $followRules,
            ];
            $subtotal += $price * $qty;
        }

        $districts = ShippingDistrict::listForCheckout();
        $selectedDistrict = $request->input('district', $districts->first()?->name);
        $shippingCost = $this->calculateShippingForCart($cartItems, $selectedDistrict);
        $total = $subtotal + $shippingCost;
        $shipping = $shippingCost;
        $paymentMethods = PaymentMethod::activeForCheckout();
        if ($paymentMethods->isEmpty()) {
            return redirect()->route('cart')->with('error', 'No payment method is available. Please contact us.');
        }
        $bankConfig = PaymentSetting::getBankConfig();

        return view('checkout', compact('cartItems', 'subtotal', 'shipping', 'total', 'paymentMethods', 'bankConfig', 'districts', 'selectedDistrict'));
    }

    private function calculateShippingForCart(array $cartItems, ?string $districtName): float
    {
        $allFreeShipping = true;
        $anyFollowRules = false;
        foreach ($cartItems as $item) {
            if (!($item['free_shipping'] ?? false)) {
                $allFreeShipping = false;
            }
            if ($item['follow_shipping_rules'] ?? true) {
                $anyFollowRules = true;
            }
        }
        if ($allFreeShipping || !$anyFollowRules) {
            return 0;
        }
        return ShippingDistrict::priceForDistrict($districtName);
    }

    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);
        $products = $this->getProductsBySlug();
        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $cartKey => $qty) {
            $slug = $cartKey;
            $variationId = null;
            if (strpos($cartKey, '|') !== false) {
                [$slug, $variationId] = explode('|', $cartKey, 2);
                $variationId = (int) $variationId;
            }
            $product = $products[$slug] ?? null;
            if (!$product) continue;
            $price = is_object($product) ? (float) $product->price : (float) ($product->price ?? $product['price'] ?? 0);
            if ($variationId && is_object($product)) {
                $variation = ProductVariation::where('product_id', $product->id)->find($variationId);
                if ($variation) {
                    $price = (float) $variation->price;
                }
            }
            $cartItems[] = [
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $price * $qty,
            ];
            $subtotal += $price * $qty;
        }

        if (empty($cartItems)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $paymentMethod = $request->input('payment_method', 'cod');
        $activeCodes = PaymentMethod::activeForCheckout()->pluck('code')->all();
        if (!in_array($paymentMethod, $activeCodes, true)) {
            return redirect()->route('checkout')->with('error', 'Selected payment method is not available.');
        }

        $districtNames = ShippingDistrict::listForCheckout()->pluck('name')->all();
        $rules = [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:50',
            'shipping_address' => 'required|string',
            'district' => 'required|string|in:' . implode(',', $districtNames),
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'nullable|string|max:50',
        ];
        if ($paymentMethod === 'bank') {
            $rules['upload_later'] = 'nullable|in:1';
            $rules['deposit_slip'] = 'nullable|file|image|max:5120'; // 5MB
        }
        $validated = $request->validate($rules);

        $shippingCost = $this->calculateShippingForCart($cartItems, $validated['district']);

        $total = $subtotal + $shippingCost;

        $depositSlipPath = null;
        if ($paymentMethod === 'bank' && $request->hasFile('deposit_slip')) {
            $depositSlipPath = $request->file('deposit_slip')->store('deposit-slips', 'public');
        }

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => auth()->id(),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'city' => $validated['city'] ?? null,
            'district' => $validated['district'],
            'postal_code' => $validated['postal_code'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total' => $total,
            'status' => Order::STATUS_PENDING,
            'payment_method' => $paymentMethod,
            'payment_status' => 'pending',
            'deposit_slip_path' => $depositSlipPath,
        ]);

        foreach ($cartItems as $item) {
            $p = $item['product'];
            $productId = is_object($p) && isset($p->id) ? $p->id : null;
            $name = is_object($p) ? $p->name : $p['name'];
            $slug = is_object($p) ? $p->slug : $p['slug'];
            $price = is_object($p) ? (float) $p->price : (float) $p['price'];
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'product_name' => $name,
                'product_slug' => $slug,
                'price' => $price,
                'quantity' => $item['qty'],
                'total' => $item['subtotal'],
            ]);
        }

        session()->forget('cart');

        $order->load('items');

        // Card payment: redirect to PayHere; email/SMS sent after payment success (notify callback)
        if ($paymentMethod === 'card') {
            return redirect()->route('checkout.payhere.redirect', $order);
        }

        // COD / Bank: send confirmation email and SMS now, then show order confirmation page
        try {
            Mail::to($order->customer_email)->send(new OrderConfirmationMail($order));
        } catch (\Throwable $e) {
            Log::error('Order confirmation email failed: ' . $e->getMessage());
        }

        $smsService = app(TextLkSmsService::class);
        if ($smsService->isEnabled() && !empty($order->customer_phone)) {
            $smsMessage = "Your order #{$order->order_number} has been confirmed. Total: Rs " . number_format($order->total, 0) . ". Thank you - CosmeticShop.lk";
            $smsService->send($order->customer_phone, $smsMessage);
        }

        return redirect()->route('order.confirmation', $order->order_number)->with('success', 'Order placed successfully!');
    }
}
