<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tool;
use App\Models\Category;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class KatalogController extends Controller
{
    /**
     * Tampilkan katalog alat
     */
    public function index()
    {
        $tools = Tool::all();
        $categories = Category::with('tools')->get();

        return view('peminjam.katalog', compact('tools', 'categories'));
    }

    /**
     * Simpan permintaan peminjaman
     */
    public function store(Request $request)
    {
        $request->validate([
            'tool_id' => 'required|exists:tools,id',
            'qty' => 'required|integer|min:1',
            'return_date' => 'required|date|after_or_equal:today',
            'purpose' => 'required|string|max:255',
        ]);

        Peminjaman::create([
            'id_user' => auth()->id(),
            'id_alat' => $request->tool_id,
            'qty' => $request->qty,
            'tgl_pinjam' => now()->toDateString(),
            'tgl_kembali_direncanakan' => $request->return_date,
            'purpose' => $request->purpose,
            'status_peminjaman' => 'belum_disetujui',
        ]);

        return redirect()->back()->with('success', 'Permintaan pinjam berhasil dikirim!');
    }

    /**
     * Tampilkan riwayat peminjaman user
     */
    public function riwayat()
    {
        $riwayat = Peminjaman::with('alat')
            ->where('id_user', auth()->id())
            ->latest()
            ->paginate(15);

        return view('peminjam.riwayat-peminjaman', compact('riwayat'));
    }

    /**
     * Simpan ajuan pengembalian barang
     */
    public function storeReturn(Request $request)
    {
        $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id_peminjaman',
            'tgl_kembali_aktual' => 'required|date',
            'catatan_peminjam' => 'nullable|string|max:500',
        ]);

        $peminjaman = Peminjaman::findOrFail($request->id_peminjaman);

        // Pastikan user hanya bisa submit return untuk peminjaman mereka sendiri
        if ($peminjaman->id_user !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Create Pengembalian record dengan status 'pending' untuk petugas verifikasi
        Pengembalian::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_user' => auth()->id(),
            'tgl_kembali_aktual' => $request->tgl_kembali_aktual,
            'catatan' => $request->catatan_peminjam,
            'status_pengembalian' => 'pending'
        ]);

        return response()->json(['success' => true, 'message' => 'Pengajuan pengembalian berhasil dikirim!']);
    }
}
