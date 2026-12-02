<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

// Halaman utama adalah formulir yang digunakan pengunjung.
Route::get('/', [AdminController::class, 'create'])->name('home');
Route::post('/', [AdminController::class, 'storePublic'])->name('public.guestbook.store');

// Alihkan alamat lama ke halaman utama agar tautan lama tetap berfungsi.
Route::get('/isi-buku-tamu', function () {
    return redirect()->route('home');
})->name('public.guestbook.create');
Route::post('/isi-buku-tamu', [AdminController::class, 'storePublic'])->name('public.guestbook.store.legacy');
Route::get('/buku-tamu', function () {
    return redirect()->route('home');
})->name('guestbook.public');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->name('dashboard');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/datatamu', [AdminController::class, 'index'])->name('guestbook.index');
    Route::get('/datatamu/create', [AdminController::class, 'createAdmin'])->name('guestbook.create');
    Route::post('/datatamu', [AdminController::class, 'storeAdmin'])->name('guestbook.store');
    Route::get('/datatamu/{entry}/edit', [AdminController::class, 'editAdmin'])->name('guestbook.edit');
    Route::put('/datatamu/{entry}', [AdminController::class, 'updateAdmin'])->name('guestbook.update');
    Route::delete('/datatamu/{entry}', [AdminController::class, 'destroyAdmin'])->name('guestbook.destroy');

    // Alihkan alamat admin lama ke halaman kanonis.
    Route::get('/dashboard', function () {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/buku-tamu', function () {
        return redirect()->route('admin.guestbook.index');
    });
    Route::get('/isi-buku-tamu', function () {
        return redirect()->route('home');
    })->name('guestbook.form.legacy');
});
