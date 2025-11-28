@extends('layouts.app')

@section('title', 'Wishlist - PNK Uzairiez')

@section('content')
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Sidebar -->
                <aside class="lg:col-span-1">
                    <div class="bg-white border border-gray-200 rounded-lg p-6 sticky top-24">
                        <div class="text-center mb-6">
                            <div class="w-20 h-20 bg-black rounded-full mx-auto mb-4 flex items-center justify-center">
                                <i class="fas fa-user text-2xl text-white"></i>
                            </div>
                            <h3 class="text-xl font-bold">{{ Auth::user()->name }}</h3>
                            <p class="text-gray-600">Fashion Lover</p>
                        </div>

                        <nav class="space-y-2">
                            <a href="{{ route('profile.dashboard') }}"
                               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                            <a href="{{ route('profile.orders') }}"
                               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-shopping-bag"></i> Orders
                            </a>
                            <a href="{{ route('profile.address') }}"
                               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-map-marker-alt"></i> Address
                            </a>
                            <a href="{{ route('profile.account') }}"
                               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-user-cog"></i> Account
                            </a>
                            <a href="{{ route('profile.wishlist') }}"
                               class="flex items-center gap-3 p-3 rounded-lg bg-black text-white font-semibold">
                                <i class="fas fa-heart"></i> Wishlist
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors text-red-600 hover:text-red-700 w-full text-left">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </nav>
                    </div>
                </aside>

                <!-- Main Content -->
                <main class="lg:col-span-3">
                    <h1 class="text-4xl font-bold mb-8">My Wishlist</h1>

                    @if($wishlistItems->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($wishlistItems as $item)
                                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-shadow relative group">
                                    <!-- Remove from Wishlist Button -->
                                    <button onclick="removeFromWishlist({{ $item->product->id }})"
                                            class="absolute top-4 right-4 z-10 bg-white rounded-full p-2 shadow-md hover:bg-red-50 transition-colors">
                                        <i class="fas fa-times text-red-500"></i>
                                    </button>

                                    <!-- Product Image -->
                                    <a href="{{ route('product.show', $item->product->id) }}" class="block relative overflow-hidden">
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
                                                $imageUrl = 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=400&fit=crop';
                                            }
                                        @endphp
                                        <img src="{{ $imageUrl }}"
                                             alt="{{ $item->product->name }}"
                                             class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300"
                                             onerror="this.src='https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=400&fit=crop'">
                                    </a>

                                    <!-- Product Info -->
                                    <div class="p-4">
                                        <a href="{{ route('product.show', $item->product->id) }}" class="block">
                                            <h3 class="text-lg font-bold text-gray-900 mb-2 hover:text-cyber-pink transition-colors">
                                                {{ $item->product->name }}
                                            </h3>
                                        </a>

                                        <p class="text-gray-600 text-sm mb-3">
                                            {{ Str::limit($item->product->description, 60) }}
                                        </p>

                                        <div class="flex justify-between items-center">
                                        <span class="text-2xl font-bold text-black">
                                            ${{ number_format($item->product->price, 2) }}
                                        </span>
                                            <a href="{{ route('product.show', $item->product->id) }}"
                                               class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition-colors text-sm">
                                                View Product
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Empty Wishlist State -->
                        <div class="text-center py-16">
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-12">
                                <i class="fas fa-heart text-6xl text-gray-400 mb-6"></i>
                                <h2 class="text-2xl font-bold text-gray-600 mb-4">Your wishlist is empty</h2>
                                <p class="text-gray-500 mb-8">Save items you love to your wishlist.</p>
                                <a href="{{ route('shop') }}"
                                   class="bg-black text-white font-semibold py-3 px-8 rounded-lg hover:bg-gray-800 transition-colors inline-block">
                                    START SHOPPING
                                </a>
                            </div>
                        </div>
                    @endif
                </main>
            </div>
        </div>
    </div>

    <!-- Remove from Wishlist Script -->
    <script>
        function removeFromWishlist(productId) {
            if (confirm('Remove this item from your wishlist?')) {
                fetch('/wishlist/remove', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Failed to remove item from wishlist');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred');
                    });
            }
        }
    </script>
@endsection
