<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ScaleOrderController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [ProductController::class, 'index']);
Route::post('/add-product', [ProductController::class, 'store']);
Route::post('/add-to-cart', [CartController::class, 'addToCart']);
Route::get('/cart', [CartController::class, 'viewCart']);
Route::get('/place-order', [OrderController::class, 'placeOrder']);
Route::get('/scale-orders', [ScaleOrderController::class, 'index']);
Route::get('/scale-orders/create', [ScaleOrderController::class, 'create']);

Route::post('/scale-orders', [ScaleOrderController::class, 'store'])
    ->name('scale-orders.store');

Route::get('/scale-orders/report', [ScaleOrderController::class, 'report'])
    ->name('scale-orders.report');


Route::put('/scale-orders/{id}/status', [ScaleOrderController::class, 'updateStatus'])
    ->name('scale-orders.update-status');
