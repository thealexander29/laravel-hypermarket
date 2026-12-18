<?php

use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CategoryController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\OrderController;
use App\Http\Controllers\Client\ProductController;
use App\Http\Controllers\Client\RegionController;
use App\Http\Controllers\Client\TransactionController;
use App\Http\Middleware\CanChangeCartMiddleware;
use App\Http\Middleware\CanStoreOrderMiddleware;
use App\Http\Middleware\IsPersonalOrderMiddleware;
use App\Http\Middleware\IsPersonalTransactionMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('dashboard');
Route::name('client.')->group(function () {
    Route::middleware('auth')->group(function () {
        Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');
        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
        Route::get('carts', [CartController::class, 'index'])->name('carts.index');
        Route::post('carts', [CartController::class, 'store'])->name('carts.store');
        Route::group(['middleware' => CanChangeCartMiddleware::class], function () {
            Route::patch('carts/{cart}', [CartController::class, 'update'])->name('carts.update');
            Route::delete('carts/{cart}', [CartController::class, 'destroy'])->name('carts.destroy');
        });
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('orders/calculate', [OrderController::class, 'calculate'])->name('orders.calculate');
        Route::group(['middleware' => CanStoreOrderMiddleware::class], function () {
            Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
        });
        Route::group(['middleware' => IsPersonalOrderMiddleware::class], function () {
            Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
            Route::get('orders/{order}/transactions', [OrderController::class, 'indexTransaction'])->name('orders.transactions.index');
        });
        Route::group(['middleware' => IsPersonalTransactionMiddleware::class], function () {
            Route::post('transactions/{transaction}/pay', [TransactionController::class, 'pay'])->name('transactions.pay');
        });
        Route::post('regions', [RegionController::class, 'search'])->name('regions.search');
        Route::post('regions/{region}', [RegionController::class, 'save'])->name('regions.save');
    });
    Route::post('/transactions/callbacks', [TransactionController::class, 'callback']);
});
