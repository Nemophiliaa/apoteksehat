<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('user.home');
})->name('home');

Route::get('/katalok', [ProductController::class, 'index'])->name('katalok');

Route::get('/keranjang', function () {
    return view('user.keranjang');
})->name('keranjang');

Route::get('/pesanan', function () {
    return view('user.pesanan');
})->name('pesanan'); 

Route::get('/produk/{product}', [ProductController::class, 'show'])
->name('product.show');  



require __DIR__.'/auth.php';