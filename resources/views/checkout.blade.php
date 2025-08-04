@extends('layouts.app')

@section('title', 'Checkout - PNK Uzairiez')

@section('content')
<div id="checkout-app" class="py-8">
    <div class="container mx-auto px-4">
        <h1 class="font-cyber text-4xl font-bold gradient-text text-center mb-12">CYBER CHECKOUT</h1>
        
        <form method="POST" action="{{ route('checkout.process') }}">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Shipping Information -->
                <div>
                    <div class="glass-effect rounded-lg p-8">
                        <h2 class="font-cyber text-2xl font-bold text-cyber-pink mb-6">SHIPPING INFO</h2>
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-cyber-cyan font-semibold mb-2">Full Name</label>
                                <input type="text" name="name" required
                                       class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-cyber-pink focus:outline-none">
                            </div>
                            
                            <div>
                                <label class="block text-cyber-cyan font-semibold mb-2">Email</label>
                                <input type="email" name="email" required
                                       class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-cyber-pink focus:outline-none">
                            </div>
                            
                            <div>
                                <label class="block text-cyber-cyan font-semibold mb-2">Phone</label>
                                <input type="tel" name="phone" required
                                       class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-cyber-pink focus:outline-none">
                            </div>
                            
                            <div>
                                <label class="block text-cyber-cyan font-semibold mb-2">Address</label>
                                <textarea name="address" rows="3" required
                                          class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-cyber-pink focus:outline-none"></textarea>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-cyber-cyan font-semibold mb-2">City</label>
                                    <input type="text" name="city" required
                                           class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-cyber-pink focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-cyber-cyan font-semibold mb-2">Postal Code</label>
                                    <input type="text" name="postal_code" required
                                           class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-cyber-pink focus:outline-none">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="glass-effect rounded-lg p-8 mt-8">
                        <h2 class="font-cyber text-2xl font-bold text-cyber-pink mb-6">PAYMENT METHOD</h2>
                        
                        <div class="space-y-4">
                            <label class="flex items-center p-4 border border-gray-700 rounded-lg cursor-pointer hover:border-cyber-pink">
                                <input type="radio" name="payment_method" value="credit_card" checked class="mr-3">
                                <i class="fas fa-credit-card text-cyber-cyan mr-3"></i>
                                <span>Credit Card</span>
                            </label>
                            
                            <label class="flex items-center p-4 border border-gray-700 rounded-lg cursor-pointer hover:border-cyber-pink">
                                <input type="radio" name="payment_method" value="paypal" class="mr-3">
                                <i class="fab fa-paypal text-cyber-yellow mr-3"></i>
                                <span>PayPal</span>
                            </label>
                            
                            <label class="flex items-center p-4 border border-gray-700 rounded-lg cursor-pointer hover:border-cyber-pink">
                                <input type="radio" name="payment_method" value="crypto" class="mr-3">
                                <i class="fab fa-bitcoin text-cyber-pink mr-3"></i>
                                <span>Cryptocurrency</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div>
                    <div class="glass-effect rounded-lg p-8 sticky top-24">
                        <h2 class="font-cyber text-2xl font-bold text-cyber-pink mb-6">ORDER SUMMARY</h2>
                        
                        <div class="space-y-4 mb-6">
                            @foreach($cartItems as $item)
                            <div class="flex items-center gap-4 py-3 border-b border-gray-700">
                                <img src="{{ $item['product']->image }}" alt="{{ $item['product']->name }}" 
                                     class="w-16 h-16 object-cover rounded-lg">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-cyber-cyan">{{ $item['product']->name }}</h4>
                                    <p class="text-gray-400 text-sm">Qty: {{ $item['quantity'] }}</p>
                                </div>
                                <span class="font-cyber font-bold text-cyber-yellow">
                                    ${{ number_format($item['subtotal'], 2) }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Subtotal</span>
                                <span class="font-semibold">${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Shipping</span>
                                <span class="font-semibold text-neon-green">Free</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Tax</span>
                                <span class="font-semibold">${{ number_format($total * 0.1, 2) }}</span>
                            </div>
                            <hr class="border-gray-700">
                            <div class="flex justify-between text-xl">
                                <span class="font-cyber font-bold text-cyber-cyan">Total</span>
                                <span class="font-cyber font-bold text-cyber-yellow">${{ number_format($total * 1.1, 2) }}</span>
                            </div>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-cyber-pink text-black font-bold py-4 rounded-lg hover:bg-cyber-purple transition-colors neon-glow">
                            COMPLETE ORDER
                        </button>
                        
                        <div class="mt-6 text-center text-gray-400 text-sm">
                            <i class="fas fa-lock mr-2"></i>
                            Your payment information is secure and encrypted
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const { createApp } = Vue;
    
    createApp({
        data() {
            return {
                paymentMethod: 'credit_card'
            }
        }
    }).mount('#checkout-app');
</script>
@endsection
