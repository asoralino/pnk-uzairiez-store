@extends('layouts.app')

@section('title', 'Wishlist - PNK Uzairiez')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white border border-gray-200 rounded-lg p-6 sticky top-24">
                    <div class="text-center mb-6">
                        <div class="w-20 h-20 bg-black rounded-full mx-auto mb-4 flex items-center justify-center">
                            <i class="fas fa-user text-2xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold">{{ Auth::user()->name }}</h3>
                        <p class="text-gray-600">Fashion Lover</p>
                    </div>
                    
                    <nav class="space-y-2">
                        <a href="{{ route('profile.dashboard') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                        <a href="{{ route('profile.orders') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-shopping-bag"></i>
                            Orders
                        </a>
                        <a href="{{ route('profile.address') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-map-marker-alt"></i>
                            Address
                        </a>
                        <a href="{{ route('profile.account') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                            <i class="fas fa-user-cog"></i>
                            Account
                        </a>
                        <a href="{{ route('profile.wishlist') }}" class="flex items-center gap-3 p-3 rounded-lg bg-black text-white font-semibold">
                            <i class="fas fa-heart"></i>
                            Wishlist
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors text-red-600 hover:text-red-700 w-full text-left">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </button>
                        </form>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="lg:col-span-3">
                <h1 class="text-4xl font-bold mb-8">My Wishlist</h1>
                
                @if($wishlistItems->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($wishlistItems as $item)
                    <div class="group cursor-pointer">
                        <div class="relative overflow-hidden bg-gray-100 rounded-lg mb-4">
                            <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" 
                                 class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-300">
                            <form method="POST" action="{{ route('wishlist.remove', $item->product->id) }}" class="absolute top-4 right-4">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-white bg-opacity-80 hover:bg-opacity-100 p-2 rounded-full transition-all duration-300">
                                    <i class="fas fa-times text-gray-600"></i>
                                </button>
                            </form>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg mb-2">{{ $item->product->name }}</h3>
                            <p class="text-gray-600 text-sm mb-2">{{ Str::limit($item->product->description, 60) }}</p>
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-lg">${{ $item->product->price }}</span>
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
                <div class="text-center py-12">
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-12">
                        <i class="fas fa-heart text-6xl text-gray-400 mb-6"></i>
                        <h2 class="text-2xl font-bold text-gray-600 mb-4">Your wishlist is empty</h2>
                        <p class="text-gray-500 mb-8">Save items you love to your wishlist.</p>
                        <a href="{{ route('shop') }}" 
                           class="bg-black text-white font-semibold py-3 px-8 rounded-lg hover:bg-gray-800 transition-colors">
                            START SHOPPING
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
