@extends('layouts.app')

@section('title', 'Shop - PNK Uzairiez')

@section('content')
    <div id="shop-app" class="py-8">
        <div class="container mx-auto px-4">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-5xl font-bold text-black mb-4">PNK UZAIRIEZ SHOP</h1>
                <p class="text-gray-600 text-lg">Discover your Y2K fashion style</p>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Filters Sidebar -->
                <div class="lg:w-1/4">
                    <div class="bg-white border border-gray-200 rounded-lg p-6 sticky top-24">
                        <h3 class="text-xl font-bold text-black mb-6">FILTERS</h3>

                        <form method="GET" action="{{ route('shop') }}">
                            <!-- Category Filter -->
                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-3">Category</label>
                                <select name="category"
                                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:border-black focus:outline-none">
                                    <option value="">All Categories</option>
                                    @forelse($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @empty
                                        <option disabled>No categories available</option>
                                    @endforelse
                                </select>
                            </div>

                            <!-- Price Filter -->
                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-3">Price Range</label>
                                <div class="flex gap-2">
                                    <input type="number" name="min_price" placeholder="Min"
                                           value="{{ request('min_price') }}"
                                           class="w-1/2 bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:border-black focus:outline-none">
                                    <input type="number" name="max_price" placeholder="Max"
                                           value="{{ request('max_price') }}"
                                           class="w-1/2 bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:border-black focus:outline-none">
                                </div>
                            </div>

                            <!-- Sort -->
                            <div class="mb-6">
                                <label class="block text-gray-700 font-semibold mb-3">Sort By</label>
                                <select name="sort"
                                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:border-black focus:outline-none">
                                    <option value="">Default</option>
                                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                                        Price: Low to High
                                    </option>
                                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                                        Price: High to Low
                                    </option>
                                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest
                                        First
                                    </option>
                                </select>
                            </div>

                            <button type="submit"
                                    class="w-full bg-black text-white font-bold py-3 rounded-lg hover:bg-gray-800 transition-colors">
                                APPLY FILTERS
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="lg:w-3/4">
                    <div class="flex justify-between items-center mb-6">
                        <p class="text-gray-600">
                            @if($products->count() > 0)
                                Showing {{ $products->count() }} of {{ $products->total() }} products
                            @else
                                No products found
                            @endif
                        </p>
                        <div class="flex gap-2">
                            <button @click="viewMode = 'grid'"
                                    :class="viewMode === 'grid' ? 'text-black' : 'text-gray-400'"
                                    class="p-2 hover:text-black transition-colors">
                                <i class="fas fa-th-large"></i>
                            </button>
                            <button @click="viewMode = 'list'"
                                    :class="viewMode === 'list' ? 'text-black' : 'text-gray-400'"
                                    class="p-2 hover:text-black transition-colors">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Grid View -->
                    <div v-show="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($products as $product)
                            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300 group">
                                <!-- Product Image with Better Fitting -->
                                <div class="relative overflow-hidden aspect-square bg-gray-50">
                                    @php
                                        $productImage = $product->primaryImage ?
                                            $product->primaryImage->image_url :
                                            $product->image;
                                    @endphp
                                    <img src="{{ $productImage }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-300"
                                         onerror="this.src='https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=400&fit=crop&crop=center'">

                                    <!-- Featured Badge -->
                                    @if($product->featured)
                                        <span class="absolute top-3 left-3 bg-black text-white px-3 py-1 rounded-full text-xs font-bold z-10">
                                FEATURED
                            </span>
                                    @endif

                                    <!-- Stock Badge -->
                                    @if($product->stock_quantity <= 5 && $product->stock_quantity > 0)
                                        <span class="absolute top-3 right-3 bg-orange-500 text-white px-2 py-1 rounded-full text-xs font-bold z-10">
                                Only {{ $product->stock_quantity }} left
                            </span>
                                    @elseif($product->stock_quantity <= 0)
                                        <span class="absolute top-3 right-3 bg-red-500 text-white px-2 py-1 rounded-full text-xs font-bold z-10">
                                OUT OF STOCK
                            </span>
                                    @endif

                                    <!-- Hover Overlay -->
                                    <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <div class="flex gap-2">
                                            <button @click="handleAddToCart({{ $product->id }})"
                                                    :disabled="isLoading || {{ $product->stock_quantity }} <= 0"
                                                    class="bg-white text-black px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                        <span v-if="!isLoading">
                                            <i class="fas fa-shopping-cart mr-2"></i>Add to Cart
                                        </span>
                                                <span v-else>
                                            <i class="fas fa-spinner fa-spin mr-2"></i>Adding...
                                        </span>
                                            </button>
                                            <a href="{{ route('product.show', $product->id) }}"
                                               class="bg-black text-white px-4 py-2 rounded-lg font-semibold hover:bg-gray-800 transition-colors">
                                                <i class="fas fa-eye mr-2"></i>View
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Product Info -->
                                <div class="p-4">
                                    <div class="mb-2">
                                        @if($product->category)
                                            <span class="text-xs text-gray-500 uppercase tracking-wide">{{ $product->category->name }}</span>
                                        @endif
                                    </div>
                                    <h3 class="font-semibold text-lg mb-2 text-black line-clamp-2">{{ $product->name }}</h3>
                                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($product->description, 80) }}</p>

                                    <!-- Price and Availability -->
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <span class="text-xl font-bold text-black">${{ number_format($product->price, 2) }}</span>
                                            @if($product->stock_quantity > 0)
                                                <p class="text-xs text-green-600 mt-1">
                                                    <i class="fas fa-check-circle mr-1"></i>In Stock
                                                </p>
                                            @else
                                                <p class="text-xs text-red-600 mt-1">
                                                    <i class="fas fa-times-circle mr-1"></i>Out of Stock
                                                </p>
                                            @endif
                                        </div>
                                        <a href="{{ route('product.show', $product->id) }}"
                                           class="text-gray-600 hover:text-black transition-colors text-sm font-medium">
                                            Details →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-12">
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-12">
                                    <i class="fas fa-search text-6xl text-gray-400 mb-6"></i>
                                    <h3 class="text-2xl font-bold text-gray-600 mb-4">No Products Found</h3>
                                    <p class="text-gray-500 mb-6">We couldn't find any products matching your
                                        criteria.</p>
                                    <a href="{{ route('shop') }}"
                                       class="bg-black text-white px-6 py-3 rounded-lg hover:bg-gray-800 transition-colors">
                                        Clear Filters
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- List View -->
                    <div v-show="viewMode === 'list'" class="space-y-6">
                        @forelse($products as $product)
                            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300 flex">
                                <!-- List View Image -->
                                <div class="w-1/3 relative aspect-square bg-gray-50">
                                    @php
                                        $productImage = $product->primaryImage ?
                                            $product->primaryImage->image_url :
                                            $product->image;
                                    @endphp
                                    <img src="{{ $productImage }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-contain p-4"
                                         onerror="this.src='https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=400&fit=crop&crop=center'">

                                    @if($product->featured)
                                        <span class="absolute top-2 left-2 bg-black text-white px-2 py-1 rounded-full text-xs font-bold">
                                FEATURED
                            </span>
                                    @endif
                                </div>

                                <!-- List View Content -->
                                <div class="w-2/3 p-6 flex flex-col justify-between">
                                    <div>
                                        <div class="flex justify-between items-start mb-2">
                                            <div>
                                                @if($product->category)
                                                    <span class="text-xs text-gray-500 uppercase tracking-wide">{{ $product->category->name }}</span>
                                                @endif
                                                <h3 class="font-semibold text-xl text-black mt-1">{{ $product->name }}</h3>
                                            </div>
                                            <span class="text-2xl font-bold text-black">${{ number_format($product->price, 2) }}</span>
                                        </div>
                                        <p class="text-gray-600 mb-4 line-clamp-3">{{ $product->description }}</p>

                                        <!-- Stock Status -->
                                        <div class="mb-4">
                                            @if($product->stock_quantity > 0)
                                                <span class="text-sm text-green-600">
                                        <i class="fas fa-check-circle mr-1"></i>{{ $product->stock_quantity }} in stock
                                    </span>
                                            @else
                                                <span class="text-sm text-red-600">
                                        <i class="fas fa-times-circle mr-1"></i>Out of stock
                                    </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex gap-3">
                                        <button @click="handleAddToCart({{ $product->id }})"
                                                :disabled="isLoading || {{ $product->stock_quantity }} <= 0"
                                                class="bg-black text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-800 transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex-1">
                                    <span v-if="!isLoading">
                                        <i class="fas fa-shopping-cart mr-2"></i>Add to Cart
                                    </span>
                                            <span v-else>
                                        <i class="fas fa-spinner fa-spin mr-2"></i>Adding...
                                    </span>
                                        </button>
                                        <a href="{{ route('product.show', $product->id) }}"
                                           class="border border-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-50 transition-colors font-semibold">
                                            <i class="fas fa-eye mr-2"></i>View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12">
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-12">
                                    <i class="fas fa-search text-6xl text-gray-400 mb-6"></i>
                                    <h3 class="text-2xl font-bold text-gray-600 mb-4">No Products Found</h3>
                                    <p class="text-gray-500 mb-6">We couldn't find any products matching your
                                        criteria.</p>
                                    <a href="{{ route('shop') }}"
                                       class="bg-black text-white px-6 py-3 rounded-lg hover:bg-gray-800 transition-colors">
                                        Clear Filters
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($products->hasPages())
                        <div class="mt-12">
                            <div class="flex justify-center">
                                <nav class="flex space-x-2">
                                    {{-- Previous Page Link --}}
                                    @if ($products->onFirstPage())
                                        <span class="px-4 py-2 text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">Previous</span>
                                    @else
                                        <a href="{{ $products->previousPageUrl() }}"
                                           class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Previous</a>
                                    @endif

                                    {{-- Page Numbers --}}
                                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                        @if ($page == $products->currentPage())
                                            <span class="px-4 py-2 text-white bg-black rounded-lg">{{ $page }}</span>
                                        @else
                                            <a href="{{ $url }}"
                                               class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">{{ $page }}</a>
                                        @endif
                                    @endforeach

                                    {{-- Next Page Link --}}
                                    @if ($products->hasMorePages())
                                        <a href="{{ $products->nextPageUrl() }}"
                                           class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Next</a>
                                    @else
                                        <span class="px-4 py-2 text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">Next</span>
                                    @endif
                                </nav>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        if (typeof Vue !== 'undefined') {
            const { createApp } = Vue;

            const shopApp = createApp({
                data() {
                    return {
                        viewMode: 'grid',
                        isLoading: false
                    }
                },
                methods: {
                    async handleAddToCart(productId, quantity = 1, size = 'M', color = 'Default') {
                        if (this.isLoading) return;

                        console.log('Adding to cart from shop:', { productId, quantity, size, color });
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
                    }
                }
            });

            shopApp.mount('#shop-app');
            window.vueApps['shop-app'] = shopApp;
        }
    </script>

    <style>
        /* Add custom styles for better image display */
        .aspect-square {
            aspect-ratio: 1 / 1;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Smooth transitions for images */
        img {
            transition: transform 0.3s ease;
        }
    </style>
@endsection
