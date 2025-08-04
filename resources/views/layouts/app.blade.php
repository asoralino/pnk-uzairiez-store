<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PNK Uzairiez - Y2K Fashion Store')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('uploads/logo/UZR-Black2.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('uploads/logo/UZR-Black2.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('uploads/logo/UZR-Black2.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('uploads/logo/UZR-Black2.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#000000">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .scrolling-banner { animation: scroll 30s linear infinite; }
        @keyframes scroll { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }
        .hamburger { display: flex; flex-direction: column; width: 24px; height: 18px; justify-content: space-between; cursor: pointer; transition: all 0.3s; position: relative; z-index: 10000;}
        .hamburger span { display: block; height: 2px; width: 100%; background: #374151; border-radius: 1px; transition: all 0.3s ease; transform-origin: center;}
        .hamburger.active span:nth-child(1) { transform: rotate(45deg) translate(5px,5px);}
        .hamburger.active span:nth-child(2) { opacity:0;}
        .hamburger.active span:nth-child(3) { transform: rotate(-45deg) translate(7px,-6px);}
        .mobile-menu-overlay { position: fixed; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.5); z-index:9998; opacity:0; visibility:hidden; transition:.3s; backdrop-filter: blur(2px);}
        .mobile-menu-overlay.show { opacity:1; visibility:visible;}
        .mobile-menu-drawer { position: fixed; top:0; right:-100%; width:85vw; max-width:400px; height:100vh; background:white; z-index:9999; transition:right .3s cubic-bezier(.25,.46,.45,.94); overflow-y:auto; box-shadow:-10px 0 30px rgba(0,0,0,0.2);}
        .mobile-menu-drawer.show { right:0; }
        body.mobile-menu-open { overflow:hidden; position:fixed; width:100%;}
        .mobile-menu-item { display:flex; align-items:center; padding:16px 24px; color:#374151; text-decoration:none; font-weight:500; border-bottom:1px solid #f3f4f6; transition:all .2s; position:relative;}
        .mobile-menu-item:hover { background:#f9fafb; color:#000; transform:translateX(4px);}
        .mobile-menu-item i { width:24px; margin-right:16px; text-align:center; font-size:18px;}
        .mobile-menu-close { position:absolute; top:16px; right:16px; width:40px; height:40px; display:flex; align-items:center; justify-content:center; background:#f3f4f6; border:none; border-radius:50%; cursor:pointer; transition:all 0.2s; z-index:10001;}
        .mobile-menu-close:hover { background: #e5e7eb; transform:rotate(90deg);}
    </style>
    @stack('styles')
</head>
<body class="bg-white text-gray-900">
<div id="app">
    <!-- Scrolling Banner -->
    <div class="bg-black text-white py-2 overflow-hidden">
        <div class="scrolling-banner whitespace-nowrap">
            <span class="mx-8">This is Pin Norm Knea</span>
            <span class="mx-8">UZAIRIEZ</span>
            <span class="mx-8">Your Type Clothes</span>
            <span class="mx-8">This is Pin Norm Knea</span>
            <span class="mx-8">UZAIRIEZ</span>
            <span class="mx-8">Your Type Clothes</span>
        </div>
    </div>

    <!-- nav bar (with hamburger) -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50" ref="navigationRef">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="{{ route('home') }}" class="flex items-center">
                    <div class="w-16 h-16 md:w-20 md:h-20 mr-3 flex items-center justify-center">
                        <img src="{{ asset('uploads/logo/UZR-Chorme4.png') }}"
                             alt="PNK Uzairiez Logo"
                             class="w-full h-full object-contain"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="w-full h-full flex items-center justify-center text-black font-bold text-lg md:text-xl" style="display: none;">PU</div>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-xl md:text-2xl text-gray-900">PNK UZAIRIEZ</span>
                        <span class="text-xs md:text-sm text-gray-500 -mt-1">Pin Norm Knea Store</span>
                    </div>
                </a>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('shop') }}" class="text-gray-700 hover:text-black transition-colors font-medium">All Products</a>
                    <a href="{{ route('shop') }}?category=1" class="text-gray-700 hover:text-black transition-colors font-medium">Tops</a>
                    <a href="{{ route('shop') }}?category=2" class="text-gray-700 hover:text-black transition-colors font-medium">Bottoms</a>
                    <a href="{{ route('shop') }}?category=3" class="text-gray-700 hover:text-black transition-colors font-medium">Dresses</a>
                    <a href="{{ route('shop') }}?category=4" class="text-gray-700 hover:text-black transition-colors font-medium">Accessories</a>
                </div>
                <div class="flex items-center space-x-2">
                    <button @click="toggleSearch" class="text-gray-700 hover:text-black transition-colors p-2 rounded-lg hover:bg-gray-100" type="button">
                        <i class="fas fa-search text-lg"></i>
                    </button>
                    @auth
                        <div class="relative" ref="userMenuRef">
                            <button @click="toggleUserMenu" class="text-gray-700 hover:text-black transition-colors p-2 rounded-lg hover:bg-gray-100" type="button">
                                <i class="fas fa-user text-lg"></i>
                            </button>
                            <div v-show="showUserMenu"
                                 class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg py-2 z-50">
                                <a href="{{ route('profile.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">Dashboard</a>
                                <a href="{{ route('profile.orders') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">Orders</a>
                                <a href="{{ route('profile.wishlist') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">Wishlist</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-black transition-colors p-2 rounded-lg hover:bg-gray-100">
                            <i class="fas fa-user text-lg"></i>
                        </a>
                    @endauth
                    <a href="{{ route('cart') }}" class="text-gray-700 hover:text-black transition-colors relative p-2 rounded-lg hover:bg-gray-100">
                        <i class="fas fa-shopping-bag text-lg"></i>
                        <span v-if="cartCount > 0"
                              class="absolute -top-1 -right-1 bg-black text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-semibold">
                            @{{ cartCount }}
                        </span>
                    </a>
                    <!-- Hamburger Menu Button (MOBILE) -->
                    <button @click="toggleMobileMenu"
                            class="md:hidden p-3 rounded-lg hover:bg-gray-100 transition-colors relative z-50"
                            :class="{ 'bg-gray-100': showMobileMenu }"
                            type="button">
                        <div class="hamburger" :class="{ 'active': showMobileMenu }">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
        <!-- Search Bar -->
        <div v-show="showSearch" class="border-t border-gray-200 p-4 bg-gray-50">
            <div class="max-w-7xl mx-auto">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           placeholder="Search for Y2K fashion..."
                           class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 focus:outline-none focus:border-black focus:ring-2 focus:ring-black focus:ring-opacity-20 transition-all">
                    <button @click="toggleSearch"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-black transition-colors"
                            type="button">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Overlay and Drawer, right after nav for z-index stacking -->
    <div class="mobile-menu-overlay"
         :class="{ show: showMobileMenu }"
         @click="closeMobileMenu"
         v-if="showMobileMenu"></div>
    <div class="mobile-menu-drawer md:hidden"
         :class="{ show: showMobileMenu }"
         v-if="showMobileMenu || menuAnimating">

        <button class="mobile-menu-close" @click="closeMobileMenu" type="button">
            <i class="fas fa-times"></i>
        </button>
        <div class="p-6 border-b border-gray-200 pt-16">
            <h2 class="text-xl font-bold text-gray-900 mb-2">Menu</h2>
            <p class="text-sm text-gray-600">Browse our collection</p>
        </div>
        <div class="py-4">
            <a href="{{ route('shop') }}" class="mobile-menu-item" @click="handleMenuClick"><i class="fas fa-th-large text-blue-600"></i><span>All Products</span></a>
            <a href="{{ route('shop') }}?category=1" class="mobile-menu-item" @click="handleMenuClick"><i class="fas fa-tshirt text-green-600"></i><span>Tops</span></a>
            <a href="{{ route('shop') }}?category=2" class="mobile-menu-item" @click="handleMenuClick"><i class="fas fa-female text-pink-600"></i><span>Bottoms</span></a>
            <a href="{{ route('shop') }}?category=3" class="mobile-menu-item" @click="handleMenuClick"><i class="fas fa-images text-purple-600"></i><span>Dresses</span></a>
            <a href="{{ route('shop') }}?category=4" class="mobile-menu-item" @click="handleMenuClick"><i class="fas fa-fire text-orange-600"></i><span>Accessories</span></a>
            <div class="my-4 border-t border-gray-200"></div>
            @auth
                <a href="{{ route('profile.dashboard') }}" class="mobile-menu-item" @click="handleMenuClick"><i class="fas fa-user text-indigo-600"></i><span>Dashboard</span></a>
                <a href="{{ route('profile.orders') }}" class="mobile-menu-item" @click="handleMenuClick"><i class="fas fa-box text-amber-600"></i><span>My Orders</span></a>
                <a href="{{ route('cart') }}" class="mobile-menu-item" @click="handleMenuClick"><i class="fas fa-shopping-cart text-red-600"></i><span>Cart</span>
                    <span v-if="cartCount > 0" class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">@{{ cartCount }}</span>
                </a>
                <a href="{{ route('profile.wishlist') }}" class="mobile-menu-item" @click="handleMenuClick"><i class="fas fa-heart text-pink-600"></i> <span>Wishlist</span></a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="mobile-menu-item w-full text-left" @click="handleMenuClick">
                        <i class="fas fa-sign-out-alt text-gray-600"></i><span>Logout</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="mobile-menu-item" @click="handleMenuClick"><i class="fas fa-sign-in-alt text-green-600"></i><span>Login</span></a>
            @endauth
            <a href="#" class="mobile-menu-item" @click="handleMenuClick"><i class="fas fa-info-circle text-gray-600"></i><span>About</span></a>
        </div>
        <div class="p-6 border-t border-gray-200">
            <p class="text-sm font-semibold text-gray-600 mb-4">Follow Us</p>
            <div class="flex space-x-4">
                <a href="https://www.instagram.com/_8thjan.shino/"
                   class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-full flex items-center justify-center hover:scale-110 transition-transform">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://www.tiktok.com/@asora_lino"
                   class="w-10 h-10 bg-black text-white rounded-full flex items-center justify-center hover:scale-110 transition-transform">
                    <i class="fab fa-tiktok"></i>
                </a>
                <a href="#"
                   class="w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center hover:scale-110 transition-transform">
                    <i class="fab fa-twitter"></i>
                </a>
            </div>
        </div>
    </div>

    <main>
        @yield('content')
    </main>
    <footer class="bg-gray-100 mt-20">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="font-bold text-lg mb-4">PNK UZAIRIEZ</h3>
                    <p class="text-gray-600">Your destination for Y2K and trendy fashion.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-600">
                        <li><a href="{{ route('home') }}" class="hover:text-black transition-colors">Home</a></li>
                        <li><a href="{{ route('shop') }}" class="hover:text-black transition-colors">Shop</a></li>
                        <li><a href="#" class="hover:text-black transition-colors">About</a></li>
                        <li><a href="#" class="hover:text-black transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Categories</h4>
                    <ul class="space-y-2 text-gray-600">
                        <li><a href="{{ route('shop') }}?category=1" class="hover:text-black transition-colors">Tops</a></li>
                        <li><a href="{{ route('shop') }}?category=2" class="hover:text-black transition-colors">Bottoms</a></li>
                        <li><a href="{{ route('shop') }}?category=3" class="hover:text-black transition-colors">Dresses</a></li>
                        <li><a href="{{ route('shop') }}?category=4" class="hover:text-black transition-colors">Accessories</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="https://www.instagram.com/_8thjan.shino/" class="text-gray-600 hover:text-black transition-colors"><i class="fab fa-instagram text-xl"></i></a>
                        <a href="https://www.tiktok.com/@asora_lino" class="text-gray-600 hover:text-black transition-colors"><i class="fab fa-tiktok text-xl"></i></a>
                        <a href="https://www.instagram.com/_8thjan.shino/" class="text-gray-600 hover:text-black transition-colors"><i class="fab fa-twitter text-xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-300 mt-8 pt-8 text-center text-gray-600">
                <p>&copy; 2025 PNK Uzairiez. All rights reserved. By Potilino</p>
            </div>
        </div>
    </footer>
</div>
<script>
    const { createApp } = Vue;
    axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    window.cartStore = Vue.reactive({ count: 0 });
    const app = createApp({
        data() {
            return {
                showMobileMenu: false,
                showSearch: false,
                showUserMenu: false,
                cartCount: 0,
                isLoading: false,
                menuAnimating: false
            }
        },
        methods: {
            toggleMobileMenu() {
                this.menuAnimating = true;
                this.showMobileMenu = !this.showMobileMenu;
                if (this.showMobileMenu) {
                    this.showSearch = false;
                    this.showUserMenu = false;
                    document.body.classList.add('mobile-menu-open');
                } else {
                    document.body.classList.remove('mobile-menu-open');
                }
                setTimeout(() => { this.menuAnimating = false; }, 300);
            },
            closeMobileMenu() {
                this.showMobileMenu = false;
                document.body.classList.remove('mobile-menu-open');
            },
            handleMenuClick() {
                this.closeMobileMenu();
            },
            toggleSearch() {
                this.showSearch = !this.showSearch;
                if (this.showSearch) {
                    this.showMobileMenu = false;
                    this.showUserMenu = false;
                }
            },
            toggleUserMenu() {
                this.showUserMenu = !this.showUserMenu;
                if (this.showUserMenu) {
                    this.showMobileMenu = false;
                    this.showSearch = false;
                }
            },
            closeUserMenu() {
                this.showUserMenu = false;
            },
            async updateCartCount() {
                try {
                    const response = await axios.get('/cart/count');
                    this.cartCount = response.data.count || 0;
                    window.cartStore.count = this.cartCount;
                } catch (error) {
                    this.cartCount = 0;
                    window.cartStore.count = 0;
                }
            },
            async addToCart(productId, quantity = 1, size = 'M', color = 'Default') {
                if (this.isLoading) return false;
                this.isLoading = true;
                try {
                    const response = await axios.post('/cart/add', { product_id: productId, quantity, size, color });
                    if (response.data.success) {
                        this.cartCount = response.data.cart_count || (this.cartCount + quantity);
                        window.cartStore.count = this.cartCount;
                        Swal.fire({
                            icon: 'success',
                            title: 'Added to Cart!',
                            text: response.data.message || 'Product added',
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                        window.dispatchEvent(new CustomEvent('cartUpdated', { detail: { count: this.cartCount }}));
                        return true;
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: response.data.message || 'Error adding to cart' });
                        return false;
                    }
                } catch (error) {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to add item to cart. Please try again.' });
                    return false;
                } finally {
                    this.isLoading = false;
                }
            }
        },
        mounted() {
            this.updateCartCount();
            document.addEventListener('click', (e) => {
                const nav = this.$refs?.navigationRef;
                if (e.target.closest('.mobile-menu-drawer') || e.target.closest('.hamburger') || e.target.closest('button[type="button"]')) return;
                if (this.showUserMenu && !e.target.closest('.relative')) this.showUserMenu = false;
                if (this.showMobileMenu && !(nav && nav.contains(e.target))) this.closeMobileMenu();
            });
            window.addEventListener('cartUpdated', (e) => {
                this.cartCount = e.detail.count;
                window.cartStore.count = e.detail.count;
            });
            window.addEventListener('resize', () => { if (window.innerWidth >= 768) { this.closeMobileMenu(); }});
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    this.showMobileMenu = false;
                    this.showSearch = false;
                    this.showUserMenu = false;
                    document.body.classList.remove('mobile-menu-open');
                }
            });
        }
    });
    app.config.globalProperties.$addToCart = function(productId, quantity = 1, size = 'M', color = 'Default') {
        return this.addToCart(productId, quantity, size, color);
    };
    window.addToCart = function(productId, quantity = 1, size = 'M', color = 'Default') {
        const vueApp = document.querySelector('#app').__vue_app__;
        if (vueApp) return vueApp._instance.ctx.addToCart(productId, quantity, size, color);
    };
    app.mount('#app');
</script>
@stack('scripts')
</body>
</html>
