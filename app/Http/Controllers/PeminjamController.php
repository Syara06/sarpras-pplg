<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        $totalPeminjaman = Peminjaman::where('id_user', $user->id)->count();
        $peminjamanMenunggu = Peminjaman::where('id_user', $user->id)
            ->where('status_peminjaman', 'pending')
            ->count();
        $peminjamanDisetujui = Peminjaman::where('id_user', $user->id)
            ->where('status_peminjaman', 'approved')
            ->count();
        $totalDenda = Pengembalian::where('id_user', $user->id)->sum('denda');
        
        $peminjamanTerbaru = Peminjaman::where('id_user', $user->id)
            ->with('alat', 'alat.category')
            ->latest()
            ->take(5)
            ->get();
        
        $pengembalianTerbaru = Pengembalian::where('id_user', $user->id)
            ->with('peminjaman.alat')
            ->latest()
            ->take(5)
            ->get();
        
        return view('peminjam.dashboard', compact(
            'totalPeminjaman',
            'peminjamanMenunggu',
            'peminjamanDisetujui',
            'totalDenda',
            'peminjamanTerbaru',
            'pengembalianTerbaru'
        ));
    }

    public function riwayatPeminjaman()
    {
        $user = Auth::user();
        $peminjaman = Peminjaman::where('id_user', $user->id)
            ->with('alat', 'alat.category')
            ->latest()
            ->get();
        
        return view('peminjam.riwayat-peminjaman', compact('peminjaman'));
    }

    public function riwayatPengembalian()
    {
        $user = Auth::user();
        $pengembalian = Pengembalian::where('id_user', $user->id)
            ->with('peminjaman.alat')
            ->latest()
            ->get();
        
        return view('peminjam.riwayat-pengembalian', compact('pengembalian'));
    }
}
