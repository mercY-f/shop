<?php

use Illuminate\Support\Facades\Route;
use Webprog\Shop\Http\Controllers\CategoryController;
use Webprog\Shop\Http\Controllers\SupplierController;
use Webprog\Shop\Http\Controllers\ProductController;
use Webprog\Shop\Http\Controllers\CustomerController;
use Webprog\Shop\Http\Controllers\WarehouseController;
use Webprog\Shop\Http\Controllers\OrderController;

// Маршруты подключены через ShopServiceProvider в группе web с префиксом и именем 'shop.'

Route::resource('categories', CategoryController::class);
Route::resource('suppliers', SupplierController::class);
Route::resource('products', ProductController::class);
Route::resource('customers', CustomerController::class);
Route::resource('warehouses', WarehouseController::class);
Route::resource('orders', OrderController::class);

// Дополнительный маршрут для тестирования фасадов
Route::get('test-facades', function () {
    return view('shop::test-facades');
})->name('test-facades');
