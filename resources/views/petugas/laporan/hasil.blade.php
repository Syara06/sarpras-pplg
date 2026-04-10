<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Laporan - Petugas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-purple-50 via-blue-50 to-pink-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('components.sidebar-petugas')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <!-- Top Bar -->
            <div class="bg-gradient-to-r from-purple-100 to-blue-100 border-b border-gray-200">
                <div class="px-8 py-6 flex justify-between items-center">
                    <h1 class="text-3xl font-bold text-gray-900">Hasil Laporan</h1>
                    <button onclick="window.print()" class="px-6 py-2 bg-purple-400 text-white rounded-lg hover:bg-purple-500 transition font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Cetak
                    </button>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Back Button -->
                <a href="{{ route('petugas.laporan.index') }}" class="text-purple-600 hover:text-purple-700 mb-6 inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Kembali
                </a>

                <!-- Report Info -->
                <div class="mb-6">
                    <p class="text-gray-600">
                        @switch($jenis_laporan)
                                @case('peminjaman')
                                    Laporan Peminjaman Alat
                                    @break
                                @case('pengembalian')
                                    Laporan Pengembalian Alat
                                    @break
                                @case('denda')
                                    Laporan Denda
                                    @break
                            @endswitch
                            @if($filter['dari_tanggal'])
                                ({{ $filter['dari_tanggal'] ?? '-' }} hingga {{ $filter['sampai_tanggal'] ?? '-' }})
                            @endif
                        </p>
                    </div>
                    <button onclick="window.print()" class="px-6 py-2 bg-purple-400 text-white rounded-lg hover:bg-purple-500 transition font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Cetak
                    </button>
                </div>

                <!-- Report Data -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    @if($data->count() > 0)
                        <div class="overflow-x-auto">
                            @if($jenis_laporan === 'peminjaman')
                                <!-- Peminjaman Report -->
                                <table class="w-full">
                                    <thead class="bg-purple-100 border-b border-purple-200">
                                        <tr>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">ID</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">User</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Alat</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Tgl Pinjam</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Tgl Kembali</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($data as $item)
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-8 py-4 text-sm text-gray-900">#{{ $item->id_peminjaman }}</td>
                                                <td class="px-8 py-4 text-sm text-gray-900">{{ $item->user->name }}</td>
                                                <td class="px-8 py-4 text-sm text-gray-600">{{ $item->alat->nama_alat }}</td>
                                                <td class="px-8 py-4 text-sm text-gray-600">{{ $item->tgl_pinjam->format('d M Y') }}</td>
                                                <td class="px-8 py-4 text-sm text-gray-600">{{ $item->tgl_kembali_direncanakan->format('d M Y') }}</td>
                                                <td class="px-8 py-4 text-sm">
                                                    @switch($item->status_peminjaman)
                                                        @case('belum_disetujui')
                                                            <span class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Menunggu</span>
                                                            @break
                                                        @case('disetujui')
                                                            <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Disetujui</span>
                                                            @break
                                                        @case('rejected')
                                                            <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Ditolak</span>
                                                            @break
                                                    @endswitch
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                            @elseif($jenis_laporan === 'pengembalian')
                                <!-- Pengembalian Report -->
                                <table class="w-full">
                                    <thead class="bg-purple-100 border-b border-purple-200">
                                        <tr>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">ID</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">User</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Alat</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Tgl Kembali</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Kondisi</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Denda</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($data as $item)
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-8 py-4 text-sm text-gray-900">#{{ $item->id_pengembalian }}</td>
                                                <td class="px-8 py-4 text-sm text-gray-900">{{ $item->peminjaman->user->name }}</td>
                                                <td class="px-8 py-4 text-sm text-gray-600">{{ $item->peminjaman->alat->nama_alat }}</td>
                                                <td class="px-8 py-4 text-sm text-gray-600">{{ $item->tgl_kembali_aktual->format('d M Y') }}</td>
                                                <td class="px-8 py-4 text-sm">
                                                    @switch($item->kondisi_alat)
                                                        @case('baik')
                                                            <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Baik</span>
                                                            @break
                                                        @case('rusak_ringan')
                                                            <span class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Rusak Ringan</span>
                                                            @break
                                                        @case('rusak_berat')
                                                            <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Rusak Berat</span>
                                                            @break
                                                    @endswitch
                                                </td>
                                                <td class="px-8 py-4 text-sm font-semibold">Rp {{ number_format($item->denda, 0, ',', '.') }}</td>
                                                <td class="px-8 py-4 text-sm">
                                                    @switch($item->status_pengembalian)
                                                        @case('pending')
                                                            <span class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Menunggu</span>
                                                            @break
                                                        @case('approved')
                                                            <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Disetujui</span>
                                                            @break
                                                        @case('rejected')
                                                            <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Ditolak</span>
                                                            @break
                                                    @endswitch
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                            @elseif($jenis_laporan === 'denda')
                                <!-- Denda Report -->
                                <table class="w-full">
                                    <thead class="bg-purple-100 border-b border-purple-200">
                                        <tr>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">ID</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">User</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Alat</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Tgl Kembali</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Kondisi</th>
                                            <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Denda</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($data as $item)
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-8 py-4 text-sm text-gray-900">#{{ $item->id_pengembalian }}</td>
                                                <td class="px-8 py-4 text-sm text-gray-900">{{ $item->peminjaman->user->name }}</td>
                                                <td class="px-8 py-4 text-sm text-gray-600">{{ $item->peminjaman->alat->nama_alat }}</td>
                                                <td class="px-8 py-4 text-sm text-gray-600">{{ $item->tgl_kembali_aktual->format('d M Y') }}</td>
                                                <td class="px-8 py-4 text-sm">
                                                    @switch($item->kondisi_alat)
                                                        @case('baik')
                                                            <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Baik</span>
                                                            @break
                                                        @case('rusak_ringan')
                                                            <span class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Rusak Ringan</span>
                                                            @break
                                                        @case('rusak_berat')
                                                            <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Rusak Berat</span>
                                                            @break
                                                    @endswitch
                                                </td>
                                                <td class="px-8 py-4 text-sm font-bold text-red-600">Rp {{ number_format($item->denda, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                        <tr class="bg-purple-50 font-bold">
                                            <td colspan="5" class="px-8 py-4 text-right">TOTAL DENDA:</td>
                                            <td class="px-8 py-4 text-lg text-red-600">Rp {{ number_format($data->sum('denda'), 0, ',', '.') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            @endif
                        </div>

                        <!-- Summary Stats -->
                        <div class="px-8 py-6 bg-gradient-to-r from-purple-100 to-purple-50 border-t border-purple-200">
                            <p class="text-gray-700 font-semibold">Total Data: <span class="text-purple-700 text-lg">{{ $data->count() }}</span></p>
                        </div>

                    @else
                        <div class="px-8 py-16 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="text-gray-600 text-sm mb-4">Tidak ada data yang sesuai dengan filter</p>
                            <a href="{{ route('petugas.laporan.index') }}" class="px-4 py-2 bg-purple-400 text-white rounded-lg hover:bg-purple-500 transition inline-block">
                                Kembali ke Laporan
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <style>
        @media print {
            body {
                background: white;
            }
            .flex {
                display: none;
            }
            .flex-1 {
                display: block;
            }
            main {
                flex: 1;
            }
            button {
                display: none;
            }
        }
    </style>
</body>
</html>
