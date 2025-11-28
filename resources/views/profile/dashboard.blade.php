@extends('layouts.app')

@section('title', 'Dashboard - PNK Uzairiez')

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
                            <a href="{{ route('profile.dashboard') }}"
                               class="flex items-center gap-3 p-3 rounded-lg bg-black text-white font-semibold">
                                <i class="fas fa-tachometer-alt"></i>
                                Dashboard
                            </a>
                            <a href="{{ route('profile.orders') }}"
                               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-shopping-bag"></i>
                                Orders
                            </a>
                            <a href="{{ route('profile.address') }}"
                               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-map-marker-alt"></i>
                                Address
                            </a>
                            <a href="{{ route('profile.account') }}"
                               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-user-cog"></i>
                                Account
                            </a>
                            <a href="{{ route('profile.wishlist') }}"
                               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-heart"></i>
                                Wishlist
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors text-red-600 hover:text-red-700 w-full text-left">
                                    <i class="fas fa-sign-out-alt"></i>
                                    Logout
                                </button>
                            </form>
                        </nav>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-3">
                    <h1 class="text-4xl font-bold mb-8">Dashboard</h1>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white border border-gray-200 rounded-lg p-6 text-center">
                            <div class="w-16 h-16 bg-black rounded-full mx-auto mb-4 flex items-center justify-center">
                                <i class="fas fa-shopping-bag text-2xl text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold">{{ $totalOrders }}</h3>
                            <p class="text-gray-600">Total Orders</p>
                        </div>

                        <div class="bg-white border border-gray-200 rounded-lg p-6 text-center">
                            <div class="w-16 h-16 bg-gray-800 rounded-full mx-auto mb-4 flex items-center justify-center">
                                <i class="fas fa-heart text-2xl text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold">{{ $wishlistCount }}</h3>
                            <p class="text-gray-600">Wishlist Items</p>
                        </div>

                        <div class="bg-white border border-gray-200 rounded-lg p-6 text-center">
                            <div class="w-16 h-16 bg-gray-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                                <i class="fas fa-star text-2xl text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold">VIP</h3>
                            <p class="text-gray-600">Member Status</p>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="bg-white border border-gray-200 rounded-lg p-6 mb-8">
                        <h2 class="text-2xl font-bold mb-6">Recent Orders</h2>

                        @if($recentOrders->count() > 0)
                            <div class="space-y-4">
                                @foreach($recentOrders as $order)
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-black rounded-lg flex items-center justify-center">
                                                <i class="fas fa-box text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold">Order #{{ $order->order_number }}</h4>
                                                <p class="text-gray-600 text-sm">${{ $order->total_amount }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                                    {{ ucfirst($order->status) }}
                                </span>
                                            <p class="text-gray-600 text-sm mt-1">{{ $order->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-600">No orders yet.</p>
                        @endif

                        <div class="text-center mt-6">
                            <a href="{{ route('profile.orders') }}"
                               class="text-black hover:underline font-semibold">
                                View All Orders →
                            </a>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <h2 class="text-2xl font-bold mb-6">Quick Actions</h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="{{ route('shop') }}"
                               class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="w-12 h-12 bg-black rounded-lg flex items-center justify-center">
                                    <i class="fas fa-shopping-cart text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Continue Shopping</h4>
                                    <p class="text-gray-600 text-sm">Explore new Y2K fashion</p>
                                </div>
                            </a>

                            <a href="{{ route('profile.wishlist') }}"
                               class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="w-12 h-12 bg-gray-800 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-heart text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">View Wishlist</h4>
                                    <p class="text-gray-600 text-sm">Check saved items</p>
                                </div>
                            </a>

                            <a href="{{ route('profile.account') }}"
                               class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="w-12 h-12 bg-gray-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-user-edit text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Edit Profile</h4>
                                    <p class="text-gray-600 text-sm">Update your info</p>
                                </div>
                            </a>

                            <a href="{{ route('profile.address') }}"
                               class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="w-12 h-12 bg-gray-400 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-map-marker-alt text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Manage Address</h4>
                                    <p class="text-gray-600 text-sm">Update shipping info</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
