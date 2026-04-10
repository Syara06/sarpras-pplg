<?php

namespace App\Http\Controllers;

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
            ->paginate(15);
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
            'catatan' => 'nullable|string',
        ]);

        $peminjaman->update($validated);

        return redirect()->route('petugas.peminjaman.index')
            ->with('success', 'Status peminjaman berhasil diperbarui');
    }

    public function pengembalianIndex()
    {
        $pengembalian = Pengembalian::with('peminjaman.user', 'peminjaman.alat', 'user')->paginate(15);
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
            'kondisi_alat' => 'required|in:baik,rusak_ringan,rusak_berat,hilang',
            'denda' => 'required|numeric|min:0',
            'catatan_petugas' => 'nullable|string|max:500',
        ]);

        // Update pengembalian with kondisi and denda
        $pengembalian->update([
            'kondisi_alat' => $validated['kondisi_alat'],
            'denda' => $validated['denda'],
            'status_pengembalian' => $validated['status_pengembalian'],
        ]);

        // If approved, update peminjaman status to 'returned'
        if ($validated['status_pengembalian'] === 'approved') {
            $pengembalian->peminjaman->update([
                'status_peminjaman' => 'returned'
            ]);
        }

        return redirect()->route('petugas.pengembalian.index')
            ->with('success', 'Status pengembalian berhasil diperbarui');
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

        $peminjaman = $query->latest('tgl_pinjam')->paginate(20);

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

        $pengembalian = $query->latest('tgl_kembali_aktual')->paginate(20);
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

        $stok = $query->latest('tanggal_transaksi')->paginate(20);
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
        $tools = Tool::with('category')->paginate(15);
        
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
            'stock' => 'required|integer|min:0',
            'condition' => 'required|in:Baik,Rusak,Diperbaiki',
            'description' => 'nullable|string|max:1000',
        ]);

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
            'stock' => 'required|integer|min:0',
            'condition' => 'required|in:Baik,Rusak,Diperbaiki',
            'description' => 'nullable|string|max:1000',
        ]);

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
}
