<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LogActivityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PeminjamController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }
        return redirect()->route('peminjam.dashboard');
    })->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/log-activities', [LogActivityController::class, 'index'])->name('admin.log-activities');
    Route::resource('/admin/users', UserManagementController::class, ['as' => 'admin']);
    Route::resource('/admin/tools', ToolController::class, ['as' => 'admin']);
    Route::resource('/admin/categories', CategoryController::class, ['as' => 'admin']);
    Route::resource('/admin/peminjaman', PeminjamanController::class, ['as' => 'admin']);
    Route::resource('/admin/pengembalian', PengembalianController::class, ['as' => 'admin']);
});

Route::middleware('auth')->group(function () {
    Route::get('/petugas/dashboard', [PetugasController::class, 'dashboard'])->name('petugas.dashboard');
    Route::get('/petugas/peminjaman', [PetugasController::class, 'peminjamanIndex'])->name('petugas.peminjaman.index');
    Route::get('/petugas/peminjaman/{peminjaman}/approve', [PetugasController::class, 'peminjamanApprove'])->name('petugas.peminjaman.approve');
    Route::put('/petugas/peminjaman/{peminjaman}', [PetugasController::class, 'peminjamanUpdate'])->name('petugas.peminjaman.update');
    
    Route::get('/petugas/pengembalian', [PetugasController::class, 'pengembalianIndex'])->name('petugas.pengembalian.index');
    Route::get('/petugas/pengembalian/{pengembalian}/approve', [PetugasController::class, 'pengembalianApprove'])->name('petugas.pengembalian.approve');
    Route::put('/petugas/pengembalian/{pengembalian}', [PetugasController::class, 'pengembalianUpdate'])->name('petugas.pengembalian.update');
    
    Route::get('/petugas/laporan', [PetugasController::class, 'laporanIndex'])->name('petugas.laporan.index');
    Route::post('/petugas/laporan/generate', [PetugasController::class, 'laporanGenerate'])->name('petugas.laporan.generate');
});

Route::middleware('auth')->group(function () {
    Route::get('/peminjam/dashboard', [PeminjamController::class, 'dashboard'])->name('peminjam.dashboard');
    Route::get('/peminjam/riwayat-peminjaman', [PeminjamController::class, 'riwayatPeminjaman'])->name('peminjam.riwayat-peminjaman');
    Route::get('/peminjam/riwayat-pengembalian', [PeminjamController::class, 'riwayatPengembalian'])->name('peminjam.riwayat-pengembalian');
});

require __DIR__.'/auth.php';
