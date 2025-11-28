<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #000; color: #fff; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 20px; }
        .order-info { background: #fff; padding: 15px; margin: 15px 0; border-left: 4px solid #000; }
        .items-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .items-table th, .items-table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .items-table th { background: #f5f5f5; font-weight: bold; }
        .total { background: #000; color: #fff; padding: 15px; text-align: right; font-size: 18px; font-weight: bold; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <p>Order Invoice</p>
    </div>

    <div class="content">
        <h2>Thank you for your order!</h2>
        <p>Hi {{ $order->customer_name }},</p>
        <p>Your order has been confirmed and is being processed.</p>

        <div class="order-info">
            <strong>Order Number:</strong> {{ $order->order_number }}<br>
            <strong>Order Date:</strong> {{ $order->created_at->format('F d, Y h:i A') }}<br>
            <strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}<br>
            <strong>Payment Status:</strong> <span style="color: green;">{{ ucfirst($order->payment_status) }}</span>
        </div>

        <h3>Order Items</h3>
        <table class="items-table">
            <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
            </thead>
            <tbody>
            @foreach($order->orderItems as $item)
                <tr>
                    <td>
                        {{ $item->product->name }}<br>
                        <small>Size: {{ $item->size }}</small>
                    </td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->price, 2) }}</td>
                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="total">
            Total: ${{ number_format($order->total_amount, 2) }}
        </div>

        <h3>Shipping Address</h3>
        <div class="order-info">
            {{ $order->customer_name }}<br>
            {{ json_decode($order->shipping_address)->address }}<br>
            {{ $order->city }}, {{ $order->postal_code }}<br>
            {{ $order->customer_phone }}
        </div>
    </div>

    <div class="footer">
        <p>If you have any questions, please contact us at {{ config('mail.from.address') }}</p>
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</div>
</body>
</html>
