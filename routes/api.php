<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;   

Route::get('/products', [OrderController::class, 'products']);
Route::get('/orders', [OrderController::class, 'orders']);
Route::post('/checkout', [OrderController::class, 'checkout']);
Route::post('/finalize-transaction', [OrderController::class, 'finalizeTransaction']);
