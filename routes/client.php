<?php

use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CategoryController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\OrderController;
use App\Http\Controllers\Client\ProductController;
use App\Http\Controllers\Client\TransactionController;
use App\Http\Middleware\IsPersonalOrderMiddleware;
use Illuminate\Support\Facades\Route;

Route::name('client.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home.index');
    Route::post('/transactions/callbacks', [TransactionController::class, 'callback']);
    Route::middleware('auth')->group(function () {
        Route::get('products', [ProductController::class, 'index'])->name('products.index');
        Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');
        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
        Route::resource('carts', CartController::class);
        Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
        Route::group(['middleware' => IsPersonalOrderMiddleware::class], function () {
            Route::get('orders/{order}/transactions/create', [OrderController::class, 'createTransaction'])->name('orders.transactions.create');
            Route::post('orders/{order}/transactions', [OrderController::class, 'storeTransaction'])->name('orders.transactions.store');
        });
    });
});
