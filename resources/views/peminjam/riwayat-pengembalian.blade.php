<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengembalian - Praukk Sarpras</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-blue-50 via-blue-50 to-yellow-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('components.sidebar-peminjam')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <header class="bg-white border-b border-gray-100 px-10 py-6 flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Katalog Alat</h1>
                    <p class="text-sm text-gray-400 font-medium">Pilih alat yang ingin kamu pinjam hari ini</p>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-sm font-bold text-slate-600">{{ Auth::user()->name }}</span>
                    <div
                        class="w-10 h-10 bg-[#DBEAFE] rounded-xl flex items-center justify-center text-[#1E40AF] font-bold border border-[#93C5FD]">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>
            
            <div class="p-8">
                <!-- Header -->
                <div class="mb-6">
                    <h2 class="text-3xl font-bold text-blue-700">Riwayat Pengembalian</h2>
                    <p class="text-gray-600 mt-2">Lihat semua data pengembalian dan denda Anda</p>
                </div>

                <!-- Pengembalian Table -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    @if ($pengembalian->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-blue-100 border-b border-blue-200">
                                    <tr>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            ID</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Alat</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Tgl Kembali</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Kondisi</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Denda</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Metode Bayar</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Status Bayar</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Status</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($pengembalian as $item)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-8 py-4 text-sm text-gray-900 font-medium">
                                                #{{ $item->id_pengembalian }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-900">
                                                {{ $item->peminjaman->alat->nama_alat }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">
                                                {{ $item->tgl_kembali_aktual->format('d M Y') }}</td>
                                            <td class="px-8 py-4 text-sm">
                                                @switch($item->kondisi_alat)
                                                    @case('baik')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Baik</span>
                                                    @break

                                                    @case('rusak_ringan')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Rusak
                                                            Ringan</span>
                                                    @break

                                                    @case('rusak_berat')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Rusak
                                                            Berat</span>
                                                    @break
                                                @endswitch
                                            </td>
                                            <td class="px-8 py-4 text-sm font-semibold text-red-600">Rp
                                                {{ number_format($item->denda, 0, ',', '.') }}</td>
                                            <td class="px-8 py-4 text-sm">
                                                @if ($item->metode_pembayaran)
                                                    @if ($item->metode_pembayaran === 'tunai')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">💵
                                                            Tunai</span>
                                                    @else
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-purple-700 bg-purple-100 rounded-full">📱
                                                            QRIS</span>
                                                    @endif
                                                @elseif($item->denda > 0)
                                                    <span
                                                        class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Belum
                                                        Ada Metode</span>
                                                @else
                                                    <span
                                                        class="px-3 py-1 text-xs font-semibold text-gray-600 bg-gray-100 rounded-full">-</span>
                                                @endif
                                            </td>
                                            <td class="px-8 py-4 text-sm">
                                                @if ($item->metode_pembayaran || $item->denda > 0)
                                                    @if ($item->status_pembayaran === 'belum_dibayar' || is_null($item->status_pembayaran))
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Belum
                                                            Bayar</span>
                                                    @elseif($item->status_pembayaran === 'menunggu_verifikasi')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Verifikasi</span>
                                                    @elseif($item->status_pembayaran === 'terbayar')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Terbayar</span>
                                                    @else
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Belum
                                                            Bayar</span>
                                                    @endif
                                                @else
                                                    <span
                                                        class="px-3 py-1 text-xs font-semibold text-gray-600 bg-gray-100 rounded-full">-</span>
                                                @endif
                                            </td>
                                            <td class="px-8 py-4 text-sm">
                                                @switch($item->status_pengembalian)
                                                    @case('pending')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Menunggu</span>
                                                    @break

                                                    @case('approved')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Disetujui</span>
                                                    @break

                                                    @case('rejected')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Ditolak</span>
                                                    @break
                                                @endswitch
                                            </td>
                                            <td class="px-8 py-4 text-sm">
                                                @if ($item->denda > 0 && $item->status_pembayaran !== 'terbayar')
                                                    <a href="{{ route('peminjam.bayar-denda', $item->id_pengembalian) }}"
                                                        class="px-4 py-2 bg-red-500 text-white text-xs font-semibold rounded-lg hover:bg-red-600 transition">
                                                        💰 Bayar Denda
                                                    </a>
                                                @elseif($item->denda > 0 && $item->status_pembayaran === 'terbayar')
                                                    <span
                                                        class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Selesai</span>
                                                @else
                                                    <span class="text-gray-400 text-xs">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="px-8 py-4 border-t border-gray-200">
                            {{ $pengembalian->links() }}
                        </div>

                        <!-- Summary -->
                        <div class="px-8 py-6 bg-gradient-to-r from-yellow-50 to-yellow-100 border-t border-yellow-200">
                            <p class="text-gray-700 font-semibold">Total Denda: <span class="text-red-700 text-lg">Rp
                                    {{ number_format($pengembalian->sum('denda'), 0, ',', '.') }}</span></p>
                        </div>
                    @else
                        <div class="px-8 py-16 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                </path>
                            </svg>
                            <p class="text-gray-600 text-sm">Anda belum memiliki riwayat pengembalian</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>
