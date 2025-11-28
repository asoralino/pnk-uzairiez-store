<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PNK Uzairiez - Y2K Fashion')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('uploads/logo/UZR-Black2.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('uploads/logo/UZR-Black2.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('uploads/logo/UZR-Black2.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('uploads/logo/UZR-Black2.png') }}">
    <meta name="theme-color" content="#000000">
    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Scripts - Load before Vite -->
    <script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/spa-navigation.js'])

    @stack('styles')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .scrolling-banner { animation: scroll 30s linear infinite; }
        @keyframes scroll { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }
        /* SPA Transition */
        #main-content {
            transition: opacity 0.15s ease-in-out;
        }

        /* Marquee Animation */
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .animate-marquee {
            animation: marquee 25s linear infinite;
            display: inline-block;
            white-space: nowrap;
        }

        /* Loading Bar Animation */
        @keyframes loading {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(400%); }
        }

        /* Mobile Menu Slide */
        #mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
        }

        #mobile-menu.show {
            max-height: 600px;
        }

        /* Search Overlay Fade */
        #search-overlay {
            transition: opacity 0.2s ease-in-out;
        }

        #search-overlay.show {
            display: flex !important;
            opacity: 1;
        }

        /* Cart Badge Pulse */
        .cart-count {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Active Nav Link */
        nav a.active {
            color: #000 !important;
            font-weight: 700;
            border-bottom: 2px solid #000;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50">
<!-- Announcement Banner -->
<div class="bg-black text-white py-2 overflow-hidden">
    <div class="animate-marquee whitespace-nowrap flex">
        <span class="mx-8">This is Real NO Scam!</span>
        <span class="mx-8">This is Pin Norm Knea</span>
        <span class="mx-8">UZAIRIEZ</span>
        <span class="mx-8">Get Your Hype Clothes</span>
        <span class="mx-8">Could be Us If You Fit</span>
        <span class="mx-8">This is Real NO Scam!</span>
        <span class="mx-8">This is Pin Norm Knea</span>
        <span class="mx-8">UZAIRIEZ</span>
        <span class="mx-8">Get Your Hype Clothes</span>
        <span class="mx-8">Could be Us If You Fit</span>
    </div>
</div>

<!-- Navigation -->
<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <img src="{{ asset('uploads/logo/UzrLogoChrome0.png') }}" alt="PNK Uzairiez Logo" class="h-55 w-20" onerror="this.style.display='none'">
                <div>
                    <div class="text-2xl font-bold text-black">PNK UZAIRIEZ</div>
                    <div class="text-xs text-gray-600">Pin Norm Knea Store</div>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('shop') }}" class="text-gray-600 hover:text-black transition-colors">All Products</a>
                <a href="{{ route('shop') }}?category=1" class="text-gray-600 hover:text-black transition-colors no-spa">Tops</a>
                <a href="{{ route('shop') }}?category=2" class="text-gray-600 hover:text-black transition-colors no-spa">Bottoms</a>
                <a href="{{ route('shop') }}?category=3" class="text-gray-600 hover:text-black transition-colors no-spa">Dresses</a>
                <a href="{{ route('shop') }}?category=4" class="text-gray-600 hover:text-black transition-colors no-spa">Accessories</a>
                <a href="{{ route('shop') }}?category=6" class="text-gray-600 hover:text-black transition-colors no-spa">Jeans</a>
            </div>

            <!-- Right Side Icons -->
            <div class="flex items-center space-x-6">
                <button id="search-toggle" class="text-gray-600 hover:text-black">
                    <i class="fas fa-search text-xl"></i>
                </button>

                @auth
                    <div class="relative" id="user-dropdown">
                        <button id="user-dropdown-button" class="flex items-center space-x-2 text-gray-600 hover:text-black">
                            <i class="fas fa-user text-xl"></i>
                            <span class="hidden md:inline text-sm">{{ Auth::user()->name }}</span>
                        </button>
                        <div id="user-dropdown-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 border border-gray-100">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-800 hover:bg-gray-100">
                                <i class="fas fa-home mr-2"></i>Dashboard
                            </a>
                            <a href="{{ route('orders') }}" class="block px-4 py-2 text-sm text-gray-800 hover:bg-gray-100">
                                <i class="fas fa-shopping-bag mr-2"></i>Orders
                            </a>
                            <a href="{{ route('wishlist') }}" class="block px-4 py-2 text-sm text-gray-800 hover:bg-gray-100">
                                <i class="fas fa-heart mr-2"></i>Wishlist
                            </a>
                            <div class="border-t border-gray-100 mt-1 pt-1">
                                <form method="POST" action="{{ route('logout') }}" class="no-spa">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-black">
                        <i class="fas fa-user text-xl"></i>
                    </a>
                @endauth

                <a href="{{ route('cart') }}" class="relative text-gray-600 hover:text-black">
                    <i class="fas fa-shopping-bag text-xl"></i>
                    <span class="cart-count absolute -top-2 -right-2 bg-black text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                </a>

                <!-- Mobile Menu Toggle -->
                <button id="mobile-menu-toggle" class="md:hidden text-gray-600 hover:text-black">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden bg-white border-t border-gray-200">
        <div class="px-4 py-6 space-y-4">
            <div class="text-sm font-semibold text-gray-400 uppercase">Browse our collection</div>
            <a href="{{ route('shop') }}" class="block text-gray-800 hover:text-black py-2">All Products</a>
            <a href="{{ route('shop') }}?category=1" class="block text-gray-800 hover:text-black py-2 no-spa">Tops</a>
            <a href="{{ route('shop') }}?category=2" class="block text-gray-800 hover:text-black py-2 no-spa">Bottoms</a>
            <a href="{{ route('shop') }}?category=3" class="block text-gray-800 hover:text-black py-2 no-spa">Dresses</a>
            <a href="{{ route('shop') }}?category=4" class="block text-gray-800 hover:text-black py-2 no-spa">Accessories</a>

            <div class="border-t border-gray-200 pt-4 space-y-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="block text-gray-800 hover:text-black py-2">Dashboard</a>
                    <a href="{{ route('orders') }}" class="block text-gray-800 hover:text-black py-2">My Orders</a>
                    <a href="{{ route('cart') }}" class="block text-gray-800 hover:text-black py-2">
                        Cart <span class="cart-count bg-black text-white text-xs rounded-full px-2 py-1">0</span>
                    </a>
                    <a href="{{ route('wishlist') }}" class="block text-gray-800 hover:text-black py-2">Wishlist</a>
                    <form method="POST" action="{{ route('logout') }}" class="no-spa">
                        @csrf
                        <button type="submit" class="w-full text-left text-gray-800 hover:text-black py-2">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block text-gray-800 hover:text-black py-2">Login</a>
                @endauth
            </div>

            <div class="border-t border-gray-200 pt-4">
                <a href="#" class="block text-gray-800 hover:text-black py-2">About</a>
                <div class="flex space-x-4 pt-4">
                    <a href="#" class="text-gray-600 hover:text-black"><i class="fab fa-instagram text-xl"></i></a>
                    <a href="#" class="text-gray-600 hover:text-black"><i class="fab fa-tiktok text-xl"></i></a>
                    <a href="#" class="text-gray-600 hover:text-black"><i class="fab fa-twitter text-xl"></i></a>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Search Overlay -->
<div id="search-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-lg p-8 max-w-2xl w-full mx-4">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold">Search for Y2K fashion...</h3>
            <button id="search-close" class="text-gray-600 hover:text-black">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <form action="{{ route('shop') }}" method="GET" class="no-spa">
            <input type="text" name="search" placeholder="Search products..." class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-black">
        </form>
    </div>
</div>

<!-- Main Content Area (SPA navigation replaces content here) -->
<div id="main-content">
    @yield('content')
</div>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
            <h3 class="text-xl font-bold mb-4">PNK UZAIRIEZ</h3>
            <p class="text-gray-400">Your destination for Y2K and trendy fashion.</p>
        </div>
        <div>
            <h4 class="font-semibold mb-4">Quick Links</h4>
            <ul class="space-y-2">
                <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white">Home</a></li>
                <li><a href="{{ route('shop') }}" class="text-gray-400 hover:text-white">Shop</a></li>
                <li><a href="#" class="text-gray-400 hover:text-white">About</a></li>
                <li><a href="#" class="text-gray-400 hover:text-white">Contact</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold mb-4">Categories</h4>
            <ul class="space-y-2">
                <li><a href="{{ route('shop') }}?category=1" class="text-gray-400 hover:text-white no-spa">Tops</a></li>
                <li><a href="{{ route('shop') }}?category=2" class="text-gray-400 hover:text-white no-spa">Bottoms</a></li>
                <li><a href="{{ route('shop') }}?category=3" class="text-gray-400 hover:text-white no-spa">Dresses</a></li>
                <li><a href="{{ route('shop') }}?category=4" class="text-gray-400 hover:text-white no-spa">Accessories</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold mb-4">Follow Us</h4>
            <div class="flex space-x-4">
                <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram text-2xl"></i></a>
                <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-tiktok text-2xl"></i></a>
                <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter text-2xl"></i></a>
            </div>
        </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 mt-8 pt-8 border-t border-gray-800 text-center text-gray-400">
        <p>&copy; 2025 PNK Uzairiez. All rights reserved. By Potilino</p>
    </div>
</footer>

<!-- UI Scripts -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile menu toggle
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', function() {
                mobileMenu.classList.toggle('show');
            });
        }

        // User dropdown toggle (FIXED)
        const userDropdownButton = document.getElementById('user-dropdown-button');
        const userDropdownMenu = document.getElementById('user-dropdown-menu');

        if (userDropdownButton && userDropdownMenu) {
            userDropdownButton.addEventListener('click', function(e) {
                e.stopPropagation();
                userDropdownMenu.classList.toggle('hidden');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                const userDropdown = document.getElementById('user-dropdown');
                if (userDropdown && !userDropdown.contains(e.target)) {
                    userDropdownMenu.classList.add('hidden');
                }
            });

            // Don't close dropdown when clicking inside it
            userDropdownMenu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }

        // Search overlay toggle
        const searchToggle = document.getElementById('search-toggle');
        const searchOverlay = document.getElementById('search-overlay');
        const searchClose = document.getElementById('search-close');

        if (searchToggle) {
            searchToggle.addEventListener('click', function() {
                searchOverlay.classList.remove('hidden');
                searchOverlay.classList.add('flex', 'show');
            });
        }

        if (searchClose) {
            searchClose.addEventListener('click', function() {
                searchOverlay.classList.add('hidden');
                searchOverlay.classList.remove('flex', 'show');
            });
        }

        if (searchOverlay) {
            searchOverlay.addEventListener('click', function(e) {
                if (e.target === searchOverlay) {
                    searchOverlay.classList.add('hidden');
                    searchOverlay.classList.remove('flex', 'show');
                }
            });
        }
    });

    // Global function to update cart count (called from shop page)
    window.updateCartCount = async function() {
        try {
            const response = await axios.get('/cart/count');
            if (response.data && response.data.count !== undefined) {
                const cartCountElements = document.querySelectorAll('.cart-count');
                cartCountElements.forEach(el => {
                    el.textContent = response.data.count;
                });
            }
        } catch (error) {
            console.error('Failed to update cart count:', error);
        }
    };

    // Update cart count on page load
    window.updateCartCount();
</script>

@stack('scripts')
</body>
</html>
