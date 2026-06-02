<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ParameterController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductGroupController;
use App\Http\Middleware\IsAdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->prefix('admin')
    ->middleware(['auth', IsAdminMiddleware::class]);
Route::prefix('admin')->name('admin.')->middleware(['auth', IsAdminMiddleware::class])->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('parameters', ParameterController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('product-groups', ProductGroupController::class)
        ->parameters(['product-groups' => 'productGroup']);
    Route::get('/products/{product}/children', [ProductController::class, 'indexChild'])->name('products.children.index');
    Route::get('/products/{product}/children/create', [ProductController::class, 'createChild'])->name('products.children.create');
});
