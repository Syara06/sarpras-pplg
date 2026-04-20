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

        $alat = Tool::find($request->id_alat);

        if (!$alat->checkStock(1)) {
            return back()->with('error', 'Gagal! Stok alat ini sudah habis.');
        }
        $alat->decrementStock(1);
        $validated['status_peminjaman'] = 'disetujui';
        Peminjaman::create($validated);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil dan stok berkurang!');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $users = User::all();
        $alat = Tool::all();
        return view('admin.peminjaman.edit', compact('peminjaman', 'users', 'alat'));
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

        if ($peminjaman->status_peminjaman !== 'disetujui' && $request->status_peminjaman === 'disetujui') {
            $alat = Tool::find($request->id_alat);

            if ($alat && $alat->checkStock(1)) {
                $alat->decrementStock(1);
            } else {
                return back()->with('error', 'Stok alat habis, tidak bisa disetujui!');
            }
        }

        // LOGIKA TAMBAHAN: Jika status diubah jadi 'returned' (dikembalikan), stok harus nambah lagi
        if ($peminjaman->status_peminjaman !== 'returned' && $request->status_peminjaman === 'returned') {
            $alat = Tool::find($request->id_alat);
            if ($alat) {
                $alat->incrementStock(1);
            }
        }

        $peminjaman->update($validated);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Data peminjaman berhasil diperbarui');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();
        return redirect()->route('admin.peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus');
    }
}
