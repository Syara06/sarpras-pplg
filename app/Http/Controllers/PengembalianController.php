<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with('peminjaman.user', 'peminjaman.alat', 'user')->paginate(15);
        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    public function create()
    {
        // Hanya tampilkan peminjaman yang belum dikembalikan
        $peminjaman = Peminjaman::where('status_peminjaman', '!=', 'returned')
            ->with('user', 'alat')
            ->get();
        $users = User::all();
        return view('admin.pengembalian.create', compact('peminjaman', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id_peminjaman',
            'id_user' => 'required|exists:users,id',
            'tgl_kembali_aktual' => 'required|date',
            'kondisi_alat' => 'required|in:baik,rusak_ringan,rusak_berat',
            'denda' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        // Buat pengembalian
        Pengembalian::create($validated);

        // Update status peminjaman menjadi returned
        $peminjaman = Peminjaman::find($validated['id_peminjaman']);
        $peminjaman->update(['status_peminjaman' => 'returned']);

        return redirect()->route('admin.pengembalian.index')->with('success', 'Data pengembalian berhasil ditambahkan');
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
            'id_peminjaman' => 'required|exists:peminjaman,id_peminjaman',
            'id_user' => 'required|exists:users,id',
            'tgl_kembali_aktual' => 'required|date',
            'kondisi_alat' => 'required|in:baik,rusak_ringan,rusak_berat',
            'denda' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        $pengembalian->update($validated);

        return redirect()->route('admin.pengembalian.index')->with('success', 'Data pengembalian berhasil diperbarui');
    }

    public function destroy(Pengembalian $pengembalian)
    {
        $pengembalian->delete();
        return redirect()->route('admin.pengembalian.index')->with('success', 'Data pengembalian berhasil dihapus');
    }
}
