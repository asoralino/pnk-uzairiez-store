<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BackendControllers\Admin\AuthController;
use App\Http\Controllers\BackendControllers\Admin\DashboardController;
use App\Http\Controllers\BackendControllers\CategoryController;
use App\Http\Controllers\BackendControllers\InventoryController;
use App\Http\Controllers\BackendControllers\OrderController;
use App\Http\Controllers\BackendControllers\ProductController;
use App\Http\Controllers\BackendControllers\ProfileController;
use App\Http\Controllers\BackendControllers\CouponController;

/*
|--------------------------------------------------------------------------
| Admin Guest Routes (NOT logged in)
|--------------------------------------------------------------------------
| ✅ Uses Laravel's built-in 'guest:admin' middleware
*/
Route::prefix('admin')->name('admin.')->middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
//    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
//    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

/*
|--------------------------------------------------------------------------
| Admin Protected Routes (logged in via 'admin' guard)
|--------------------------------------------------------------------------
| ✅ Uses 'admin' middleware
*/
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile Management
    // Profile Management
    // Profile Management
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::post('/update', [ProfileController::class, 'update'])->name('update');
        Route::post('/update-password', [ProfileController::class, 'updatePassword'])->name('update-password');
    });


    // Products CRUD
    Route::prefix('general/products')->name('general.products.')->group(function () {
        Route::get('/list', [ProductController::class, 'index'])->name('list');
        Route::post('/store', [ProductController::class, 'store'])->name('store');
        Route::delete('/images/{imageId}', [ProductController::class, 'deleteProductImage'])->name('delete-image');
        Route::get('/{product}/detail', [ProductController::class, 'detail'])->name('detail');
        Route::post('/{product}/upload-images', [ProductController::class, 'uploadAdditionalImages'])->name('upload-images');
        Route::post('/{product}/set-primary', [ProductController::class, 'setPrimaryImage'])->name('set-primary');
        Route::post('/{product}/toggle-featured', [ProductController::class, 'toggleFeatured'])->name('toggle-featured');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
        Route::get('/{product}', [ProductController::class, 'show'])->name('show');
    });

    // Category CRUD
    Route::prefix('general/category')->name('general.category.')->group(function () {
        Route::get('/list', [CategoryController::class, 'index'])->name('list');
        Route::post('/store', [CategoryController::class, 'store'])->name('store');
        Route::get('/{category}', [CategoryController::class, 'show'])->name('show');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    // Inventory
    Route::prefix('general/inventory')->name('general.inventory.')->group(function () {
        Route::get('/stocks', [InventoryController::class, 'index'])->name('stocks');
        Route::post('/{product}/update-stock', [InventoryController::class, 'updateStock'])->name('update-stock');
    });

    // Orders
    Route::prefix('general/orders')->name('general.orders.')->group(function () {
        Route::get('/list', [OrderController::class, 'index'])->name('list');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::get('/{order}/details', [OrderController::class, 'details'])->name('details');
        Route::get('/{order}/invoice', [OrderController::class, 'getInvoice'])->name('invoice');
        Route::post('/{order}/update-status', [OrderController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{order}', [OrderController::class, 'destroy'])->name('destroy');
    });

    // Coupons
    Route::prefix('coupons')->name('coupons.')->group(function () {
        Route::get('/', [CouponController::class, 'index'])->name('index');
        Route::post('/', [CouponController::class, 'store'])->name('store');
        Route::put('/{coupon}', [CouponController::class, 'update'])->name('update');
        Route::delete('/{coupon}', [CouponController::class, 'destroy'])->name('destroy');
        Route::post('/{coupon}/toggle-status', [CouponController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/generate-code', [CouponController::class, 'generateCode'])->name('generate-code');
        Route::get('/{coupon}/edit', [CouponController::class, 'edit'])->name('edit');
    });

    // Dynamic routes (MUST BE LAST)
    Route::get('/{first}/{second}/{third}', function ($first, $second, $third) {
        return view("backend.{$first}.{$second}.{$third}", ['title' => ucfirst($third)]);
    })->name('third');

    Route::get('/{first}/{second}', function ($first, $second) {
        return view("backend.{$first}.{$second}", ['title' => ucfirst($second)]);
    })->name('second');
});
