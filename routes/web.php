<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;

// Public Brand Catalog & Olfactory Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');
Route::get('/journal', [JournalController::class, 'index'])->name('journal');
Route::get('/cart', [PageController::class, 'cart'])->name('cart');

// Private Client Account & Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Operations Routes
Route::middleware(['admin'])->group(function () {
    Route::get('/admin', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('/admin/products', \App\Http\Controllers\Admin\ProductController::class)->names('admin.products');
    Route::resource('/admin/journals', \App\Http\Controllers\Admin\JournalController::class)->names('admin.journals');
});
