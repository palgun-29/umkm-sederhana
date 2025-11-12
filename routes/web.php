<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\ProductManager;
use App\Livewire\Admin\UserManager; // Impor UserManager
use App\Livewire\Admin\TransactionManager; // -- TAMBAHKAN INI
use App\Livewire\ProductPage;
use App\Livewire\ShoppingCart; // Impor ShoppingCart
use App\Livewire\CheckoutSuccessPage;
use App\Livewire\CheckoutPage;

// Rute Publik (Homepage)
Route::get('/', ProductPage::class)->name('home');

// Rute yang butuh login
Route::middleware(['auth'])->group(function () {

    // Halaman 'dashboard' kita ubah jadi halaman produk
    Route::get('/dashboard', ProductPage::class)->name('dashboard');

    // Rute Keranjang (yang kita tambahkan tadi)
    Route::get('/cart', ShoppingCart::class)->name('cart.index');

    Route::get('/checkout-success', CheckoutSuccessPage::class)->name('checkout.success');

    Route::get('/checkout', CheckoutPage::class)->name('checkout.index');

    // Grup Rute Admin
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/products', ProductManager::class)->name('products');
        Route::get('/users', UserManager::class)->name('users');
        Route::get('/transactions', TransactionManager::class)->name('transactions'); // -- TAMBAHKAN INI
    });
});

// PASTIKAN BARIS INI ADA DI PALING BAWAH
// Ini akan memuat rute 'login', 'register', dan 'profile'
require __DIR__ . '/auth.php';