<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Catalog\CartController;
use App\Http\Controllers\Catalog\CatalogController;
use App\Http\Controllers\Catalog\InvoiceController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Redirect home page to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Role-based route dispatcher for standard dashboard routes
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('katalog.index');
})->middleware(['auth'])->name('dashboard');

// Authenticated User Routes (Catalog, Cart, Invoices, Profile)
Route::middleware(['auth'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Catalog
    Route::get('/katalog', [CatalogController::class, 'index'])->name('katalog.index');

    // Cart
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/{product}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{product}', [CartController::class, 'remove'])->name('cart.remove');

    // Invoices
    Route::get('/faktur', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/faktur/buat', [InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/faktur', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::get('/faktur/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
});

// Admin Routes (Auth + Admin Role)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
});

require __DIR__.'/auth.php';
