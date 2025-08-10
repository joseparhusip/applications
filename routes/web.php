<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\ManualPasswordResetController;
use App\Http\Controllers\UtilityController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| File ini hanya berisi definisi rute. Semua logika bisnis
| telah dipindahkan ke dalam Class Controller masing-masing
| untuk menjaga kerapian dan mengikuti pola MVC.
|
*/

// RUTE PUBLIK (Bisa diakses siapa saja)
Route::get('/contact', [PageController::class, 'contact'])->name('contact.index');
Route::post('/contact/send', [PageController::class, 'sendContact'])->name('contact.send');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/design-custom', [PageController::class, 'customDesign'])->name('design.custom');

// =========================================================================
// RUTE YANG MEMERLUKAN LOGIN (AUTHENTICATED USER)
// =========================================================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Rute Utama & Produk
    Route::get('/', [ProductController::class, 'home'])->name('home');
    Route::get('/dashboard', fn() => redirect()->route('home'))->name('dashboard');
    Route::get('/shop', [ProductController::class, 'shop'])->name('shop');
    Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.detail');

    // Rute Keranjang Belanja (Cart)
    Route::prefix('cart')->name('cart.')->group(function() {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
        Route::post('/update/{cartItem}', [CartController::class, 'update'])->name('update');
        Route::post('/remove/{cartItem}', [CartController::class, 'remove'])->name('remove');
    });

    // Rute Checkout & Pesanan (Orders)
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout', [OrderController::class, 'placeOrder'])->name('checkout.placeOrder');
    Route::get('/order/success/{order}', [OrderController::class, 'success'])->name('order.success');
    Route::post('/order/{order}/upload-payment', [OrderController::class, 'uploadPayment'])->name('order.upload.payment');
    
    // Rute Riwayat Pesanan Pengguna
    Route::get('/orders', [OrderController::class, 'history'])->name('orders.index');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Rute Profil Pengguna
    Route::prefix('profile')->name('profile.')->group(function() {
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
    });

});

// =========================================================================
// RUTE AUTENTIKASI & UTILITAS
// =========================================================================

// Google OAuth
Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');

// Reset Password Manual
Route::get('/manual-reset-password', [ManualPasswordResetController::class, 'showForm'])->name('password.manual.form');
Route::post('/manual-reset-password', [ManualPasswordResetController::class, 'processReset'])->name('password.manual.update');

// Utilitas
Route::get('lang/{locale}', [UtilityController::class, 'switchLang'])->name('lang.switch');
Route::post('/check-email-availability', [UtilityController::class, 'checkEmail'])->name('email.check');


// =========================================================================
// RUTE KHUSUS UNTUK ADMIN
// =========================================================================
// Semua rute di dalam grup ini akan memiliki URL berawalan /admin,
// nama berawalan admin., dan dilindungi oleh middleware auth & is.admin
Route::middleware(['auth', 'is.admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    // Nama lengkap rute ini menjadi 'admin.dashboard'
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // CRUD Products
    // Ini akan membuat rute seperti 'admin.products.index', 'admin.products.create', dll.
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);

    // Users List
    // Nama lengkap rute ini menjadi 'admin.users.index'
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');

});

// Memuat rute autentikasi bawaan Laravel (login, register, dll.)
require __DIR__.'/auth.php';
require __DIR__.'/admin_auth.php';

// PERBAIKAN: Menghapus kurung kurawal } berlebih yang ada di sini