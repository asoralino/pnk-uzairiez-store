<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;

// Public routes (accessible to everyone)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{id}', [ShopController::class, 'show'])->name('product.show');
Route::get('/search', [ShopController::class, 'search'])->name('search');
Route::get('/category/{slug}', [ShopController::class, 'category'])->name('category');

// Cart routes (accessible to guests and logged-in users)
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/cart/count', [CartController::class, 'getCartCount'])->name('cart.count');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{cartKey}', [CartController::class, 'remove'])->name('cart.remove');

/*
|--------------------------------------------------------------------------
| Frontend Auth Routes (Guest - NOT logged in)
|--------------------------------------------------------------------------
| ✅ Uses 'guest:web' middleware
*/
Route::middleware('guest:web')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Frontend Protected Routes (User - logged in via 'web' guard)
|--------------------------------------------------------------------------
| ✅ Uses 'auth:web' middleware - ONLY for logged-in users
*/
Route::middleware('auth:web')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Checkout routes
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::post('/checkout/check-khqr-status', [CheckoutController::class, 'checkKHQRStatus'])->name('checkout.check-khqr-status');
    // Refresh KHQR
    Route::post('/checkout/refresh-khqr', [CheckoutController::class, 'refreshKHQR'])->middleware('auth')->name('checkout.refresh-khqr');

    Route::post('/checkout/cancel', [CheckoutController::class, 'cancelOrder'])->name('checkout.cancel');
    Route::get('/invoice/{id}', [CheckoutController::class, 'invoice'])->name('invoice');

    // Dashboard
    Route::get('/dashboard', [ProfileController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'dashboard'])->name('profile.dashboard');

    // Orders
    Route::get('/orders', [ProfileController::class, 'orders'])->name('orders');
    Route::delete('/orders/{order}', [ProfileController::class, 'destroyOrder'])->name('orders.destroy');
    Route::get('/profile/orders', [ProfileController::class, 'orders'])->name('profile.orders');

    // Address
    Route::get('/profile/address', [ProfileController::class, 'address'])->name('profile.address');
    Route::post('/profile/address', [ProfileController::class, 'updateAddress'])->name('profile.address.update');

    // Account Settings
    Route::get('/profile/account', [ProfileController::class, 'account'])->name('profile.account');
    Route::post('/profile/account', [ProfileController::class, 'updateAccount'])->name('profile.account.update');

    // Wishlist
    Route::get('/wishlist', [ProfileController::class, 'wishlist'])->name('wishlist');
    Route::get('/profile/wishlist', [ProfileController::class, 'wishlist'])->name('profile.wishlist');
    Route::post('/profile/wishlist/add', [ProfileController::class, 'addToWishlist'])->name('wishlist.add');
    Route::delete('/profile/wishlist/remove/{id}', [ProfileController::class, 'removeFromWishlist'])->name('wishlist.remove');
});
