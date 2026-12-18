<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ParameterController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductGroupController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WarehouseController;
use App\Http\Middleware\IsAdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', IsAdminMiddleware::class])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::resource('parameters', ParameterController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('product-groups', ProductGroupController::class)
        ->parameters(['product-groups' => 'productGroup']);
    Route::get('/products/{product}/children', [ProductController::class, 'indexChild'])->name('products.children.index');
    Route::post('/products/{product}/replicate', [ProductController::class, 'replicate'])->name('products.replicate');
    Route::resource('users', UserController::class);
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('deliveries/{delivery}/send', [DeliveryController::class, 'send'])->name('deliveries.send');
    Route::post('deliveries/{delivery}/set-ready', [DeliveryController::class, 'setReady'])->name('deliveries.set-ready');
    Route::resource('warehouses', WarehouseController::class);
});
