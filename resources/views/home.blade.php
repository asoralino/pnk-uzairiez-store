@extends('layouts.app')

@section('title', 'PNK Uzairiez - Y2K Fashion Store')

@section('content')
    <div id="home-app">
        <!-- Hero Section -->
        <section class="relative h-screen flex items-center justify-center bg-gray-100">
            <div class="text-center px-4">
                <h1 class="text-6xl md:text-8xl font-bold text-black mb-6">
                    Y2K DREAMS
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-gray-600 max-w-2xl mx-auto">
                    Discover the latest in Y2K fashion. From butterfly clips to low-rise jeans, we've got your nostalgic
                    style covered.
                </p>
                <div class="space-x-4">
                    <a href="{{ route('shop') }}"
                       class="inline-block bg-black text-white font-semibold py-4 px-8 rounded-lg hover:bg-gray-800 transition-colors">
                        SHOP NOW
                    </a>
                    <a href="{{ route('shop') }}"
                       class="inline-block border-2 border-black text-black font-semibold py-4 px-8 rounded-lg hover:bg-black hover:text-white transition-colors">
                        EXPLORE
                    </a>
                </div>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="py-20 px-4">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-4xl font-bold text-center mb-12">
                    FEATURED ITEMS
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @forelse($featuredProducts as $product)
                        <div class="group cursor-pointer">
                            <div class="relative overflow-hidden bg-gray-100 rounded-lg mb-4">
                                <img src="{{ $product->image }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-300"
                                     onerror="this.src='https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=400&fit=crop&crop=center'">
                                <button @click="handleAddToCart({{ $product->id }})"
                                        :disabled="isLoading"
                                        class="absolute bottom-4 left-4 right-4 bg-black text-white py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 hover:bg-gray-800 disabled:opacity-50">
                                    <span v-if="!isLoading">ADD TO CART</span>
                                    <span v-else>
                                <i class="fas fa-spinner fa-spin mr-2"></i>Adding...
                            </span>
                                </button>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg mb-2">{{ $product->name }}</h3>
                                <p class="text-gray-600 text-sm mb-2">{{ Str::limit($product->description, 60) }}</p>
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-lg">${{ number_format($product->price, 2) }}</span>
                                    <a href="{{ route('product.show', $product->id) }}"
                                       class="text-gray-600 hover:text-black transition-colors text-sm">
                                        View Details →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <p class="text-gray-500 text-lg">No featured products available.</p>
                            <p class="text-gray-400 mt-2">Please add some products to your database.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="py-20 px-4 bg-gray-50">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-4xl font-bold text-center mb-12">
                    SHOP BY CATEGORY
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <a href="{{ route('shop', ['category' => 1]) }}" class="group">
                        <div class="relative h-64 bg-gray-200 rounded-lg overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1581403341630-a6e0b9d2d257?w=400&h=300&fit=crop&crop=center"
                                 alt="Tops"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-30 transition-all duration-300"></div>
                            <div class="absolute bottom-6 left-6">
                                <h3 class="text-2xl font-bold text-white mb-2">TOPS</h3>
                                <p class="text-white opacity-90">Baby tees, mesh tops & more</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('shop', ['category' => 2]) }}" class="group">
                        <div class="relative h-64 bg-gray-200 rounded-lg overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=400&h=300&fit=crop&crop=center"
                                 alt="Bottoms"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-30 transition-all duration-300"></div>
                            <div class="absolute bottom-6 left-6">
                                <h3 class="text-2xl font-bold text-white mb-2">BOTTOMS</h3>
                                <p class="text-white opacity-90">Low-rise jeans & mini skirts</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('shop', ['category' => 4]) }}" class="group">
                        <div class="relative h-64 bg-gray-200 rounded-lg overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=300&fit=crop&crop=center"
                                 alt="Accessories"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-30 transition-all duration-300"></div>
                            <div class="absolute bottom-6 left-6">
                                <h3 class="text-2xl font-bold text-white mb-2">ACCESSORIES</h3>
                                <p class="text-white opacity-90">Chokers, bags & platform shoes</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- New Arrivals -->
        <section class="py-20 px-4">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-4xl font-bold text-center mb-12">
                    NEW ARRIVALS
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($newArrivals as $product)
                        <div class="group cursor-pointer">
                            <div class="relative overflow-hidden bg-gray-100 rounded-lg mb-4">
                                <img src="{{ $product->image }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-300"
                                     onerror="this.src='https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=400&fit=crop&crop=center'">
                                <span class="absolute top-4 left-4 bg-black text-white px-3 py-1 rounded-full text-sm font-semibold">
                            NEW
                        </span>
                                <button @click="handleAddToCart({{ $product->id }})"
                                        :disabled="isLoading"
                                        class="absolute bottom-4 left-4 right-4 bg-black text-white py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 hover:bg-gray-800 disabled:opacity-50">
                                    <span v-if="!isLoading">ADD TO CART</span>
                                    <span v-else>
                                <i class="fas fa-spinner fa-spin mr-2"></i>Adding...
                            </span>
                                </button>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg mb-2">{{ $product->name }}</h3>
                                <p class="text-gray-600 text-sm mb-2">{{ Str::limit($product->description, 60) }}</p>
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-lg">${{ number_format($product->price, 2) }}</span>
                                    <a href="{{ route('product.show', $product->id) }}"
                                       class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition-colors text-sm">
                                        Shop Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <p class="text-gray-500 text-lg">No new arrivals available.</p>
                            <p class="text-gray-400 mt-2">Please add some products to your database.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Newsletter -->
        <section class="py-20 px-4 bg-black text-white">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-4xl font-bold mb-6">
                    JOIN THE Y2K REVIVAL
                </h2>
                <p class="text-xl mb-8 text-gray-300">
                    Get exclusive access to new drops, sales, and Y2K fashion tips
                </p>
                <div class="max-w-md mx-auto flex">
                    <input v-model="newsletterEmail"
                           type="email"
                           placeholder="Enter your email"
                           class="flex-1 px-4 py-3 rounded-l-lg bg-white text-black border-none focus:outline-none">
                    <button @click="subscribeNewsletter"
                            :disabled="isSubscribing"
                            class="bg-gray-800 text-white px-6 py-3 rounded-r-lg hover:bg-gray-700 transition-colors font-semibold disabled:opacity-50">
                        <span v-if="!isSubscribing">SUBSCRIBE</span>
                        <span v-else>
                        <i class="fas fa-spinner fa-spin"></i>
                    </span>
                    </button>
                </div>
            </div>
        </section>
    </div>

    <script>
        if (typeof Vue !== 'undefined') {
            const { createApp } = Vue;

            const homeApp = createApp({
                data() {
                    return {
                        isLoading: false,
                        newsletterEmail: '',
                        isSubscribing: false
                    }
                },
                methods: {
                    async handleAddToCart(productId, quantity = 1, size = 'M', color = 'Default') {
                        if (this.isLoading) return;

                        console.log('Adding to cart:', { productId, quantity, size, color });
                        this.isLoading = true;

                        try {
                            const response = await axios.post('/cart/add', {
                                product_id: productId,
                                quantity: quantity,
                                size: size,
                                color: color
                            });

                            console.log('Add to cart response:', response.data);

                            if (response.data.success) {
                                // Update cart count using global function
                                if (window.updateCartCount) {
                                    window.updateCartCount();
                                }

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Added to Cart!',
                                    text: response.data.message,
                                    timer: 2000,
                                    showConfirmButton: false,
                                    toast: true,
                                    position: 'top-end'
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.data.message || 'Error adding to cart'
                                });
                            }
                        } catch (error) {
                            console.error('Error adding to cart:', error);
                            console.error('Error details:', error.response?.data);

                            let errorMessage = 'Failed to add item to cart. Please try again.';
                            if (error.response?.data?.message) {
                                errorMessage = error.response.data.message;
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: errorMessage
                            });
                        } finally {
                            this.isLoading = false;
                        }
                    },

                    async subscribeNewsletter() {
                        if (!this.newsletterEmail) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Email Required',
                                text: 'Please enter your email address'
                            });
                            return;
                        }

                        if (!this.validateEmail(this.newsletterEmail)) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid Email',
                                text: 'Please enter a valid email address'
                            });
                            return;
                        }

                        this.isSubscribing = true;

                        try {
                            await new Promise(resolve => setTimeout(resolve, 1000));

                            Swal.fire({
                                icon: 'success',
                                title: 'Subscribed!',
                                text: 'Thank you for subscribing to our newsletter!',
                                timer: 2000,
                                showConfirmButton: false
                            });

                            this.newsletterEmail = '';
                        } catch (error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Subscription Failed',
                                text: 'Please try again later'
                            });
                        } finally {
                            this.isSubscribing = false;
                        }
                    },

                    validateEmail(email) {
                        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        return re.test(email);
                    }
                }
            });

            homeApp.mount('#home-app');
            window.vueApps['home-app'] = homeApp;
        }
    </script>
@endsection
