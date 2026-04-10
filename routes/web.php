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
use App\Http\Controllers\KatalogController; 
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
    Route::put('/admin/tools/{tool}/remove-from-category', [ToolController::class, 'removeFromCategory'])->name('admin.tools.removeFromCategory');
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
    
    Route::get('/petugas/kelola-alat', [PetugasController::class, 'toolStockIndex'])->name('petugas.tool-stock.index');
    Route::get('/petugas/kelola-alat/buat', [PetugasController::class, 'toolStockCreate'])->name('petugas.tool-stock.create');
    Route::post('/petugas/kelola-alat', [PetugasController::class, 'toolStockStore'])->name('petugas.tool-stock.store');
    Route::get('/petugas/kelola-alat/{toolStockLog}/edit', [PetugasController::class, 'toolStockEdit'])->name('petugas.tool-stock.edit');
    Route::put('/petugas/kelola-alat/{toolStockLog}', [PetugasController::class, 'toolStockUpdate'])->name('petugas.tool-stock.update');
    Route::delete('/petugas/kelola-alat/{toolStockLog}', [PetugasController::class, 'toolStockDestroy'])->name('petugas.tool-stock.destroy');
    
    // Laporan
    Route::get('/petugas/laporan', [PetugasController::class, 'laporanIndex'])->name('petugas.laporan.index');
    Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
    Route::get('/petugas/laporan/peminjaman', [PetugasController::class, 'laporanPeminjaman'])->name('petugas.laporan.peminjaman');
    Route::get('/petugas/laporan/peminjaman/pdf', [PetugasController::class, 'laporanPeminjamanPdf'])->name('petugas.laporan.peminjaman.pdf');
    Route::get('/petugas/laporan/peminjaman/excel', [PetugasController::class, 'laporanPeminjamanExcel'])->name('petugas.laporan.peminjaman.excel');
    Route::get('/petugas/laporan/pengembalian', [PetugasController::class, 'laporanPengembalian'])->name('petugas.laporan.pengembalian');
    Route::get('/petugas/laporan/pengembalian/pdf', [PetugasController::class, 'laporanPengembalianPdf'])->name('petugas.laporan.pengembalian.pdf');
    Route::get('/petugas/laporan/pengembalian/excel', [PetugasController::class, 'laporanPengembalianExcel'])->name('petugas.laporan.pengembalian.excel');
    Route::get('/petugas/laporan/stok', [PetugasController::class, 'laporanStok'])->name('petugas.laporan.stok');
    Route::get('/petugas/laporan/stok/pdf', [PetugasController::class, 'laporanStokPdf'])->name('petugas.laporan.stok.pdf');
    Route::get('/petugas/laporan/stok/excel', [PetugasController::class, 'laporanStokExcel'])->name('petugas.laporan.stok.excel');
});

Route::middleware('auth')->group(function () {
    Route::get('/peminjam/dashboard', [PeminjamController::class, 'dashboard'])->name('peminjam.dashboard');
    Route::get('/peminjam/katalog', [PeminjamController::class, 'katalog'])->name('peminjam.katalog');
    Route::get('/peminjam/riwayat-peminjaman', [KatalogController::class, 'riwayat'])
    ->name('peminjam.riwayat-peminjaman');
    Route::get('/peminjam/riwayat-pengembalian', [PeminjamController::class, 'riwayatPengembalian'])->name('peminjam.riwayat-pengembalian');
    Route::get('/peminjam/katalog', [KatalogController::class, 'index'])->name('peminjam.katalog');
    Route::post('/peminjam/pinjam-alat', [KatalogController::class, 'store'])->name('peminjam.pinjam.store');
    Route::post('/peminjam/return', [KatalogController::class, 'storeReturn'])->name('peminjam.return.store');
});

require __DIR__.'/auth.php';
