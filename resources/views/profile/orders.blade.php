@extends('layouts.app')

@section('title', 'My Orders - PNK Uzairiez')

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
                        <a href="{{ route('profile.orders') }}" class="flex items-center gap-3 p-3 rounded-lg bg-black text-white font-semibold">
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
                        <a href="{{ route('profile.wishlist') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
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
                <h1 class="text-4xl font-bold mb-8">My Orders</h1>
                
                @if($orders->count() > 0)
                <div class="space-y-6">
                    @foreach($orders as $order)
                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-semibold">Order #{{ $order->order_number }}</h3>
                                <p class="text-gray-600">Placed on {{ $order->created_at->format('M d, Y') }}</p>
                            </div>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        
                        <div class="border-t border-gray-200 pt-4">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-gray-600">Total: <span class="font-semibold text-black">${{ $order->total_amount }}</span></p>
                                    <p class="text-gray-600 text-sm">{{ $order->items->count() }} item(s)</p>
                                </div>
                                <div class="space-x-2">
                                    <a href="{{ route('invoice', $order->id) }}" 
                                       class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition-colors text-sm">
                                        View Invoice
                                    </a>
                                    @if($order->status === 'pending')
                                    <button class="border border-red-500 text-red-500 px-4 py-2 rounded-lg hover:bg-red-50 transition-colors text-sm">
                                        Cancel Order
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="mt-8">
                    {{ $orders->links() }}
                </div>
                @else
                <div class="text-center py-12">
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-12">
                        <i class="fas fa-shopping-bag text-6xl text-gray-400 mb-6"></i>
                        <h2 class="text-2xl font-bold text-gray-600 mb-4">No orders yet</h2>
                        <p class="text-gray-500 mb-8">You haven't placed any orders yet.</p>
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
