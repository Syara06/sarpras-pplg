<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard with tool statistics.
     */
    public function dashboard(): View
    {
        // Total Alat
        $totalAlat = Tool::count();
        
        // Alat Tersedia (stock > 0 dan kondisi Baik)
        $alatTersedia = Tool::where('condition', 'Baik')->sum('stock');
        
        // Alat di Pinjam (peminjaman yang aktif/belum dikembalikan)
        $alatDiPinjam = Peminjaman::whereIn('status_peminjaman', ['belum_disetujui', 'disetujui', 'overdue'])->count();
        
        // Barang Rusak
        $barangRusak = Tool::where('condition', 'Rusak')->count();
        
        // Barang Diperbaiki
        $barangDiperbaiki = Tool::where('condition', 'Diperbaiki')->count();

        return view('admin.dashboard', [
            'totalAlat' => $totalAlat,
            'alatTersedia' => $alatTersedia,
            'alatDiPinjam' => $alatDiPinjam,
            'barangRusak' => $barangRusak,
            'barangDiperbaiki' => $barangDiperbaiki,
        ]);
    }
}

