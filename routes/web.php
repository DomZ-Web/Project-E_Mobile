<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\ProfileController;

// Customer Dashboard Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/my-dashboard', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');
    Route::put('/my-dashboard/orders/{id}/location', [CustomerDashboardController::class, 'updateLocation'])->name('customer.orders.location');
});

// Storefront
Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/product/{id}', [ProductController::class, 'detail'])->name('product.detail');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/account', [ProfileController::class, 'edit'])->name('account.edit');
    Route::patch('/account/profile', [ProfileController::class, 'updateProfile'])->name('account.profile');
    Route::patch('/account/password', [ProfileController::class, 'updatePassword'])->name('account.password');
});

// Cart & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{productId}', [CartController::class, 'add'])->middleware('auth')->name('cart.add');
Route::get('/cart/remove/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/remove/{key}', [CartController::class, 'remove'])
    ->where('key', '.*')
    ->name('cart.remove');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkoutForm'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'processCheckout'])->name('checkout.process');
});

// Admin Dashboard
Route::middleware(['auth', 'admin']) // use your actual admin middleware alias
    ->prefix('dashboard')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/add-products', [DashboardController::class, 'createProduct'])->name('products.create');
        Route::post('/add-products', [DashboardController::class, 'storeProduct'])->name('products.store');

        Route::get('/products', [DashboardController::class, 'products'])->name('products');
        Route::post('/products/{id}/update-stock', [DashboardController::class, 'updateStock'])->name('products.stock');
        Route::delete('/products/{id}', [DashboardController::class, 'destroyProduct'])->name('products.destroy');

        Route::get('/products/{id}/variants', [DashboardController::class, 'manageVariants'])->name('variants');
        Route::post('/products/{id}/variants', [DashboardController::class, 'storeVariant'])->name('variants.store');
        Route::put('/variants/{id}', [DashboardController::class, 'updateVariant'])->name('variants.update');
        Route::delete('/variants/{id}', [DashboardController::class, 'deleteVariant'])->name('variants.delete');

        Route::put('/orders/{id}/status', [DashboardController::class, 'updateOrderStatus'])->name('orders.status');
        Route::post('/orders/{id}/confirm-payment', [DashboardController::class, 'confirmOrderAndPayment'])->name('orders.confirm_payment');
        Route::post('/orders/{id}/complete-delivery', [DashboardController::class, 'completeDelivery'])->name('orders.complete_delivery');
    });
    
Route::get('/brand/{brand}', [ProductController::class, 'byBrand'])->name('products.brand');