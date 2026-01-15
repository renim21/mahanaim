<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\JadwalIbadahController;
use App\Http\Controllers\Admin\SesiIbadahController;
use App\Http\Controllers\Admin\KursiController;
use App\Http\Controllers\Admin\JemaatController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\BookingController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => view('welcome'))->name('home');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', fn() => view('admin.dashboard'))->name('dashboard');

        Route::resource('jadwal-ibadah', JadwalIbadahController::class)->except(['show']);

        Route::get('jadwal-ibadah/{jadwal}/sesi', [SesiIbadahController::class, 'index'])->name('sesi.index');
        Route::post('jadwal-ibadah/{jadwal}/sesi', [SesiIbadahController::class, 'store'])->name('sesi.store');

        Route::get('sesi/{sesi}/kursi', [KursiController::class, 'index'])->name('kursi.index');

        // ===== DATA JEMAAT =====
        Route::resource('jemaat', JemaatController::class)->except(['show']);

        // ===== PENGUMUMAN ADMIN =====
        Route::get('pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
        Route::post('pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
        Route::delete('pengumuman/{id}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');
});

/*
|--------------------------------------------------------------------------
| JEMAAT
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:jemaat'])
    ->prefix('jemaat')
    ->name('jemaat.')
    ->group(function () {

        Route::get('/', [JemaatController::class, 'dashboard'])->name('dashboard');
        Route::get('/jadwal', [JemaatController::class, 'jadwal'])->name('jadwal');

        Route::get('/booking', [BookingController::class, 'listSesi'])->name('booking.list');
        Route::get('/booking/{sesi}', [BookingController::class, 'index'])->name('booking');
        Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
        Route::get('/riwayat-booking', [BookingController::class, 'riwayat'])->name('riwayat');

        Route::get('/pengumuman', [JemaatController::class, 'pengumuman'])->name('pengumuman');

        Route::get('/profil', function () {
            $jemaat = \App\Models\Jemaat::where('user_id', auth()->id())->first();
            return view('jemaat.profil', compact('jemaat'));
        })->name('profil');
});
