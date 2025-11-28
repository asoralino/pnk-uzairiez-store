@extends('layouts.app')

@section('title', 'Shopping Cart - PNK Uzairiez')

@section('content')
    <div id="cart-app" class="py-8">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-4xl font-bold text-center mb-12">Shopping Cart</h1>

            <div v-if="!isEmpty">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2">
                        <div class="space-y-6">
                            @foreach($cartItems as $item)
                                <div v-show="!removedItems.includes('{{ $item['cart_key'] }}')"
                                     class="bg-white border border-gray-200 rounded-lg p-6 flex items-center gap-6 transition-all duration-300"
                                     data-cart-key="{{ $item['cart_key'] }}"
                                     :class="{ 'opacity-50 scale-95': isRemoving && removingKey === '{{ $item['cart_key'] }}' }">
                                    <img
                                        src="{{ $item['product']->image }}"
                                        alt="{{ $item['product']->name }}"
                                        class="w-24 h-24 object-cover rounded-lg"
                                        onerror="this.src='https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=400&fit=crop&crop=center'"
                                    >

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
                                            <button
                                                @click="updateQuantity('{{ $item['cart_key'] }}', -1)"
                                                :disabled="isUpdating || quantities['{{ $item['cart_key'] }}'] <= 1"
                                                class="bg-gray-200 text-gray-800 px-3 py-1 rounded hover:bg-gray-300 disabled:opacity-50 transition-all"
                                            >
                                                -
                                            </button>
                                            <span class="text-lg font-semibold px-4" v-text="quantities['{{ $item['cart_key'] }}']"></span>
                                            <button
                                                @click="updateQuantity('{{ $item['cart_key'] }}', 1)"
                                                :disabled="isUpdating"
                                                class="bg-gray-200 text-gray-800 px-3 py-1 rounded hover:bg-gray-300 disabled:opacity-50 transition-all"
                                            >
                                                +
                                            </button>
                                        </div>
                                        <button
                                            @click="removeItem('{{ $item['cart_key'] }}')"
                                            :disabled="isRemoving"
                                            class="text-red-500 hover:text-red-700 ml-4 disabled:opacity-50 transition-colors"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>

                                    <div class="text-right">
                                        <p class="font-bold text-lg">
                                            $<span v-text="subtotals['{{ $item['cart_key'] }}']"></span>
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
                                    <span class="font-semibold">$<span v-text="orderSummary.subtotal"></span></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Shipping</span>
                                    <span class="font-semibold text-green-600">Free</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tax (1%)</span>
                                    <span class="font-semibold">$<span v-text="orderSummary.tax"></span></span>
                                </div>
                                <hr class="border-gray-300">
                                <div class="flex justify-between text-lg">
                                    <span class="font-bold">Total</span>
                                    <span class="font-bold">$<span v-text="orderSummary.total"></span></span>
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



                            <a href="{{ route('shop') }}" class="w-full border border-gray-300 text-gray-700 font-semibold py-3 rounded-lg hover:bg-gray-50 transition-colors block text-center mt-4">
                                CONTINUE SHOPPING
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty Cart -->
            <div v-else class="text-center py-20">
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-12 max-w-md mx-auto">
                    <i class="fas fa-shopping-bag text-6xl text-gray-400 mb-6"></i>
                    <h2 class="text-2xl font-bold text-gray-600 mb-4">Your cart is empty</h2>
                    <p class="text-gray-500 mb-8">Looks like you haven't added any items to your cart yet.</p>
                    <a href="{{ route('shop') }}" class="bg-black text-white font-semibold py-3 px-8 rounded-lg hover:bg-gray-800 transition-colors">
                        START SHOPPING
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(count($cartItems) > 0)
        <script>
            const { createApp } = Vue;

            createApp({
                data() {
                    return {
                        isUpdating: false,
                        isRemoving: false,
                        removingKey: null,
                        isEmpty: false,
                        removedItems: [],
                        quantities: {
                            @foreach($cartItems as $item)
                            '{{ $item['cart_key'] }}': {{ $item['quantity'] }},
                            @endforeach
                        },
                        subtotals: {
                            @foreach($cartItems as $item)
                            '{{ $item['cart_key'] }}': '{{ number_format($item['subtotal'], 2) }}',
                            @endforeach
                        },
                        orderSummary: {
                            subtotal: '{{ number_format($total, 2) }}',
                            tax: '{{ number_format($total * 0.01, 2) }}',
                            total: '{{ number_format($total * 1.01, 2) }}'
                        }
                    }
                },
                methods: {
                    async updateQuantity(cartKey, change) {
                        const newQuantity = this.quantities[cartKey] + change;

                        if (newQuantity < 1) {
                            return;
                        }

                        this.isUpdating = true;

                        try {
                            const response = await axios.post('/cart/update', {
                                cart_key: cartKey,
                                quantity: newQuantity
                            });

                            if (response.data.success) {
                                // Update local quantities
                                this.quantities[cartKey] = newQuantity;
                                this.subtotals[cartKey] = response.data.subtotal;

                                // Update order summary
                                this.orderSummary.subtotal = response.data.total;
                                this.orderSummary.tax = response.data.tax;
                                this.orderSummary.total = response.data.grand_total;

                                // Update navbar cart count if exists
                                const cartCountElements = document.querySelectorAll('.cart-count');
                                cartCountElements.forEach(el => {
                                    el.textContent = response.data.cart_count;
                                });
                            } else {
                                this.showToast(response.data.message, 'error');
                            }
                        } catch (error) {
                            console.error('Error updating cart:', error);
                            this.showToast('Failed to update cart. Please try again.', 'error');
                        } finally {
                            this.isUpdating = false;
                        }
                    },

                    // Around line 265 in cart.blade.php removeItem method:
                    async removeItem(cartKey) {
                        if (this.isRemoving) return;

                        const result = await Swal.fire({
                            title: 'Remove Item?',
                            text: 'Are you sure you want to remove this item from your cart?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#000000',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Yes, remove it!',
                            cancelButtonText: 'Cancel'
                        });

                        if (result.isConfirmed) {
                            this.isRemoving = true;
                            this.removingKey = cartKey;

                            try {
                                // ✅ FIXED: Properly encode cart key for URL
                                const encodedKey = encodeURIComponent(cartKey);
                                console.log('Removing cart key:', cartKey);
                                console.log('Encoded cart key:', encodedKey);

                                const response = await axios.delete(`/cart/remove/${encodedKey}`);

                                if (response.data.success) {
                                    this.removedItems.push(cartKey);
                                    this.orderSummary.subtotal = response.data.total;
                                    this.orderSummary.tax = response.data.tax;
                                    this.orderSummary.total = response.data.grand_total;

                                    if (window.updateCartCount) {
                                        window.updateCartCount();
                                    }

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Removed!',
                                        text: 'Item has been removed from your cart.',
                                        timer: 2000,
                                        showConfirmButton: false
                                    });

                                    if (response.data.is_empty || this.removedItems.length === Object.keys(this.quantities).length) {
                                        setTimeout(() => {
                                            window.location.reload();
                                        }, 2000);
                                    }
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: response.data.message || 'Failed to remove item'
                                    });
                                }
                            } catch (error) {
                                console.error('Error removing item:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to remove item. Please try again.'
                                });
                            } finally {
                                this.isRemoving = false;
                                this.removingKey = null;
                            }
                        }
                    },

                    showToast(message, type = 'error') {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.addEventListener('mouseenter', Swal.stopTimer)
                                toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                        });

                        Toast.fire({
                            icon: type,
                            title: message
                        });
                    }
                }
            }).mount('#cart-app');
        </script>
    @else
        <script>
            const { createApp } = Vue;

            createApp({
                data() {
                    return {
                        isEmpty: true
                    }
                }
            }).mount('#cart-app');
        </script>
    @endif
@endsection
