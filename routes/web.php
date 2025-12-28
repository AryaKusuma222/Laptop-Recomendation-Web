<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\LaptopController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Depan (Landing Page)
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/laptop/{laptop}', [LandingController::class, 'show'])->name('laptop.detail');
Route::get('/explore', [LandingController::class, 'explore'])->name('laptop.explore');

// Dashboard User Biasa (Setelah Login)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route khusus Admin (Memakai Middleware 'admin' yang kita buat sebelumnya)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('laptops', LaptopController::class);
});

// Route Profile (Bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';