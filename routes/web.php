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

// Artikel routes (static)
Route::get('/artikel', fn() => view('artikel.artikel-index'))->name('artikel.index');
Route::get('/artikel/nutritious-food-article', fn() => view('artikel.nutritious-food-article'))->name('artikel.show');
Route::get('/artikel/{slug}', function ($slug) {
    $views = [
        'makanan-bergizi-untuk-imunitas' => 'artikel.nutritious-food-article',
        'gaya-hidup-sehat'               => 'artikel.healthy-lifestyle-article',
        'tidur-cukup-untuk-kesehatan'    => 'artikel.getting-enough-sleep-article',
    ];
    abort_unless(isset($views[$slug]), 404);
    return view($views[$slug]);
})->name('artikel.show');



require __DIR__.'/auth.php';