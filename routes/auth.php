<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminController;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Google OAuth Routes
    Route::get('auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
    Route::get('auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout'); 

    Route::get('/resep', [PrescriptionController::class, 'index'])->name('resep.index');
    Route::post('/resep', [PrescriptionController::class, 'store'])->name('resep.store');

    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); 

    Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang');
    Route::post('/keranjang/{product}', [CartController::class, 'store'])->name('keranjang.store');
    Route::delete('/keranjang/bulk', [CartController::class, 'destroyBulk'])->name('keranjang.destroyBulk'); 
    Route::patch('/keranjang/{cart}', [CartController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{cart}', [CartController::class, 'destroy'])->name('keranjang.destroy'); 

    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/store', [OrderController::class, 'placeOrder'])->name('checkout.store'); 

    Route::get('/pesanan', [OrderController::class, 'myOrders'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [OrderController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{id}/cancel', [OrderController::class, 'cancel'])->name('pesanan.cancel');
    Route::patch('/pesanan/{id}/confirm', [OrderController::class, 'confirmReceived'])->name('pesanan.confirm');
    Route::patch('/pesanan/{id}/pay', [OrderController::class, 'markAsPaid'])->name('pesanan.pay'); // untuk tombol Bayar e-wallet 


    // Midtrans
    Route::get('/pesanan/{id}/pay', [OrderController::class, 'payPage'])->name('pesanan.pay.page');
    Route::post('/midtrans/callback', [OrderController::class, 'midtransCallback'])->name('midtrans.callback');
});

// Admin Routes (tambahkan middleware admin kamu)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Produk
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::patch('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'destroyProduct'])->name('products.destroy');

    // Pesanan
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::patch('/orders/{order}', [AdminController::class, 'updateOrderStatus'])->name('orders.update');

    // Resep
    Route::get('/prescriptions', [AdminController::class, 'prescriptions'])->name('prescriptions');
    Route::patch('/prescriptions/{prescription}', [AdminController::class, 'updatePrescription'])->name('prescriptions.update');
});
