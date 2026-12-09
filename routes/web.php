<?php

use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SetupController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'index'])->name('catalog');
Route::get('/buku/{buku}', [CatalogController::class, 'show'])->name('books.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah/{buku}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/{buku}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{buku}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/keranjang', [CartController::class, 'clear'])->name('cart.clear');

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->name('login.store');
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/keluar', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');

    Route::get('/pembayaran/{pesanan}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/pembayaran/{pesanan}/konfirmasi', [PaymentController::class, 'confirm'])
        ->name('payments.confirm');
    Route::get('/pembayaran/{pesanan}/bukti', [PaymentController::class, 'proof'])
        ->name('payments.proof');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::redirect('/', '/admin/buku');

    Route::get('/buku', [AdminBookController::class, 'index'])->name('books.index');
    Route::get('/buku/tambah', [AdminBookController::class, 'create'])->name('books.create');
    Route::post('/buku', [AdminBookController::class, 'store'])->name('books.store');
    Route::get('/buku/{buku}/edit', [AdminBookController::class, 'edit'])->name('books.edit');
    Route::put('/buku/{buku}', [AdminBookController::class, 'update'])->name('books.update');
    Route::delete('/buku/{buku}', [AdminBookController::class, 'destroy'])->name('books.destroy');

    Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{kategori}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{kategori}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
});

Route::get('/setup', [SetupController::class, 'index'])->name('setup');
Route::post('/setup/reset', [SetupController::class, 'reset'])->name('setup.reset');
