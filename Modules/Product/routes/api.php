<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\Admin\ProductController as AdminProduct;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['api'])->prefix('api')->group(function () {
    Route::apiResource('products', AdminProduct::class)->names('api.product');
});
