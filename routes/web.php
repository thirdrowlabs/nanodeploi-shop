<?php

use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/products/{product}', [ShopController::class, 'show'])->name('product');
Route::get('/cart', [ShopController::class, 'cart'])->name('cart');
Route::post('/cart/{product}', [ShopController::class, 'add'])->name('cart.add')->middleware('throttle:60,1');
Route::patch('/cart/{product}', [ShopController::class, 'update'])->name('cart.update')->middleware('throttle:60,1');
Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [ShopController::class, 'placeOrder'])->name('checkout.place')->middleware('throttle:10,1');
Route::get('/orders/{reference}', [ShopController::class, 'thanks'])->name('thanks');
