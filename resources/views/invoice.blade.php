@extends('layouts.app')

@section('title', 'Invoice - PNK Uzairiez')

@section('content')
<div class="py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="glass-effect rounded-lg p-8">
            <!-- Header -->
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="font-cyber text-3xl font-bold gradient-text">PNK UZAIRIEZ</h1>
                    <p class="text-gray-400">Y2K Fashion Store</p>
                </div>
                <div class="text-right">
                    <h2 class="font-cyber text-2xl font-bold text-cyber-pink">INVOICE</h2>
                    <p class="text-gray-400">Order #{{ $order->order_number }}</p>
                    <p class="text-gray-400">{{ $order->created_at->format('M d, Y') }}</p>
                </div>
            </div>
            
            <!-- Customer Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <h3 class="font-semibold text-cyber-cyan mb-3">BILL TO:</h3>
                    <div class="text-gray-300">
                        <p class="font-semibold">{{ $order->customer_name }}</p>
                        <p>{{ $order->customer_email }}</p>
                        <p>{{ $order->customer_phone }}</p>
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold text-cyber-cyan mb-3">SHIP TO:</h3>
                    <div class="text-gray-300">
                        <p>{{ $order->shipping_address }}</p>
                        <p>{{ $order->city }}, {{ $order->postal_code }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Order Items -->
            <div class="mb-8">
                <h3 class="font-semibold text-cyber-cyan mb-4">ORDER ITEMS:</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-700">
                                <th class="text-left py-3 text-cyber-pink">Item</th>
                                <th class="text-center py-3 text-cyber-pink">Qty</th>
                                <th class="text-right py-3 text-cyber-pink">Price</th>
                                <th class="text-right py-3 text-cyber-pink">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr class="border-b border-gray-800">
                                <td class="py-4">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" 
                                             class="w-12 h-12 object-cover rounded">
                                        <div>
                                            <p class="font-semibold text-white">{{ $item->product->name }}</p>
                                            <p class="text-gray-400 text-sm">{{ $item->product->category->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center py-4">{{ $item->quantity }}</td>
                                <td class="text-right py-4">${{ number_format($item->price, 2) }}</td>
                                <td class="text-right py-4 font-semibold">${{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Totals -->
            <div class="flex justify-end">
                <div class="w-64">
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Subtotal:</span>
                            <span>${{ number_format($order->total_amount / 1.1, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Tax (10%):</span>
                            <span>${{ number_format($order->total_amount * 0.1 / 1.1, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Shipping:</span>
                            <span class="text-neon-green">Free</span>
                        </div>
                        <hr class="border-gray-700">
                        <div class="flex justify-between text-xl font-bold">
                            <span class="text-cyber-cyan">Total:</span>
                            <span class="text-cyber-yellow">${{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Status -->
            <div class="mt-8 p-4 bg-gray-900 rounded-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="font-semibold text-cyber-pink">Order Status</h4>
                        <p class="text-gray-400">Your order is currently being processed</p>
                    </div>
                    <span class="bg-cyber-yellow text-black px-4 py-2 rounded-full font-bold uppercase">
                        {{ $order->status }}
                    </span>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="mt-8 flex gap-4 justify-center">
                <button onclick="window.print()" 
                        class="bg-cyber-pink text-black font-bold py-3 px-6 rounded-lg hover:bg-cyber-purple transition-colors">
                    <i class="fas fa-print mr-2"></i>Print Invoice
                </button>
                <a href="{{ route('profile.orders') }}" 
                   class="border border-cyber-cyan text-cyber-cyan font-bold py-3 px-6 rounded-lg hover:bg-cyber-cyan hover:text-black transition-colors">
                    <i class="fas fa-list mr-2"></i>View All Orders
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body { background: white !important; color: black !important; }
        .glass-effect { background: white !important; }
        .gradient-text { color: #ff00ff !important; }
        .text-cyber-pink { color: #ff00ff !important; }
        .text-cyber-cyan { color: #00ffff !important; }
        .text-cyber-yellow { color: #ffff00 !important; }
        .bg-cyber-pink { background: #ff00ff !important; }
        .bg-cyber-yellow { background: #ffff00 !important; }
        button, .border { display: none !important; }
    }
</style>
@endsection
