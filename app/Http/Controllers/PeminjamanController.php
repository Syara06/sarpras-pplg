<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('user', 'alat')->paginate(10);
        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $users = User::all();
        $alats = Tool::all();
        return view('admin.peminjaman.create', compact('users', 'alats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_alat' => 'required|exists:tools,id',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali_direncanakan' => 'required|date|after_or_equal:tgl_pinjam',
        ]);

        Peminjaman::create($validated);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Data peminjaman berhasil ditambahkan');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $users = User::all();
        $alats = Tool::all();
        return view('admin.peminjaman.edit', compact('peminjaman', 'users', 'alats'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_alat' => 'required|exists:tools,id',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali_direncanakan' => 'required|date|after_or_equal:tgl_pinjam',
            'status_peminjaman' => 'required|in:belum_disetujui,disetujui,overdue,returned',
        ]);

        $peminjaman->update($validated);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Data peminjaman berhasil diperbarui');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();
        return redirect()->route('admin.peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus');
    }
}
