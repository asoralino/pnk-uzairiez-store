@extends('layouts.app')

@section('title', 'Address - PNK Uzairiez')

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
                               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-tachometer-alt"></i>
                                Dashboard
                            </a>
                            <a href="{{ route('profile.orders') }}"
                               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-shopping-bag"></i>
                                Orders
                            </a>
                            <a href="{{ route('profile.address') }}"
                               class="flex items-center gap-3 p-3 rounded-lg bg-black text-white font-semibold">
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
                    <h1 class="text-4xl font-bold mb-8">Shipping Address</h1>

                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                            <p class="text-green-800">{{ session('success') }}</p>
                        </div>
                    @endif

                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                        <form method="POST" action="{{ route('profile.address.update') }}">
                            @csrf

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                                    <textarea name="address" rows="3"
                                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-black focus:border-black">{{ old('address', $user->address) }}</textarea>
                                    @error('address')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                                    {{-- ✅ UPDATED: Changed from text input to select dropdown --}}
                                    <select name="city"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                                        <option value="" disabled {{ empty(old('city', $user->city)) ? 'selected' : '' }}>Select City</option>
                                        @foreach($cities as $city)
                                            <option value="{{ $city }}" {{ (old('city', $user->city ?? '') == $city) ? 'selected' : '' }}>
                                                {{ $city }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('city')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Postal Code</label>
                                    <input type="text" name="postal_code"
                                           value="{{ old('postal_code', $user->postal_code) }}"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                                    @error('postal_code')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-black focus:border-black">
                                    @error('phone')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-6">
                                <button type="submit"
                                        class="bg-black text-white font-semibold py-3 px-8 rounded-lg hover:bg-gray-800 transition-colors">
                                    Update Address
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
