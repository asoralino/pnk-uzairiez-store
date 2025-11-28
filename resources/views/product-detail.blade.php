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

                    <!-- Image Navigation Buttons -->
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

                    <!-- Color Selection with Round Swatches -->
                    <div v-if="colors.length > 0">
                        <h3 class="text-black font-semibold mb-3">Color</h3>
                        <div class="flex gap-3 flex-wrap">
                            <button v-for="color in colors" :key="color.value"
                                    @click="selectedColor = color.value"
                                    :class="selectedColor === color.value ? 'ring-2 ring-black ring-offset-2' : 'hover:ring-2 hover:ring-gray-400 hover:ring-offset-2'"
                                    class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-lg transition-all duration-200"
                                    :title="color.name">
                                <span class="inline-block w-6 h-6 rounded-full border-2 border-gray-300 shadow-sm"
                                      :style="'background-color: ' + color.hex"></span>
                                <span class="font-semibold text-gray-700">@{{ color.name }}</span>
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
                                        <div class="flex gap-2 mt-2 flex-wrap">
                                            @foreach($product->colors as $color)
                                                @php
                                                    $hexToName = [
                                                        '#000000' => 'Black', '#FFFFFF' => 'White', '#FF0000' => 'Red',
                                                        '#00FF00' => 'Green', '#0000FF' => 'Blue', '#FFFF00' => 'Yellow',
                                                        '#FF00FF' => 'Magenta', '#00FFFF' => 'Cyan', '#FFA500' => 'Orange',
                                                        '#800080' => 'Purple', '#FFC0CB' => 'Pink', '#808080' => 'Gray'
                                                    ];

                                                    $isHex = preg_match('/^#?[0-9A-Fa-f]{6}$/', $color);
                                                    if ($isHex) {
                                                        $hex = (strpos($color, '#') === 0) ? $color : '#' . $color;
                                                        $colorName = $hexToName[strtoupper($hex)] ?? 'Custom';
                                                    } else {
                                                        $colorName = $color;
                                                    }
                                                @endphp
                                                <span class="inline-flex items-center gap-1 text-xs">
                                                    {{ $colorName }}
                                                </span>
                                            @endforeach
                                        </div>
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

        <!-- Image Modal -->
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
        const {createApp} = Vue;

        createApp({
            data() {
                return {
                    productName: @json($product->name),
                    productId: {{ $product->id }},
                    productImages: @json($product->getAllImagesAttribute()),
                    selectedImage: @json($product->getAllImagesAttribute()[0] ?? $product->image),
                    sizes: @json($product->sizes ?? []),
                    colors: @json($product->colors ?? []).map(color => {
                        // Convert hex codes to color objects with name and hex
                        const hexToName = {
                            '#000000': 'Black', '#FFFFFF': 'White', '#FF0000': 'Red',
                            '#00FF00': 'Green', '#0000FF': 'Blue', '#FFFF00': 'Yellow',
                            '#FF00FF': 'Magenta', '#00FFFF': 'Cyan', '#FFA500': 'Orange',
                            '#800080': 'Purple', '#FFC0CB': 'Pink', '#808080': 'Gray',
                            '#A52A2A': 'Brown', '#FFD700': 'Gold', '#C0C0C0': 'Silver'
                        };

                        const nameToHex = {
                            'Black': '#000000', 'White': '#FFFFFF', 'Red': '#FF0000',
                            'Green': '#00FF00', 'Blue': '#0000FF', 'Yellow': '#FFFF00',
                            'Magenta': '#FF00FF', 'Cyan': '#00FFFF', 'Orange': '#FFA500',
                            'Purple': '#800080', 'Pink': '#FFC0CB', 'Gray': '#808080',
                            'Brown': '#A52A2A', 'Gold': '#FFD700', 'Silver': '#C0C0C0',
                            'Default': '#808080'
                        };

                        const isHex = /^#?[0-9A-Fa-f]{6}$/.test(color);

                        if (isHex) {
                            const hex = color.startsWith('#') ? color : '#' + color;
                            const upperHex = hex.toUpperCase();
                            return {
                                value: color,
                                hex: hex,
                                name: hexToName[upperHex] || 'Custom'
                            };
                        } else {
                            return {
                                value: color,
                                hex: nameToHex[color] || '#808080',
                                name: color
                            };
                        }
                    }),
                    selectedSize: @json($product->sizes && count($product->sizes) > 0 ? $product->sizes[0] : 'M'),
                    selectedColor: @json($product->colors && count($product->colors) > 0 ? $product->colors[0] : 'Default'),
                    quantity: 1,
                    stockQuantity: {{ $product->stock_quantity }},
                    isLoading: false,
                    isWishlistLoading: false,
                    showImageModal: false
                }
            },
            computed: {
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

                // ✅ UPDATED: Auto cart update same as shop.blade.php
                // Around line 350-380 in the script section:
                async handleAddToCart() {
                    if (this.isLoading || this.stockQuantity <= 0) return;

                    this.isLoading = true;

                    try {
                        // ✅ FIXED: Normalize color before sending
                        let colorToSend = this.selectedColor;

                        // If it's a hex without #, add it
                        if (/^[0-9A-Fa-f]{6}$/.test(colorToSend)) {
                            colorToSend = '#' + colorToSend.toUpperCase();
                        }
                        // If it has #, make it uppercase
                        else if (/^#[0-9A-Fa-f]{6}$/.test(colorToSend)) {
                            colorToSend = colorToSend.toUpperCase();
                        }

                        console.log('Adding to cart with color:', colorToSend);

                        const response = await axios.post('/cart/add', {
                            product_id: this.productId,
                            quantity: this.quantity,
                            size: this.selectedSize,
                            color: colorToSend
                        });

                        if (response.data.success) {
                            if (window.updateCartCount) {
                                window.updateCartCount();
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Added to Cart!',
                                text: response.data.message,
                                timer: 2000,
                                showConfirmButton: false
                            });

                            this.stockQuantity -= this.quantity;
                            this.quantity = 1;
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.data.message || 'Error adding to cart'
                            });
                        }
                    } catch (error) {
                        console.error('Error adding to cart:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to add item to cart. Please try again.'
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
                                text: response.data.message || 'Added to wishlist!',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'info',
                                title: 'Already Added',
                                text: response.data.message || 'Already in wishlist',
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
                            // ✅ Update cart count
                            if (window.updateCartCount) {
                                window.updateCartCount();
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Added to Cart!',
                                text: 'Product added to cart!',
                                timer: 2000,
                                showConfirmButton: false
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
        .aspect-square {
            aspect-ratio: 1 / 1;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        img {
            transition: transform 0.3s ease;
        }

        .backdrop-blur {
            backdrop-filter: blur(4px);
        }
    </style>
@endsection
