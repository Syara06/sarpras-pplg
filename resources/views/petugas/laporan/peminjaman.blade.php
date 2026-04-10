<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman - Petugas</title>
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
                        <h1 class="text-3xl font-bold text-gray-900">📋 Laporan Peminjaman</h1>
                        <p class="text-gray-600 mt-2">Total: <strong>{{ $peminjaman->count() }} transaksi</strong></p>
                    </div>
                    <a href="{{ route('petugas.laporan.peminjaman.pdf', request()->query()) }}" class="px-6 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Cetak PDF
                    </a>
                    <a href="{{ route('petugas.laporan.peminjaman.excel', request()->query()) }}" class="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Export Excel
                    </a>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Filter Form -->
                <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">🔍 Filter Laporan</h3>
                    <form method="GET" action="{{ route('petugas.laporan.peminjaman') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Dari Tanggal</label>
                            <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Sampai Tanggal</label>
                            <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 outline-none">
                                <option value="">-- Semua Status --</option>
                                <option value="belum_disetujui" @selected(request('status') == 'belum_disetujui')>Belum Disetujui</option>
                                <option value="disetujui" @selected(request('status') == 'disetujui')>Disetujui</option>
                                <option value="rejected" @selected(request('status') == 'rejected')>Ditolak</option>
                                <option value="returned" @selected(request('status') == 'returned')>Dikembalikan</option>
                            </select>
                        </div>
                        <div class="flex items-end gap-2">
                            <button type="submit" class="flex-1 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition font-semibold">
                                Filter
                            </button>
                            <a href="{{ route('petugas.laporan.peminjaman') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition font-semibold">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Laporan Table -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    @if($peminjaman->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-blue-100 border-b border-blue-200">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">No</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">ID Alat</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Peminjam</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Alat</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Jumlah</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Tgl Pinjam</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Tgl Rencana Kembali</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Tujuan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($peminjaman as $item)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $loop->iteration }}</td>
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->id_alat ?? '-' }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                <strong>{{ $item->user->name }}</strong><br>
                                                <span class="text-xs text-gray-500">{{ $item->user->email }}</span>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $item->alat->nama_alat }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $item->qty }} unit</td>
                                            <td class="px-6 py-4 text-sm text-gray-600">{{ $item->tgl_pinjam->format('d M Y') }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-600">{{ $item->tgl_kembali_direncanakan->format('d M Y') }}</td>
                                            <td class="px-6 py-4 text-sm">
                                                @switch($item->status_peminjaman)
                                                    @case('belum_disetujui')
                                                        <span class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">⏳ Menunggu</span>
                                                        @break
                                                    @case('disetujui')
                                                        <span class="px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">✅ Disetujui</span>
                                                        @break
                                                    @case('rejected')
                                                        <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">❌ Ditolak</span>
                                                        @break
                                                    @case('returned')
                                                        <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">✓ Dikembalikan</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($item->purpose, 30) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="px-8 py-4 border-t border-gray-200">
                            {{ $peminjaman->links() }}
                        </div>
                    @else
                        <div class="text-center py-16">
                            <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="text-gray-600 text-sm">Tidak ada data peminjaman</p>
                            <a href="{{ route('petugas.laporan.index') }}" class="text-blue-600 hover:text-blue-700 mt-4 inline-block">← Kembali ke Laporan</a>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>
