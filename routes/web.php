<?php

use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TransactionController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Etalase publik (pengunjung dan pelanggan)
Route::get('/', [ShopController::class, 'home'])->name('shop.home');
Route::get('/produk/{product}', [ShopController::class, 'show'])->name('shop.product');

// Setelah login: admin ke dashboard, pelanggan kembali ke etalase
Route::get('/dashboard', function (Request $request) {
    /** @var \App\Models\User|null $user */
    $user =$request->user();

    return $user?->isAdmin()
        ? view('dashboard')
        : redirect()->route('shop.home');
})->middleware(['auth', 'verified'])->name('dashboard');

// Semua akun yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Khusus pelanggan
Route::middleware(['auth', EnsureUserIsCustomer::class])->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/{product}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{product}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{transaction}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{transaction}/bukti', [OrderController::class, 'uploadProof'])->name('orders.proof');
    Route::patch('/pesanan/{transaction}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
});

// Khusus admin
Route::middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('customers', CustomerController::class)->except('show');

    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');

    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/report', [TransactionController::class, 'report'])->name('transactions.report');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

    Route::get('/pesanan-online', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/pesanan-online/{transaction}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::patch('/pesanan-online/{transaction}/konfirmasi', [AdminOrderController::class, 'confirm'])->name('admin.orders.confirm');
    Route::patch('/pesanan-online/{transaction}/batal', [AdminOrderController::class, 'cancel'])->name('admin.orders.cancel');
});

require __DIR__.'/auth.php';