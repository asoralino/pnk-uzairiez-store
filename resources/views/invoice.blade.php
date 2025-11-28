@extends('layouts.app')

@section('title', 'Invoice - PNK Uzairiez')

@section('content')
    <div class="py-8">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="glass-effect rounded-lg p-8">
                <!-- Header -->
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h1 class="font-cyber text-3xl font-bold text-black">PNK UZAIRIEZ</h1>
                        <p class="text-gray-700 font-medium">Y2K Fashion Store</p>
                    </div>
                    <div class="text-right">
                        <h2 class="font-cyber text-2xl font-bold text-black">INVOICE</h2>
                        <p class="text-gray-700">Order #{{ $order->order_number }}</p>
                        <p class="text-gray-700">{{ $order->created_at->format('M d, Y') }}</p>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <h3 class="font-bold text-black mb-3">BILL TO:</h3>
                        <div class="text-gray-800">
                            <p class="font-semibold text-black">{{ $order->customer_name }}</p>
                            <p class="text-gray-700">{{ $order->customer_email }}</p>
                            <p class="text-gray-700">{{ $order->customer_phone }}</p>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-black mb-3">SHIP TO:</h3>
                        <div class="text-gray-800">
                            @php
                                $shippingAddress = json_decode($order->shipping_address);
                            @endphp
                            <p class="font-semibold text-black">{{ $shippingAddress->name ?? $order->customer_name }}</p>
                            <p class="text-gray-700">{{ $shippingAddress->address ?? '' }}</p>
                            <p class="text-gray-700">{{ $order->city }}, {{ $order->postal_code }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="mb-8">
                    <h3 class="font-bold text-black mb-4">ORDER ITEMS:</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                            <tr class="border-b-2 border-gray-300">
                                <th class="text-left py-3 text-black font-bold">Item</th>
                                <th class="text-center py-3 text-black font-bold">Qty</th>
                                <th class="text-right py-3 text-black font-bold">Price</th>
                                <th class="text-right py-3 text-black font-bold">Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($order->orderItems as $item)
                                <tr class="border-b border-gray-200">
                                    <td class="py-4">
                                        <div class="flex items-center gap-4">
                                            @php
                                                // Try to get primary image from product_images relationship
                                                $imageUrl = null;
                                                if ($item->product->primaryImage) {
                                                    $imageUrl = $item->product->primaryImage->full_image_url;
                                                } elseif ($item->product->images->first()) {
                                                    $imageUrl = $item->product->images->first()->full_image_url;
                                                } elseif ($item->product->image_url) {
                                                    $imageUrl = $item->product->image_url;
                                                }

                                                // Fallback image
                                                if (!$imageUrl) {
                                                    $imageUrl = 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=100&h=100&fit=crop';
                                                }
                                            @endphp
                                            <img src="{{ $imageUrl }}"
                                                 alt="{{ $item->product->name }}"
                                                 class="w-12 h-12 object-cover rounded border border-gray-300"
                                                 onerror="this.src='https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=100&h=100&fit=crop'">
                                            <div>
                                                <p class="font-semibold text-black">{{ $item->product->name }}</p>
                                                <p class="text-gray-600 text-sm">{{ $item->product->category->name ?? 'Bottoms' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center py-4 text-gray-900">{{ $item->quantity }}</td>
                                    <td class="text-right py-4 text-gray-900">${{ number_format($item->price, 2) }}</td>
                                    <td class="text-right py-4 font-bold text-black">
                                        ${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Totals -->
                <div class="flex justify-end">
                    <div class="w-64">
                        <div class="space-y-3 bg-gray-50 p-4 rounded-lg border border-gray-200">
                            @php
                                $subtotal = $order->total_amount / 1.01; // Remove 1% tax
                                $tax = $order->total_amount - $subtotal;
                            @endphp
                            <div class="flex justify-between">
                                <span class="text-gray-700 font-medium">Subtotal:</span>
                                <span class="text-gray-900 font-semibold">${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700 font-medium">Tax (1%):</span>
                                <span class="text-gray-900 font-semibold">${{ number_format($tax, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700 font-medium">Shipping:</span>
                                <span class="text-green-600 font-bold">Free</span>
                            </div>
                            <hr class="border-gray-300">
                            <div class="flex justify-between text-xl">
                                <span class="text-black font-bold">Total:</span>
                                <span class="text-black font-bold">${{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="mt-8 p-5 bg-gray-800 rounded-lg border border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-white text-lg">Order Status</h4>
                            <p class="text-gray-300 mt-1">
                                @if($order->status === 'processing')
                                    Your order is currently being processed
                                @elseif($order->status === 'completed')
                                    Your order has been completed
                                @elseif($order->status === 'shipped')
                                    Your order has been shipped
                                @else
                                    Your order status: {{ ucfirst($order->status) }}
                                @endif
                            </p>
                        </div>
                        <span class="bg-yellow-400 text-black px-5 py-2 rounded-full font-bold uppercase text-sm">
                            {{ $order->status }}
                        </span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-8 flex gap-4 justify-center">
                    <button onclick="window.print()"
                            class="bg-black text-white font-bold py-3 px-8 rounded-lg hover:bg-gray-800 transition-colors shadow-lg">
                        <i class="fas fa-print mr-2"></i>Print Invoice
                    </button>
                    <a href="{{ route('profile.orders') }}"
                       class="border-2 border-black text-black font-bold py-3 px-8 rounded-lg hover:bg-black hover:text-white transition-colors shadow-lg">
                        <i class="fas fa-list mr-2"></i>View All Orders
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Glass effect with better background */
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        @media print {
            body {
                background: white !important;
            }

            .glass-effect {
                background: white !important;
                box-shadow: none !important;
            }

            .text-black, .text-gray-900, .text-gray-800, .text-gray-700, h1, h2, h3, h4 {
                color: #000 !important;
            }

            .text-gray-600 {
                color: #444 !important;
            }

            .bg-gray-800 {
                background: #f5f5f5 !important;
                border: 2px solid #000 !important;
            }

            .bg-gray-50 {
                background: #fafafa !important;
                border: 1px solid #ddd !important;
            }

            .bg-yellow-400 {
                background: #ffdd00 !important;
                border: 1px solid #000 !important;
            }

            .text-white {
                color: #000 !important;
            }

            .text-gray-300 {
                color: #333 !important;
            }

            .border-gray-300, .border-gray-200, .border-gray-700 {
                border-color: #999 !important;
            }

            button, a {
                display: none !important;
            }

            table {
                border-collapse: collapse;
            }

            th, td {
                border: 1px solid #ddd !important;
            }
        }
    </style>
@endsection
