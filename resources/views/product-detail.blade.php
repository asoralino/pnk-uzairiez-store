@extends('layouts.app')

@section('title', $product->name . ' - PNK Uzairiez')

@section('content')
    <div id="product-app" class="py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Product Images -->
                <div class="space-y-4">
                    <!-- Main Image with better aspect ratio -->
                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden aspect-square">
                        <img :src="selectedImage" :alt="productName"
                             class="w-full h-full object-contain p-4 hover:scale-105 transition-transform duration-300 cursor-zoom-in"
                             @click="openImageModal"
                             onerror="this.src='https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&h=600&fit=crop&crop=center'">
                    </div>

                    <!-- Image Gallery Thumbnails -->
                    <div class="grid grid-cols-4 gap-2" v-if="productImages.length > 1">
                        <div v-for="(image, index) in productImages" :key="index"
                             @click="selectedImage = image"
                             :class="selectedImage === image ? 'border-black ring-2 ring-black' : 'border-gray-300 hover:border-gray-500'"
                             class="border-2 rounded-lg overflow-hidden cursor-pointer transition-all duration-300 aspect-square">
                            <img :src="image" :alt="productName + ' - Image ' + (index + 1)"
                                 class="w-full h-full object-cover"
                                 onerror="this.src='https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=150&h=150&fit=crop&crop=center'">
                        </div>
                    </div>

                    <!-- Image Navigation Buttons (Optional) -->
                    <div class="flex justify-center gap-2" v-if="productImages.length > 1">
                        <button @click="previousImage"
                                class="bg-gray-200 hover:bg-gray-300 p-2 rounded-full transition-colors">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <span class="flex items-center px-3 text-sm text-gray-600">
                        @{{ currentImageIndex + 1 }} / @{{ productImages.length }}
                    </span>
                        <button @click="nextImage"
                                class="bg-gray-200 hover:bg-gray-300 p-2 rounded-full transition-colors">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="space-y-6">
                    <div>
                        <h1 class="text-3xl lg:text-4xl font-bold text-black mb-4">{{ $product->name }}</h1>
                        <p class="text-gray-600 text-base lg:text-lg leading-relaxed">{{ $product->description }}</p>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="text-2xl lg:text-3xl font-bold text-black">${{ number_format($product->price, 2) }}</span>
                        @if($product->featured)
                            <span class="bg-black text-white px-3 py-1 rounded-full text-sm font-bold">
                        FEATURED
                    </span>
                        @endif
                    </div>

                    <!-- Size Selection -->
                    <div v-if="sizes.length > 0">
                        <h3 class="text-black font-semibold mb-3">Size</h3>
                        <div class="flex gap-2 flex-wrap">
                            <button v-for="size in sizes" :key="size"
                                    @click="selectedSize = size"
                                    :class="selectedSize === size ? 'bg-black text-white' : 'border border-gray-300 text-gray-700 hover:border-black'"
                                    class="px-4 py-2 rounded-lg font-semibold transition-colors min-w-[3rem]">
                                @{{ size }}
                            </button>
                        </div>
                    </div>

                    <!-- Color Selection -->
                    <div v-if="colors.length > 0">
                        <h3 class="text-black font-semibold mb-3">Color</h3>
                        <div class="flex gap-2 flex-wrap">
                            <button v-for="color in colors" :key="color"
                                    @click="selectedColor = color"
                                    :class="selectedColor === color ? 'bg-black text-white' : 'border border-gray-300 text-gray-700 hover:border-black'"
                                    class="px-4 py-2 rounded-lg font-semibold transition-colors">
                                @{{ color }}
                            </button>
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div>
                        <h3 class="text-black font-semibold mb-3">Quantity</h3>
                        <div class="flex items-center gap-4">
                            <button @click="decreaseQuantity"
                                    :disabled="quantity <= 1"
                                    class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="text-xl font-semibold min-w-[3rem] text-center bg-gray-50 px-4 py-2 rounded-lg">@{{ quantity }}</span>
                            <button @click="increaseQuantity"
                                    :disabled="quantity >= stockQuantity"
                                    class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <p class="text-sm text-gray-500 mt-2">
                            <i class="fas fa-box mr-1"></i>
                            @{{ stockQuantity }} available
                        </p>
                    </div>

                    <!-- Add to Cart -->
                    <div class="flex gap-4">
                        <button @click="handleAddToCart"
                                :disabled="isLoading || stockQuantity <= 0"
                                class="flex-1 bg-black text-white font-bold py-4 px-6 rounded-lg hover:bg-gray-800 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <span v-if="!isLoading && stockQuantity > 0">
                            <i class="fas fa-shopping-cart mr-2"></i>ADD TO CART
                        </span>
                            <span v-else-if="isLoading">
                            <i class="fas fa-spinner fa-spin mr-2"></i>Adding...
                        </span>
                            <span v-else>
                            <i class="fas fa-times mr-2"></i>OUT OF STOCK
                        </span>
                        </button>
                        <button @click="handleAddToWishlist"
                                :disabled="isWishlistLoading"
                                class="border border-gray-300 text-gray-700 px-6 py-4 rounded-lg hover:bg-gray-50 transition-colors disabled:opacity-50">
                            <i class="fas fa-heart" :class="isWishlistLoading ? 'fa-spin' : ''"></i>
                        </button>
                    </div>

                    <!-- Product Details -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                        <h3 class="text-xl font-bold text-black mb-4 flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            PRODUCT DETAILS
                        </h3>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex items-center">
                                <i class="fas fa-tag mr-2 text-gray-400"></i>
                                <strong class="text-black mr-2">Category:</strong>
                                {{ $product->category ? $product->category->name : 'Uncategorized' }}
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-fabric mr-2 text-gray-400"></i>
                                <strong class="text-black mr-2">Material:</strong> Premium Y2K blend
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-tshirt mr-2 text-gray-400"></i>
                                <strong class="text-black mr-2">Care:</strong> Machine wash cold, hang dry
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-warehouse mr-2 text-gray-400"></i>
                                <strong class="text-black mr-2">Stock:</strong> {{ $product->stock_quantity }} available
                            </li>
                            @if($product->sizes && count($product->sizes) > 0)
                                <li class="flex items-start">
                                    <i class="fas fa-ruler mr-2 text-gray-400 mt-1"></i>
                                    <div>
                                        <strong class="text-black">Available Sizes:</strong><br>
                                        <span class="text-sm">{{ implode(', ', $product->sizes) }}</span>
                                    </div>
                                </li>
                            @endif
                            @if($product->colors && count($product->colors) > 0)
                                <li class="flex items-start">
                                    <i class="fas fa-palette mr-2 text-gray-400 mt-1"></i>
                                    <div>
                                        <strong class="text-black">Available Colors:</strong><br>
                                        <span class="text-sm">{{ implode(', ', $product->colors) }}</span>
                                    </div>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            @if($relatedProducts->count() > 0)
                <section class="mt-20">
                    <h2 class="text-3xl font-bold text-center text-black mb-12">
                        YOU MIGHT ALSO LIKE
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($relatedProducts as $relatedProduct)
                            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300 group">
                                <div class="relative overflow-hidden aspect-square">
                                    @php
                                        $relatedImage = $relatedProduct->primaryImage ?
                                            $relatedProduct->primaryImage->image_url :
                                            $relatedProduct->image;
                                    @endphp
                                    <img src="{{ $relatedImage }}" alt="{{ $relatedProduct->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                         onerror="this.src='https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=400&fit=crop&crop=center'">
                                    <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <button @click="quickAddToCart({{ $relatedProduct->id }})"
                                                class="bg-black text-white px-4 py-2 rounded-lg font-bold hover:bg-gray-800 transition-colors">
                                            <i class="fas fa-plus mr-2"></i>Quick Add
                                        </button>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-semibold text-black mb-2 line-clamp-2">{{ $relatedProduct->name }}</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-lg font-bold text-black">${{ number_format($relatedProduct->price, 2) }}</span>
                                        <a href="{{ route('product.show', $relatedProduct->id) }}"
                                           class="text-gray-600 hover:text-black transition-colors text-sm">
                                            View Details →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <!-- Image Modal (Optional Zoom Feature) -->
        <div v-if="showImageModal" @click="closeImageModal"
             class="fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4">
            <div class="relative max-w-4xl max-h-full">
                <img :src="selectedImage" :alt="productName"
                     class="max-w-full max-h-full object-contain">
                <button @click="closeImageModal"
                        class="absolute top-4 right-4 text-white bg-black bg-opacity-50 hover:bg-opacity-75 p-2 rounded-full">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    productName: @json($product->name),
                    productId: {{ $product->id }},
                    productImages: @json($product->getAllImagesAttribute()),
                    selectedImage: @json($product->getAllImagesAttribute()[0] ?? $product->image),
                    sizes: @json($product->sizes ?? []),
                    colors: @json($product->colors ?? []),
                    selectedSize: @json($product->sizes && count($product->sizes) > 0 ? $product->sizes[0] : 'M'),
                    selectedColor: @json($product->colors && count($product->colors) > 0 ? $product->colors[0] : 'Default'),
                    quantity: 1,
                    stockQuantity: {{ $product->stock_quantity }},
                    isLoading: false,
                    isWishlistLoading: false,
                    showImageModal: false,
                    currentImageIndex: 0
                }
            },
            computed: {
                // Calculate current image index for navigation
                currentImageIndex() {
                    return this.productImages.findIndex(img => img === this.selectedImage);
                }
            },
            methods: {
                decreaseQuantity() {
                    if (this.quantity > 1) {
                        this.quantity--;
                    }
                },
                increaseQuantity() {
                    if (this.quantity < this.stockQuantity) {
                        this.quantity++;
                    }
                },
                previousImage() {
                    const currentIndex = this.productImages.findIndex(img => img === this.selectedImage);
                    const prevIndex = currentIndex > 0 ? currentIndex - 1 : this.productImages.length - 1;
                    this.selectedImage = this.productImages[prevIndex];
                },
                nextImage() {
                    const currentIndex = this.productImages.findIndex(img => img === this.selectedImage);
                    const nextIndex = currentIndex < this.productImages.length - 1 ? currentIndex + 1 : 0;
                    this.selectedImage = this.productImages[nextIndex];
                },
                openImageModal() {
                    this.showImageModal = true;
                    document.body.style.overflow = 'hidden';
                },
                closeImageModal() {
                    this.showImageModal = false;
                    document.body.style.overflow = 'auto';
                },
                // ... (keep all your existing methods: handleAddToCart, handleAddToWishlist, quickAddToCart)
                async handleAddToCart() {
                    if (this.isLoading || this.stockQuantity <= 0) return;

                    console.log('Adding to cart from product detail:', {
                        productId: this.productId,
                        quantity: this.quantity,
                        size: this.selectedSize,
                        color: this.selectedColor
                    });

                    this.isLoading = true;

                    try {
                        const response = await axios.post('/cart/add', {
                            product_id: this.productId,
                            quantity: this.quantity,
                            size: this.selectedSize,
                            color: this.selectedColor
                        });

                        console.log('Add to cart response:', response.data);

                        if (response.data.success) {
                            // Update global cart store
                            if (window.cartStore) {
                                window.cartStore.count = response.data.cart_count || window.cartStore.count + this.quantity;
                            }

                            // Trigger cart update event
                            window.dispatchEvent(new CustomEvent('cartUpdated', {
                                detail: { count: response.data.cart_count }
                            }));

                            Swal.fire({
                                icon: 'success',
                                title: 'Added to Cart!',
                                text: `${this.quantity} × ${this.productName} (${this.selectedSize}) added to your cart!`,
                                timer: 3000,
                                showConfirmButton: false,
                                toast: true,
                                position: 'top-end'
                            });

                            // Update local stock quantity
                            this.stockQuantity -= this.quantity;
                            this.quantity = 1; // Reset quantity to 1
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

                async handleAddToWishlist() {
                    if (this.isWishlistLoading) return;

                    @auth
                        this.isWishlistLoading = true;

                    try {
                        const response = await axios.post('/profile/wishlist/add', {
                            product_id: this.productId
                        });

                        if (response.data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Added to Wishlist!',
                                text: response.data.message,
                                timer: 2000,
                                showConfirmButton: false,
                                toast: true,
                                position: 'top-end'
                            });
                        } else {
                            Swal.fire({
                                icon: 'info',
                                title: 'Already in Wishlist',
                                text: response.data.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    } catch (error) {
                        console.error('Error adding to wishlist:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to add to wishlist. Please try again.'
                        });
                    } finally {
                        this.isWishlistLoading = false;
                    }
                    @else
                    Swal.fire({
                        icon: 'info',
                        title: 'Login Required',
                        text: 'Please login to add items to your wishlist.',
                        showCancelButton: true,
                        confirmButtonText: 'Login',
                        confirmButtonColor: '#000000'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '/login';
                        }
                    });
                    @endauth
                },

                async quickAddToCart(productId) {
                    try {
                        const response = await axios.post('/cart/add', {
                            product_id: productId,
                            quantity: 1,
                            size: 'M',
                            color: 'Default'
                        });

                        if (response.data.success) {
                            // Update global cart store
                            if (window.cartStore) {
                                window.cartStore.count = response.data.cart_count || window.cartStore.count + 1;
                            }

                            // Trigger cart update event
                            window.dispatchEvent(new CustomEvent('cartUpdated', {
                                detail: { count: response.data.cart_count }
                            }));

                            Swal.fire({
                                icon: 'success',
                                title: 'Quick Added!',
                                text: 'Product added to cart!',
                                timer: 1500,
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
                        console.error('Error quick adding to cart:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to add item to cart.'
                        });
                    }
                }
            },
            mounted() {
                // Keyboard navigation for image gallery
                document.addEventListener('keydown', (e) => {
                    if (this.productImages.length > 1) {
                        if (e.key === 'ArrowLeft') {
                            this.previousImage();
                        } else if (e.key === 'ArrowRight') {
                            this.nextImage();
                        }
                    }
                    if (e.key === 'Escape' && this.showImageModal) {
                        this.closeImageModal();
                    }
                });
            }
        }).mount('#product-app');
    </script>

    <style>
        /* Add some custom styles for better image display */
        .aspect-square {
            aspect-ratio: 1 / 1;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Smooth transitions for images */
        img {
            transition: transform 0.3s ease;
        }

        /* Modal backdrop blur effect */
        .backdrop-blur {
            backdrop-filter: blur(4px);
        }
    </style>
@endsection
