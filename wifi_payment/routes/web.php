<?php

use App\Http\Controllers\BiilController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});



Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::middleware(AdminMiddleware::class)->group(function(){
        Route::resource('pelanggan', UserController::class);
        Route::resource('tagihan', BiilController::class);
        Route::patch('/history-pembayaran/{id}/status', [PaymentController::class, 'updateStatus'])->name('history-pembayaran.updateStatus');
    });
    Route::resource('history-pembayaran', PaymentController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
