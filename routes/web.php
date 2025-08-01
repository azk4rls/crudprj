<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('auth.login');
});

// Route untuk Dashboard asli
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route untuk semua fitur CRUD Produk
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('produk', ProdukController::class);
    
    Route::post('order/{produk}', [OrderController::class, 'store'])->name('order.store');
    Route::delete('order/cancel/{produk}', [OrderController::class, 'cancel'])->name('order.cancel');
});

require __DIR__.'/auth.php';