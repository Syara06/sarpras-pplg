<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tool;
use App\Models\Category;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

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
            'borrow_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        $tool = Tool::findOrFail($request->tool_id);

        if (!$tool->checkStock($request->qty)) {
            return redirect()->back()->withErrors(['stok' => "Stok {$tool->name} tersisa {$tool->stok_baik}. Tidak bisa meminjam {$request->qty} unit."]);
        }

        Peminjaman::create([
            'id_user' => Auth::id(),
            'id_alat' => $request->tool_id,
            'qty' => $request->qty,
            'tgl_pinjam' => now()->toDateString(),
            'tgl_kembali_direncanakan' => $request->return_date,
            'purpose' => $request->purpose,
            'status_peminjaman' => 'belum_disetujui',
        ]);

        return redirect()->route('peminjam.katalog')->with('success', 'Permintaan pinjam berhasil dikirim!');
    }

    /**
     * Tampilkan riwayat peminjaman user
     */
    public function riwayat()
    {
        $riwayat = Peminjaman::with('alat')
            ->where('id_user', Auth::id())
            ->latest()
            ->paginate(10);

        return view('peminjam.riwayat-peminjaman', compact('riwayat'));
    }

    /**
     * Tampilkan form pengembalian barang
     */
    public function showReturnForm(Peminjaman $peminjaman)
    {
        // Pastikan user hanya bisa akses form untuk peminjaman mereka sendiri
        if ($peminjaman->id_user !== Auth::id()) {
            return redirect()->route('peminjam.riwayat-peminjaman')
                ->with('error', 'Anda tidak memiliki akses ke peminjaman ini.');
        }

        // Pastikan status peminjaman sudah disetujui
        if ($peminjaman->status_peminjaman !== 'disetujui') {
            return redirect()->route('peminjam.riwayat-peminjaman')
                ->with('error', 'Peminjaman belum disetujui atau sudah dikembalikan.');
        }

        $peminjaman->load('alat');
        return view('peminjam.form-pengembalian', compact('peminjaman'));
    }

    /**
     * Simpan ajuan pengembalian barang dengan pembayaran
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
        if ($peminjaman->id_user !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Hitung denda jika terlambat
        // Jika terlambat: Rp 2.000, jika tepat waktu: 0
        $denda = 0;
        $actualReturnDate = new \DateTime($request->tgl_kembali_aktual);
        $plannedReturnDate = new \DateTime($peminjaman->tgl_kembali_direncanakan);
        
        // Set jam ke 00:00 untuk perbandingan akurat
        $actualReturnDate->setTime(0, 0, 0);
        $plannedReturnDate->setTime(0, 0, 0);
        
        if ($actualReturnDate > $plannedReturnDate) {
            $denda = 2000;
        }

        // Create Pengembalian record dengan status 'pending' untuk petugas verifikasi
        Pengembalian::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_user' => Auth::id(),
            'tgl_kembali_aktual' => $request->tgl_kembali_aktual,
            'catatan' => $request->catatan_peminjam,
            'status_pengembalian' => 'pending',
            'denda' => $denda,
            'status_pembayaran' => $denda > 0 ? 'belum_dibayar' : 'terbayar'
        ]);

        return response()->json(['success' => true, 'message' => 'Pengajuan pengembalian berhasil dikirim!']);
    }

    /**
     * Tampilkan form pembayaran denda
     */
    public function showBayarDenda(Pengembalian $pengembalian)
    {
        // Pastikan user hanya bisa akses pembayaran denda mereka sendiri
        if ($pengembalian->id_user !== Auth::id()) {
            return redirect()->route('peminjam.riwayat-pengembalian')
                ->with('error', 'Anda tidak memiliki akses ke pembayaran ini.');
        }

        // Pastikan ada denda dan belum dibayar
        if ($pengembalian->denda <= 0 || $pengembalian->status_pembayaran === 'terbayar') {
            return redirect()->route('peminjam.riwayat-pengembalian')
                ->with('error', 'Tidak ada denda yang perlu dibayar.');
        }

        $pengembalian->load('peminjaman.alat');
        return view('peminjam.bayar-denda', compact('pengembalian'));
    }

    /**
     * Simpan pembayaran denda
     */
    public function storeBayarDenda(Request $request, Pengembalian $pengembalian)
    {
        $request->validate([
            'metode_pembayaran' => 'required|in:tunai,qris',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Pastikan user hanya bisa bayar denda mereka sendiri
        if ($pengembalian->id_user !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Pastikan ada denda dan belum dibayar
        if ($pengembalian->denda <= 0 || $pengembalian->status_pembayaran === 'terbayar') {
            return response()->json(['success' => false, 'message' => 'Tidak ada denda yang perlu dibayar.'], 400);
        }

        // Upload bukti pembayaran
        $buktiBayarPath = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');

        // Update pengembalian dengan data pembayaran
        $pengembalian->update([
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $buktiBayarPath,
            'status_pembayaran' => 'menunggu_verifikasi'
        ]);

        return response()->json(['success' => true, 'message' => 'Pembayaran denda berhasil dikirim! Petugas akan memverifikasi pembayaran Anda.']);
    }
}
