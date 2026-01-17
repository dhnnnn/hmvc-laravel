<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\Admin\ProductController as AdminProduct;
use Modules\Product\Http\Controllers\Public\ProductController as PublicProduct;

/*
|--------------------------------------------------------------------------
| Admin Routes - CRUD untuk Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('product', AdminProduct::class);
});

/*
|--------------------------------------------------------------------------
| Public Routes - Read Only untuk Semua User
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('products/public', [PublicProduct::class, 'index'])->name('product.public.index');
    Route::get('products/public/{id}', [PublicProduct::class, 'show'])->name('product.public.show');
});