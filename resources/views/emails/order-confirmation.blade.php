<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #E60023; color: #fff; padding: 15px 20px; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #eee; border-top: none; }
        .order-box { background: #fff; padding: 15px; margin: 15px 0; border-radius: 6px; border-left: 4px solid #E60023; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { padding: 8px 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f5f5f5; }
        .total { font-size: 1.2em; font-weight: bold; color: #E60023; }
        .footer { margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee; font-size: 0.9em; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin: 0;">Order Confirmation</h2>
        <p style="margin: 5px 0 0 0; opacity: 0.9;">{{ config('app.name') }}</p>
    </div>
    <div class="content">
        <p>Hi {{ $order->customer_name }},</p>
        <p>Thank you for your order. We have received it and will process it shortly.</p>

        <div class="order-box">
            <strong>Order Number:</strong> {{ $order->order_number }}<br>
            <strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}
        </div>

        <p><strong>Shipping to:</strong></p>
        <p>
            {{ $order->customer_name }}<br>
            {{ $order->customer_email }}<br>
            {{ $order->customer_phone }}<br>
            {{ $order->shipping_address }}@if($order->district), {{ $order->district }}@endif @if($order->city), {{ $order->city }}@endif @if($order->postal_code) {{ $order->postal_code }}@endif
        </p>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rs {{ number_format($item->price, 2) }}</td>
                    <td>Rs {{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p>
            <strong>Subtotal:</strong> Rs {{ number_format($order->subtotal, 2) }}<br>
            <strong>Shipping:</strong> Rs {{ number_format($order->shipping_cost, 2) }}<br>
            <span class="total">Total: Rs {{ number_format($order->total, 2) }}</span>
        </p>

        @if($order->notes)
            <p><strong>Your notes:</strong> {{ $order->notes }}</p>
        @endif

        <div class="footer">
            <p>If you have any questions, please contact us.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
