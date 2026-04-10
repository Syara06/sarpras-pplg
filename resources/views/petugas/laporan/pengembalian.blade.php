<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengembalian - Petugas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-50 via-blue-50 to-yellow-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('components.sidebar-petugas')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <!-- Top Bar -->
            <div class="bg-gradient-to-r from-blue-100 to-blue-100 border-b border-gray-200">
                <div class="px-8 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">↩️ Laporan Pengembalian</h1>
                        <p class="text-gray-600 mt-2">Total: <strong>{{ $pengembalian->count() }} transaksi</strong></p>
                    </div>
                    <a href="{{ route('petugas.laporan.pengembalian.pdf', request()->query()) }}" class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Cetak PDF
                    </a>
                    <a href="{{ route('petugas.laporan.pengembalian.excel', request()->query()) }}" class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Export Excel
                    </a>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8 space-y-6">

    <!-- Filter Form -->
    <div class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
        <form method="GET" action="{{ route('petugas.laporan.pengembalian') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Dari Tanggal</label>
                <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Sampai Tanggal</label>
                <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                <select name="status_pengembalian" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Semua Status --</option>
                    <option value="pending" @selected(request('status_pengembalian') == 'pending')>Menunggu Verifikasi</option>
                    <option value="approved" @selected(request('status_pengembalian') == 'approved')>Disetujui</option>
                    <option value="rejected" @selected(request('status_pengembalian') == 'rejected')>Ditolak</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kondisi</label>
                <select name="kondisi_alat" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Semua Kondisi --</option>
                    <option value="baik" @selected(request('kondisi_alat') == 'baik')>Baik</option>
                    <option value="rusak_ringan" @selected(request('kondisi_alat') == 'rusak_ringan')>Rusak Ringan</option>
                    <option value="rusak_berat" @selected(request('kondisi_alat') == 'rusak_berat')>Rusak Berat</option>
                    <option value="hilang" @selected(request('kondisi_alat') == 'hilang')>Hilang</option>
                </select>
            </div>
            <div class="flex gap-2 items-end">
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                    🔍 Filter
                </button>
                <a href="{{ route('petugas.laporan.pengembalian') }}" 
                   class="flex-1 px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white font-semibold rounded-lg transition text-center">
                    ↺ Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
        @if($pengembalian->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold">No</th>
                            <th class="px-6 py-3 text-left font-semibold">ID Alat</th>
                            <th class="px-6 py-3 text-left font-semibold">Peminjam</th>
                            <th class="px-6 py-3 text-left font-semibold">Alat</th>
                            <th class="px-6 py-3 text-left font-semibold">Tgl Kembali</th>
                            <th class="px-6 py-3 text-left font-semibold">Petugas</th>
                            <th class="px-6 py-3 text-left font-semibold">Kondisi</th>
                            <th class="px-6 py-3 text-right font-semibold">Denda (Rp)</th>
                            <th class="px-6 py-3 text-left font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengembalian as $item)
                            <tr class="hover:bg-gray-50 border-t border-gray-200">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ ($pengembalian->currentPage() - 1) * $pengembalian->perPage() + $loop->iteration }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $item->peminjaman->id_alat ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $item->peminjaman->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->peminjaman->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $item->peminjaman->alat->nama_alat }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $item->tgl_kembali_aktual->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $item->user->name ?? 'Sistem' }}</td>
                                <td class="px-6 py-4">
                                    @switch($item->kondisi_alat)
                                        @case('baik')
                                            <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">✓ Baik</span>
                                            @break
                                        @case('rusak_ringan')
                                            <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">⚠ Rusak Ringan</span>
                                            @break
                                        @case('rusak_berat')
                                            <span class="inline-block px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">✗ Rusak Berat</span>
                                            @break
                                        @case('hilang')
                                            <span class="inline-block px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-semibold">✗ Hilang</span>
                                            @break
                                    @endswitch
                                </td>
                                <td class="px-6 py-4 text-right font-mono font-semibold text-blue-600">
                                    Rp {{ number_format($item->denda, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    @switch($item->status_pengembalian)
                                        @case('pending')
                                            <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">⏳ Menunggu</span>
                                            @break
                                        @case('approved')
                                            <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">✅ Disetujui</span>
                                            @break
                                        @case('rejected')
                                            <span class="inline-block px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">❌ Ditolak</span>
                                            @break
                                    @endswitch
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $pengembalian->links() }}
                </div>
            </div>

            <!-- Total Denda Summary -->
            <div class="border-t-2 border-gray-300 bg-gradient-to-r from-blue-50 to-blue-100 px-6 py-4">
                <div class="flex justify-between items-center">
                    <span class="text-lg font-bold text-gray-800">💰 Total Denda:</span>
                    <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($pengembalian->sum('denda'), 0, ',', '.') }}</span>
                </div>
                <p class="text-xs text-gray-600 mt-2">
                    Total {{ $pengembalian->count() }} pengembalian | 
                    Disetujui: {{ $pengembalian->where('status_pengembalian', 'approved')->count() }} | 
                    Menunggu: {{ $pengembalian->where('status_pengembalian', 'pending')->count() }}
                </p>
            </div>
        @else
            <div class="text-center py-16">
                <div class="text-5xl mb-4">📭</div>
                <p class="text-lg font-semibold text-gray-700">Tidak ada data pengembalian</p>
                <p class="text-gray-500 mt-2">Coba ubah filter atau kembali ke halaman utama</p>
                <div class="mt-6">
                    <a href="{{ route('petugas.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                        ← Kembali ke Dashboard
                    </a>
                </div>
            </div>
        @endif
            </div>
        </main>
    </div>
</body>
</html>
