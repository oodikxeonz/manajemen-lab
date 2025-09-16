<?php

use App\Http\Controllers\FormController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman welcome (daftar barang, bisa tanpa login)
Route::get('/', [BarangController::class, 'welcome'])->name('welcome');

// Dashboard (butuh login)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [BarangController::class, 'index'])->name('dashboard');

    // Resource full untuk barang
    Route::resource('barang', BarangController::class);

    // Resource untuk form peminjaman
    Route::resource('form', FormController::class);

    // Tambahan route untuk approve & decline
    Route::patch('/form/{id}/approve', [FormController::class, 'approve'])->name('form.approve');
    Route::patch('/form/{id}/decline', [FormController::class, 'decline'])->name('form.decline');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Form peminjaman bisa tanpa login
Route::get('/form/create/{barang}', [FormController::class, 'create'])->name('form.create');
Route::post('/form', [FormController::class, 'store'])->name('form.store');

require __DIR__.'/auth.php';
