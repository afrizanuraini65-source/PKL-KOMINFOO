<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Autentikasi (khusus 5 anggota PKL, tanpa registrasi publik)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
    Route::redirect('/lupa-kata-sandi', '/login');
});

/*
|--------------------------------------------------------------------------
| Area Anggota PKL (hak akses setara & transparan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    // Presensi bersama + aksi pribadi
    Route::get('/presensi', [PresenceController::class, 'index'])->name('presensi.index');
    Route::post('/presensi/check-in', [PresenceController::class, 'checkIn'])->name('presensi.check-in');
    Route::post('/presensi/check-out', [PresenceController::class, 'checkOut'])->name('presensi.check-out');
    Route::post('/presensi/status', [PresenceController::class, 'storeStatus'])->name('presensi.status');
    Route::put('/presensi/pengaturan', [PresenceController::class, 'updatePengaturan'])->name('presensi.pengaturan');
    Route::get('/presensi/{presence}/edit', [PresenceController::class, 'edit'])->name('presensi.edit');
    Route::put('/presensi/{presence}', [PresenceController::class, 'update'])->name('presensi.update');

    // Logbook bersama + cetak
    Route::get('/logbooks/cetak', [LogbookController::class, 'cetak'])->name('logbooks.cetak');
    Route::resource('logbooks', LogbookController::class);

    // Profil anggota
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
