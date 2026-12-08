<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pemimpin;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => Auth::check()
    ? redirect()->route(Auth::user()->homeRoute())
    : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
});

// Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('dashboard');
    Route::get('/riwayat', [ReportController::class, 'history'])->name('riwayat');
    Route::get('/laporan/buat', [ReportController::class, 'create'])->name('laporan.create');
    Route::post('/laporan', [ReportController::class, 'store'])->name('laporan.store');
});

// Detail laporan & foto bukti: semua role (mahasiswa dibatasi ke laporan sendiri di controller)
Route::middleware(['auth', 'role:mahasiswa,admin,pemimpin'])->group(function () {
    Route::get('/laporan/{report}', [ReportController::class, 'show'])->whereNumber('report')->name('laporan.show');
    Route::get('/foto/{report}', [ReportController::class, 'photo'])->whereNumber('report')->name('foto.show');
    Route::delete('/laporan/{report}', [ReportController::class, 'destroy'])->whereNumber('report')->name('laporan.destroy');
});

// Admin: satu pusat kerja "Laporan" (ringkasan + pengelolaan + rekap)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.laporan.index'))->name('dashboard');

    Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [Admin\ReportController::class, 'export'])->name('laporan.export');
    Route::get('/laporan/{report}/edit', [Admin\ReportController::class, 'edit'])
        ->whereNumber('report')->name('laporan.edit');
    Route::put('/laporan/{report}', [Admin\ReportController::class, 'update'])
        ->whereNumber('report')->name('laporan.update');
    Route::patch('/laporan/{report}/status', [Admin\ReportController::class, 'updateStatus'])
        ->whereNumber('report')->name('laporan.status');
    Route::delete('/laporan/{report}/foto', [Admin\ReportController::class, 'destroyPhoto'])
        ->whereNumber('report')->name('laporan.foto.destroy');
    Route::get('/rekapitulasi', fn () => redirect()->route('admin.laporan.index'))->name('rekapitulasi');

    Route::get('/gedung', [Admin\MasterDataController::class, 'buildings'])->name('gedung.index');
    Route::post('/gedung', [Admin\MasterDataController::class, 'storeBuilding'])->name('gedung.store');
    Route::put('/gedung/{building}', [Admin\MasterDataController::class, 'updateBuilding'])->name('gedung.update');
    Route::delete('/gedung/{building}', [Admin\MasterDataController::class, 'destroyBuilding'])->name('gedung.destroy');

    Route::get('/ruangan', [Admin\MasterDataController::class, 'rooms'])->name('ruangan.index');
    Route::post('/ruangan', [Admin\MasterDataController::class, 'storeRoom'])->name('ruangan.store');
    Route::put('/ruangan/{room}', [Admin\MasterDataController::class, 'updateRoom'])->name('ruangan.update');
    Route::delete('/ruangan/{room}', [Admin\MasterDataController::class, 'destroyRoom'])->name('ruangan.destroy');

    Route::get('/kategori', [Admin\MasterDataController::class, 'categories'])->name('kategori.index');
    Route::post('/kategori', [Admin\MasterDataController::class, 'storeCategory'])->name('kategori.store');
    Route::put('/kategori/{category}', [Admin\MasterDataController::class, 'updateCategory'])->name('kategori.update');
    Route::delete('/kategori/{category}', [Admin\MasterDataController::class, 'destroyCategory'])->name('kategori.destroy');

    Route::get('/pengguna/{tab?}', [Admin\UserController::class, 'index'])->name('users');
    Route::post('/pengguna', [Admin\UserController::class, 'store'])->name('users.store');
    Route::put('/pengguna/{user}', [Admin\UserController::class, 'update'])->name('users.update');
    Route::patch('/pengguna/{user}/toggle', [Admin\UserController::class, 'toggle'])->name('users.toggle');
});

// Pemimpin: Dashboard eksekutif + Rekapitulasi rinci
Route::middleware(['auth', 'role:pemimpin'])->prefix('pemimpin')->name('pemimpin.')->group(function () {
    Route::get('/', fn () => redirect()->route('pemimpin.dashboard'))->name('home');
    Route::get('/dashboard', [Pemimpin\ReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/prediksi', [Pemimpin\ReportController::class, 'forecast'])->name('prediksi');
    Route::get('/rekapitulasi', [Pemimpin\ReportController::class, 'rekapitulasi'])->name('rekapitulasi');
    Route::get('/export', [Pemimpin\ReportController::class, 'export'])->name('export');
    Route::get('/rekapitulasi/export', [Pemimpin\ReportController::class, 'export'])->name('rekapitulasi.export');

    // URL lama tetap hidup agar tautan/bookmark tidak rusak.
    Route::get('/monitoring', fn () => redirect()->route('pemimpin.dashboard', request()->query()))->name('monitoring');
    Route::get('/analytics', fn () => redirect()->route('pemimpin.dashboard', request()->query()))->name('analytics');
    Route::get('/insight', fn () => redirect()->route('pemimpin.dashboard', request()->query()))->name('insight');
});
