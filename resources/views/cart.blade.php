@extends('layouts.app')

@section('title', 'Shopping Cart - PNK Uzairiez')

@section('content')
    <div id="cart-app" class="py-8">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-4xl font-bold text-center mb-12">Shopping Cart</h1>

            @if(count($cartItems) > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2">
                        <div class="space-y-6">
                            @foreach($cartItems as $item)
                                <div class="bg-white border border-gray-200 rounded-lg p-6 flex items-center gap-6">
                                    <img src="{{ $item['product']->image }}"
                                         alt="{{ $item['product']->name }}"
                                         class="w-24 h-24 object-cover rounded-lg"
                                         onerror="this.src='https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=400&fit=crop&crop=center'">

                                    <div class="flex-1">
                                        <h3 class="font-semibold text-lg mb-2">{{ $item['product']->name }}</h3>
                                        <p class="text-gray-600 text-sm mb-1">
                                            {{ $item['product']->category ? $item['product']->category->name : 'Uncategorized' }}
                                        </p>
                                        <p class="text-gray-600 text-sm mb-1">Size: {{ $item['size'] }}</p>
                                        <p class="text-gray-600 text-sm mb-2">Color: {{ $item['color'] }}</p>
                                        <p class="font-bold text-lg">${{ number_format($item['product']->price, 2) }}</p>
                                    </div>

                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center gap-2">
                                            <button @click="updateQuantity('{{ $item['cart_key'] }}', {{ $item['quantity'] - 1 }})"
                                                    :disabled="isUpdating"
                                                    class="bg-gray-200 text-gray-800 px-3 py-1 rounded hover:bg-gray-300 disabled:opacity-50">
                                                -
                                            </button>
                                            <span class="text-lg font-semibold px-4">{{ $item['quantity'] }}</span>
                                            <button @click="updateQuantity('{{ $item['cart_key'] }}', {{ $item['quantity'] + 1 }})"
                                                    :disabled="isUpdating"
                                                    class="bg-gray-200 text-gray-800 px-3 py-1 rounded hover:bg-gray-300 disabled:opacity-50">
                                                +
                                            </button>
                                        </div>

                                        <button @click="removeItem('{{ $item['cart_key'] }}')"
                                                :disabled="isRemoving"
                                                class="text-red-500 hover:text-red-700 ml-4 disabled:opacity-50">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>

                                    <div class="text-right">
                                        <p class="font-bold text-lg">
                                            ${{ number_format($item['subtotal'], 2) }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 sticky top-24">
                            <h3 class="text-xl font-bold mb-6">Order Summary</h3>

                            <div class="space-y-4 mb-6">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span class="font-semibold">${{ number_format($total, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Shipping</span>
                                    <span class="font-semibold text-green-600">Free</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tax</span>
                                    <span class="font-semibold">${{ number_format($total * 0.1, 2) }}</span>
                                </div>
                                <hr class="border-gray-300">
                                <div class="flex justify-between text-lg">
                                    <span class="font-bold">Total</span>
                                    <span class="font-bold">${{ number_format($total * 1.1, 2) }}</span>
                                </div>
                            </div>

                            @auth
                                <a href="{{ route('checkout') }}"
                                   class="w-full bg-black text-white font-semibold py-4 rounded-lg hover:bg-gray-800 transition-colors block text-center">
                                    PROCEED TO CHECKOUT
                                </a>
                            @else
                                <a href="{{ route('login') }}"
                                   class="w-full bg-black text-white font-semibold py-4 rounded-lg hover:bg-gray-800 transition-colors block text-center">
                                    LOGIN TO CHECKOUT
                                </a>
                            @endauth

                            <a href="{{ route('shop') }}"
                               class="w-full border border-gray-300 text-gray-700 font-semibold py-3 rounded-lg hover:bg-gray-50 transition-colors block text-center mt-4">
                                CONTINUE SHOPPING
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart -->
                <div class="text-center py-20">
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-12 max-w-md mx-auto">
                        <i class="fas fa-shopping-bag text-6xl text-gray-400 mb-6"></i>
                        <h2 class="text-2xl font-bold text-gray-600 mb-4">Your cart is empty</h2>
                        <p class="text-gray-500 mb-8">Looks like you haven't added any items to your cart yet.</p>
                        <a href="{{ route('shop') }}"
                           class="bg-black text-white font-semibold py-3 px-8 rounded-lg hover:bg-gray-800 transition-colors">
                            START SHOPPING
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    isUpdating: false,
                    isRemoving: false
                }
            },
            methods: {
                async updateQuantity(cartKey, newQuantity) {
                    if (newQuantity < 1 || this.isUpdating) return;

                    this.isUpdating = true;

                    try {
                        const response = await axios.post('/cart/update', {
                            cart_key: cartKey,
                            quantity: newQuantity
                        });

                        if (response.data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: response.data.message,
                                timer: 1500,
                                showConfirmButton: false
                            });

                            // Update cart count in parent
                            if (this.$root.updateCartCount) {
                                this.$root.updateCartCount();
                            }

                            // Reload the page to show updated cart
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Update Failed',
                                text: response.data.message
                            });
                        }
                    } catch (error) {
                        console.error('Error updating cart:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Update Failed',
                            text: 'Failed to update cart. Please try again.'
                        });
                    } finally {
                        this.isUpdating = false;
                    }
                },

                async removeItem(cartKey) {
                    if (this.isRemoving) return;

                    const result = await Swal.fire({
                        title: 'Remove Item?',
                        text: 'Are you sure you want to remove this item from your cart?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#000000',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Yes, remove it!'
                    });

                    if (result.isConfirmed) {
                        this.isRemoving = true;

                        try {
                            const response = await axios.delete(`/cart/remove/${cartKey}`);

                            if (response.data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Removed!',
                                    text: response.data.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                // Update cart count in parent
                                if (this.$root.updateCartCount) {
                                    this.$root.updateCartCount();
                                }

                                // Reload the page to show updated cart
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1500);
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Remove Failed',
                                    text: response.data.message
                                });
                            }
                        } catch (error) {
                            console.error('Error removing item:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Remove Failed',
                                text: 'Failed to remove item. Please try again.'
                            });
                        } finally {
                            this.isRemoving = false;
                        }
                    }
                }
            }
        }).mount('#cart-app');
    </script>
@endsection
