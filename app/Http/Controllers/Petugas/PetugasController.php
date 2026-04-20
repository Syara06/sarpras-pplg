<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\ToolStockLog;
use App\Models\Tool;
use App\Models\Category;
use Illuminate\Http\Request;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanStokExport;
use App\Exports\LaporanPeminjamanExport;
use App\Exports\LaporanPengembalianExport;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $totalPeminjamanMenunggu = Peminjaman::where('status_peminjaman', 'belum_disetujui')->count();
        $totalPengembalianMenunggu = Pengembalian::where('status_pengembalian', 'pending')->count();

        // Get recent data
        $recentPeminjaman = Peminjaman::with('user', 'alat')
            ->latest('tgl_pinjam')
            ->limit(5)
            ->get();

        $recentPengembalian = Pengembalian::with('peminjaman.user', 'peminjaman.alat')
            ->latest('tgl_kembali_aktual')
            ->limit(5)
            ->get();

        // Get this month statistics
        $bulanIni = now()->startOfMonth();
        $peminjamanBulanIni = Peminjaman::whereDate('tgl_pinjam', '>=', $bulanIni)->count();
        $pengembalianBulanIni = Pengembalian::whereDate('tgl_kembali_aktual', '>=', $bulanIni)->count();

        return view('petugas.dashboard', compact(
            'totalPeminjamanMenunggu',
            'totalPengembalianMenunggu',
            'recentPeminjaman',
            'recentPengembalian',
            'peminjamanBulanIni',
            'pengembalianBulanIni'
        ));
    }

    public function peminjamanIndex()
    {
        $peminjaman = Peminjaman::with('user', 'alat')
            ->whereIn('status_peminjaman', ['belum_disetujui', 'disetujui'])
            ->latest('tgl_pinjam')
            ->paginate(10);
        return view('petugas.peminjaman.index', compact('peminjaman'));
    }

    public function peminjamanApprove(Peminjaman $peminjaman)
    {
        $peminjaman->load('user', 'alat', 'alat.category');
        return view('petugas.peminjaman.approve', compact('peminjaman'));
    }

    public function peminjamanUpdate(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'status_peminjaman' => 'required|in:disetujui,rejected',
            'catatan'           => 'nullable|string',
        ]);

        if ($peminjaman->status_peminjaman !== 'belum_disetujui') {
            return redirect()->route('petugas.peminjaman.index')
                ->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        if ($validated['status_peminjaman'] === 'disetujui') {
            $alat = $peminjaman->alat;

            // Gunakan method checkStock
            if (!$alat->checkStock($peminjaman->qty)) {
                return back()->with('error', "Stok baik tidak cukup! Tersedia: {$alat->stok_baik}");
            }

            // Kurangi stok_baik
            $alat->decrementStock($peminjaman->qty);
        }

        $peminjaman->update($validated);

        return redirect()->route('petugas.peminjaman.index')
            ->with('success', 'Status peminjaman berhasil diperbarui');
    }

    public function pengembalianIndex()
    {
        $pengembalian = Pengembalian::with('peminjaman.user', 'peminjaman.alat', 'user')->paginate(10);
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
            'kondisi_alat'        => 'required|in:baik,rusak_ringan,rusak_berat,hilang',
            'denda'               => 'required|numeric|min:0',
            'catatan_petugas'     => 'nullable|string|max:500',
            'status_pembayaran'   => 'nullable|in:belum_dibayar,menunggu_verifikasi,terbayar',
            'catatan_pembayaran'  => 'nullable|string|max:500',
        ]);

        if ($pengembalian->status_pengembalian !== 'pending') {
            return redirect()->route('petugas.pengembalian.index')
                ->with('error', 'Pengembalian ini sudah diverifikasi sebelumnya.');
        }

        // Build update data
        $updateData = [
            'kondisi_alat'        => $validated['kondisi_alat'],
            'denda'               => $validated['denda'],
        ];

        // Add payment status if payment method was used
        if ($pengembalian->metode_pembayaran && $validated['status_pembayaran']) {
            $updateData['status_pembayaran'] = $validated['status_pembayaran'];
        }

        // Jika ada denda dan belum dibayar, jangan approve langsung
        if ($validated['denda'] > 0 && $pengembalian->status_pembayaran !== 'terbayar') {
            // Ada denda tapi belum dibayar, tetap pending untuk menunggu pembayaran
            $updateData['status_pengembalian'] = 'pending';
        } else {
            // Tidak ada denda atau sudah dibayar, update sesuai pilihan petugas
            $updateData['status_pengembalian'] = $validated['status_pengembalian'];
        }

        $pengembalian->update($updateData);

        // Proses stok alat hanya jika status_pengembalian approved
        if ($updateData['status_pengembalian'] === 'approved') {
            $peminjaman = $pengembalian->peminjaman()->with('alat')->firstOrFail();
            $alat = $peminjaman->alat;
            $qty = $peminjaman->qty ?? 1;

            // Berdasarkan kondisi alat saat dikembalikan
            switch ($validated['kondisi_alat']) {
                case 'baik':
                    $alat->incrementStock($qty);
                    break;
                case 'rusak_ringan':
                    // Masukkan ke stok_perbaikan
                    $alat->moveToRepair($qty);
                    break;
                case 'rusak_berat':
                case 'hilang':
                    // Masukkan ke stok_rusak
                    $alat->moveToRusak($qty);
                    break;
            }

            $peminjaman->update(['status_peminjaman' => 'returned']);
            
            return redirect()->route('petugas.pengembalian.index')
                ->with('success', 'Pengembalian berhasil disetujui. Alat sudah dikembalikan ke stok.');
        } else {
            // Jika rejected atau pending payment
            if ($updateData['status_pengembalian'] === 'pending') {
                return redirect()->route('petugas.pengembalian.index')
                    ->with('info', 'Pengembalian disimpan. Menunggu verifikasi pembayaran. Dapat direview kembali.');
            } else {
                // Rejected
                return redirect()->route('petugas.pengembalian.index')
                    ->with('success', 'Pengembalian berhasil ditolak.');
            }
        }
    }

    public function sendWhatsApp(Pengembalian $pengembalian)
    {
        $peminjam = $pengembalian->peminjaman->user;
        $rawPhone = $peminjam->phone_number ?? $peminjam->phone;

        if (empty($rawPhone)) {
            return redirect()->back()
                ->with('error', 'Nomor WhatsApp peminjam belum diisi.');
        }

        $phone = preg_replace('/[^0-9]/', '', $rawPhone);
        if (!Str::startsWith($phone, '62') && !Str::startsWith($phone, '0')) {
            $phone = '62' . $phone;
        }
        if (Str::startsWith($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $message = $this->getWhatsAppMessageTemplate($pengembalian);
        $encodedMessage = rawurlencode($message);
        $whatsappUrl = "https://wa.me/{$phone}?text={$encodedMessage}";

        return redirect()->away($whatsappUrl);
    }
    // ========== LAPORAN ==========

    public function laporanIndex()
    {
        return view('petugas.laporan.index');
    }

    public function index()
    {
        return redirect()->route('petugas.laporan.stok');
    }

    // LAPORAN PEMINJAMAN
    public function laporanPeminjaman(Request $request)
    {
        $query = Peminjaman::with('user', 'alat');

        // Filter tanggal
        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tgl_pinjam', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tgl_pinjam', '<=', $request->sampai_tanggal);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status_peminjaman', $request->status);
        }

        $peminjaman = $query->latest('tgl_pinjam')->paginate(10);

        return view('petugas.laporan.peminjaman', compact('peminjaman'));
    }

    public function laporanPeminjamanPdf(Request $request)
    {
        $query = Peminjaman::with('user', 'alat');

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tgl_pinjam', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tgl_pinjam', '<=', $request->sampai_tanggal);
        }
        if ($request->filled('status')) {
            $query->where('status_peminjaman', $request->status);
        }

        $peminjaman = $query->latest('tgl_pinjam')->get();
        $filters = $request->only(['dari_tanggal', 'sampai_tanggal', 'status']);

        $pdf = PDF::loadView('petugas.laporan.peminjaman-pdf', compact('peminjaman', 'filters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Peminjaman-' . date('Y-m-d') . '.pdf');
    }

    // LAPORAN PENGEMBALIAN
    public function laporanPengembalian(Request $request)
    {
        $query = Pengembalian::with('peminjaman.user', 'peminjaman.alat');

        // Filter tanggal
        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tgl_kembali_aktual', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tgl_kembali_aktual', '<=', $request->sampai_tanggal);
        }

        // Filter status
        if ($request->filled('status_pengembalian')) {
            $query->where('status_pengembalian', $request->status_pengembalian);
        }

        // Filter kondisi
        if ($request->filled('kondisi_alat')) {
            $query->where('kondisi_alat', $request->kondisi_alat);
        }

        $pengembalian = $query->latest('tgl_kembali_aktual')->paginate(10);
        $filters = $request->only(['dari_tanggal', 'sampai_tanggal', 'status_pengembalian', 'kondisi_alat']);

        return view('petugas.laporan.pengembalian', compact('pengembalian', 'filters'));
    }

    public function laporanPengembalianPdf(Request $request)
    {
        $query = Pengembalian::with('peminjaman.user', 'peminjaman.alat');

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tgl_kembali_aktual', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tgl_kembali_aktual', '<=', $request->sampai_tanggal);
        }
        if ($request->filled('status_pengembalian')) {
            $query->where('status_pengembalian', $request->status_pengembalian);
        }
        if ($request->filled('kondisi_alat')) {
            $query->where('kondisi_alat', $request->kondisi_alat);
        }

        $pengembalian = $query->latest('tgl_kembali_aktual')->get();
        $filters = $request->only(['dari_tanggal', 'sampai_tanggal', 'status_pengembalian', 'kondisi_alat']);

        $pdf = PDF::loadView('petugas.laporan.pengembalian-pdf', compact('pengembalian', 'filters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Pengembalian-' . date('Y-m-d') . '.pdf');
    }

    // LAPORAN STOK ALAT
    public function laporanStok(Request $request)
    {
        $query = ToolStockLog::with('tool.kategori', 'petugas');

        // Filter tanggal
        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->sampai_tanggal);
        }

        // Filter tipe transaksi
        if ($request->filled('tipe_transaksi')) {
            $query->where('tipe_transaksi', $request->tipe_transaksi);
        }

        // Filter kondisi
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $stok = $query->latest('tanggal_transaksi')->paginate(10);
        $filters = $request->only(['dari_tanggal', 'sampai_tanggal', 'tipe_transaksi', 'kondisi']);

        return view('petugas.laporan.stok', compact('stok', 'filters'));
    }

    public function laporanStokPdf(Request $request)
    {
        $query = ToolStockLog::with('tool.kategori', 'petugas');

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->sampai_tanggal);
        }
        if ($request->filled('tipe_transaksi')) {
            $query->where('tipe_transaksi', $request->tipe_transaksi);
        }
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $stok = $query->latest('tanggal_transaksi')->get();
        $filters = $request->only(['dari_tanggal', 'sampai_tanggal', 'tipe_transaksi', 'kondisi']);

        $pdf = PDF::loadView('petugas.laporan.stok-pdf', compact('stok', 'filters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Stok-' . date('Y-m-d') . '.pdf');
    }

    // ========== KELOLA ALAT ==========

    public function toolStockIndex()
    {
        $tools = Tool::with('category')->paginate(10);

        return view('petugas.tool-stock.index', compact('tools'));
    }

    public function toolStockCreate()
    {
        $categories = Category::all();
        return view('petugas.tool-stock.create', compact('categories'));
    }

    public function toolStockStore(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:tools,code',
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'stok_baik' => 'required|integer|min:0',
            'stok_diperbaiki' => 'required|integer|min:0',
            'stok_rusak' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('tools', 'public');
            $validated['image'] = $path;
        }

        Tool::create($validated);

        return redirect()->route('petugas.tool-stock.index')
            ->with('success', 'Alat berhasil ditambahkan!');
    }

    public function toolStockEdit(Tool $toolStockLog)
    {
        $categories = Category::all();
        return view('petugas.tool-stock.edit', compact('toolStockLog', 'categories'));
    }

    public function toolStockUpdate(Request $request, Tool $toolStockLog)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:tools,code,' . $toolStockLog->id,
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'stok_baik' => 'required|integer|min:0',
            'stok_diperbaiki' => 'required|integer|min:0',
            'stok_rusak' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus foto lama kalau ada biar nggak menuhin storage
            if ($toolStockLog->image) {
                Storage::disk('public')->delete($toolStockLog->image);
            }

            $path = $request->file('image')->store('tools', 'public');
            $validated['image'] = $path;
        }

        $toolStockLog->update($validated);

        return redirect()->route('petugas.tool-stock.index')
            ->with('success', 'Alat berhasil diperbarui!');
    }

    public function toolStockDestroy(Tool $toolStockLog)
    {
        $toolStockLog->delete();

        return redirect()->route('petugas.tool-stock.index')
            ->with('success', 'Alat berhasil dihapus!');
    }

    // ========== EXCEL EXPORTS ==========

    public function laporanStokExcel(Request $request)
    {
        $query = ToolStockLog::with('tool.kategori', 'petugas');

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->sampai_tanggal);
        }
        if ($request->filled('tipe_transaksi')) {
            $query->where('tipe_transaksi', $request->tipe_transaksi);
        }
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $stok = $query->latest('tanggal_transaksi')->get();

        return Excel::download(new LaporanStokExport($stok), 'Laporan-Stok-' . date('Y-m-d') . '.xlsx');
    }

    public function laporanPeminjamanExcel(Request $request)
    {
        $query = Peminjaman::with('user', 'alat');

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tgl_pinjam', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tgl_pinjam', '<=', $request->sampai_tanggal);
        }
        if ($request->filled('status')) {
            $query->where('status_peminjaman', $request->status);
        }

        $peminjaman = $query->latest('tgl_pinjam')->get();

        return Excel::download(new LaporanPeminjamanExport($peminjaman), 'Laporan-Peminjaman-' . date('Y-m-d') . '.xlsx');
    }

    public function laporanPengembalianExcel(Request $request)
    {
        $query = Pengembalian::with('peminjaman.user', 'peminjaman.alat', 'user');

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tgl_kembali_aktual', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tgl_kembali_aktual', '<=', $request->sampai_tanggal);
        }
        if ($request->filled('status_pengembalian')) {
            $query->where('status_pengembalian', $request->status_pengembalian);
        }
        if ($request->filled('kondisi_alat')) {
            $query->where('kondisi_alat', $request->kondisi_alat);
        }

        $pengembalian = $query->latest('tgl_kembali_aktual')->get();

        return Excel::download(new LaporanPengembalianExport($pengembalian), 'Laporan-Pengembalian-' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Template pesan WhatsApp
     */
    private function getWhatsAppMessageTemplate(Pengembalian $pengembalian): string
    {
        $peminjam = $pengembalian->peminjaman->user;
        $alat = $pengembalian->peminjaman->alat;
        $tanggalPengembalian = Carbon::parse($pengembalian->tgl_kembali_aktual)->format('d/m/Y');

        $kondisiMap = [
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            'hilang' => 'Hilang',
        ];
        $kondisi = $kondisiMap[$pengembalian->kondisi_alat] ?? ucfirst($pengembalian->kondisi_alat);
        $denda = $pengembalian->denda > 0 ? 'Rp ' . number_format($pengembalian->denda, 0, ',', '.') : 'Tidak ada denda';

        // Hitung keterlambatan
        $tglRencana = Carbon::parse($pengembalian->peminjaman->tgl_kembali_direncanakan)->startOfDay();
        $tglKembali = Carbon::parse($pengembalian->tgl_kembali_aktual)->startOfDay();
        $terlambatHari = $tglKembali->diffInDays($tglRencana, false);

        $statusKeterlambatan = "";
        if ($terlambatHari > 0) {
            $statusKeterlambatan = "\n⚠️ *Terlambat {$terlambatHari} hari* ⚠️";
        } elseif ($terlambatHari == 0) {
            $statusKeterlambatan = "\n✓ *Tepat waktu*";
        } else {
            $statusKeterlambatan = "\n↺ *Kembali lebih awal " . abs($terlambatHari) . " hari*";
        }

        return "📢 *Informasi Pengembalian Alat*
        
Halo *{$peminjam->name}*,

Berikut adalah rincian pengembalian alat Anda:
• *Nama Alat*: {$alat->nama_alat}
• *Tanggal Pengembalian*: {$tanggalPengembalian}
• *Kondisi Alat*: {$kondisi}
• *Denda*: {$denda}{$statusKeterlambatan}

Terima kasih telah menggunakan layanan kami.

- *Petugas SIMSAR PPLG*";
    }
}
