<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $totalPeminjamanMenunggu = Peminjaman::where('status_peminjaman', 'pending')->count();
        $totalPengembalianMenunggu = Pengembalian::where('status_pengembalian', 'pending')->count();
        
        return view('petugas.dashboard', compact('totalPeminjamanMenunggu', 'totalPengembalianMenunggu'));
    }

    public function peminjamanIndex()
    {
        $peminjaman = Peminjaman::with('user', 'alat')->get();
        return view('petugas.peminjaman.index', compact('peminjaman'));
    }

    public function peminjamanApprove(Peminjaman $peminjaman)
    {
        return view('petugas.peminjaman.approve', compact('peminjaman'));
    }

    public function peminjamanUpdate(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'status_peminjaman' => 'required|in:approved,rejected',
            'catatan' => 'nullable|string',
        ]);

        $peminjaman->update($validated);

        return redirect()->route('petugas.peminjaman.index')
            ->with('success', 'Status peminjaman berhasil diperbarui');
    }

    public function pengembalianIndex()
    {
        $pengembalian = Pengembalian::with('peminjaman.user', 'peminjaman.alat', 'user')->get();
        return view('petugas.pengembalian.index', compact('pengembalian'));
    }

    public function pengembalianApprove(Pengembalian $pengembalian)
    {
        return view('petugas.pengembalian.approve', compact('pengembalian'));
    }

    public function pengembalianUpdate(Request $request, Pengembalian $pengembalian)
    {
        $validated = $request->validate([
            'status_pengembalian' => 'required|in:approved,rejected',
            'catatan' => 'nullable|string',
        ]);

        $pengembalian->update($validated);

        return redirect()->route('petugas.pengembalian.index')
            ->with('success', 'Status pengembalian berhasil diperbarui');
    }

    public function laporanIndex()
    {
        $peminjaman = Peminjaman::with('user', 'alat')->get();
        $pengembalian = Pengembalian::with('peminjaman.user', 'peminjaman.alat')->get();
        
        return view('petugas.laporan.index', compact('peminjaman', 'pengembalian'));
    }

    public function laporanGenerate(Request $request)
    {
        $validated = $request->validate([
            'jenis_laporan' => 'required|in:peminjaman,pengembalian,denda',
            'status' => 'nullable|string',
            'dari_tanggal' => 'nullable|date',
            'sampai_tanggal' => 'nullable|date|after_or_equal:dari_tanggal',
        ]);

        $query = null;
        $data = [];

        if ($validated['jenis_laporan'] === 'peminjaman') {
            $query = Peminjaman::with('user', 'alat');
        } elseif ($validated['jenis_laporan'] === 'pengembalian') {
            $query = Pengembalian::with('peminjaman.user', 'peminjaman.alat');
        } elseif ($validated['jenis_laporan'] === 'denda') {
            $query = Pengembalian::with('peminjaman.user', 'peminjaman.alat')
                ->where('denda', '>', 0);
        }

        if ($query && isset($validated['dari_tanggal']) && $validated['dari_tanggal']) {
            if ($validated['jenis_laporan'] === 'peminjaman') {
                $query->whereDate('tgl_pinjam', '>=', $validated['dari_tanggal']);
            } else {
                $query->whereDate('tgl_kembali_aktual', '>=', $validated['dari_tanggal']);
            }
        }

        if ($query && isset($validated['sampai_tanggal']) && $validated['sampai_tanggal']) {
            if ($validated['jenis_laporan'] === 'peminjaman') {
                $query->whereDate('tgl_pinjam', '<=', $validated['sampai_tanggal']);
            } else {
                $query->whereDate('tgl_kembali_aktual', '<=', $validated['sampai_tanggal']);
            }
        }

        $data = $query ? $query->get() : [];

        return view('petugas.laporan.hasil', [
            'jenis_laporan' => $validated['jenis_laporan'],
            'data' => $data,
            'filter' => $validated
        ]);
    }
}
