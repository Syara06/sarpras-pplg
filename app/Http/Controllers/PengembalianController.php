<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Tool;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with('peminjaman.user', 'peminjaman.alat', 'user')->paginate(10);
        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    public function create()
    {
        $peminjaman = Peminjaman::where('status_peminjaman', '!=', 'returned')
            ->with('user', 'alat')
            ->get();
        $users = User::all();
        return view('admin.pengembalian.create', compact('peminjaman', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_peminjaman'      => 'required|exists:peminjaman,id_peminjaman',
            'id_user'            => 'required|exists:users,id',
            'tgl_kembali_aktual' => 'required|date',
            'kondisi_alat'       => 'required|in:baik,rusak_ringan,rusak_berat',
            'denda'              => 'required|numeric|min:0',
            'catatan'            => 'nullable|string',
        ]);

        // Ambil peminjaman beserta alatnya
        $peminjaman = Peminjaman::with('alat')->findOrFail($validated['id_peminjaman']);

        // Cegah pengembalian duplikat
        if ($peminjaman->status_peminjaman === 'returned') {
            return back()->with('error', 'Peminjaman ini sudah dikembalikan sebelumnya.');
        }

        // Buat record pengembalian
        $validated['status_pengembalian'] = 'selesai';
        Pengembalian::create($validated);

        // Tambah stok sejumlah qty yang dipinjam
        $peminjaman->alat->incrementStock($peminjaman->qty ?? 1);

        // Update status peminjaman
        $peminjaman->update(['status_peminjaman' => 'returned']);

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian berhasil dicatat dan stok bertambah!');
    }

    public function edit(Pengembalian $pengembalian)
    {
        $peminjaman = Peminjaman::with('user', 'alat')->get();
        $users = User::all();
        return view('admin.pengembalian.edit', compact('pengembalian', 'peminjaman', 'users'));
    }

    public function update(Request $request, Pengembalian $pengembalian)
    {
        $validated = $request->validate([
            'id_peminjaman'      => 'required|exists:peminjaman,id_peminjaman',
            'id_user'            => 'required|exists:users,id',
            'tgl_kembali_aktual' => 'required|date',
            'kondisi_alat'       => 'required|in:baik,rusak_ringan,rusak_berat',
            'denda'              => 'required|numeric|min:0',
            'catatan'            => 'nullable|string',
        ]);

        $pengembalian->update($validated);

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Data pengembalian berhasil diperbarui');
    }

    public function destroy(Pengembalian $pengembalian)
    {
        // Kalau dihapus, kembalikan status peminjaman supaya bisa diproses ulang
        $peminjaman = $pengembalian->peminjaman;
        if ($peminjaman && $peminjaman->status_peminjaman === 'returned') {
            $peminjaman->alat->decrementStock($peminjaman->qty ?? 1);
            $peminjaman->update(['status_peminjaman' => 'disetujui']);
        }

        $pengembalian->delete();
        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Data pengembalian berhasil dihapus');
    }
}