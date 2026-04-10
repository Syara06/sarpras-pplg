<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - Praukk Sarpras</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-purple-50 via-blue-50 to-pink-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar Component -->
        @include('components.sidebar-petugas')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <!-- Top Bar -->
            <div class="bg-gradient-to-r from-purple-100 to-blue-100 border-b border-gray-200">
                <div class="px-8 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Dashboard Petugas</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-gray-600 font-medium">{{ Auth::user()->name }}</span>
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-blue-400 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <!-- Peminjaman Menunggu Persetujuan -->
                    <div class="bg-gradient-to-br from-blue-100 to-blue-50 rounded-lg shadow-sm border-l-4 border-blue-500 p-6">
                        <div class="flex flex-col justify-between h-full">
                            <p class="text-blue-700 text-xs font-semibold mb-2 uppercase">Menunggu Persetujuan</p>
                            <div class="flex items-end justify-between">
                                <p class="text-3xl font-bold text-blue-800">{{ $totalPeminjamanMenunggu }}</p>
                                <svg class="w-10 h-10 text-blue-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Pengembalian Menunggu Persetujuan -->
                    <div class="bg-gradient-to-br from-pink-100 to-pink-50 rounded-lg shadow-sm border-l-4 border-pink-500 p-6">
                        <div class="flex flex-col justify-between h-full">
                            <p class="text-pink-700 text-xs font-semibold mb-2 uppercase">Kembali Menunggu</p>
                            <div class="flex items-end justify-between">
                                <p class="text-3xl font-bold text-pink-800">{{ $totalPengembalianMenunggu }}</p>
                                <svg class="w-10 h-10 text-pink-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Peminjaman Bulan Ini -->
                    <div class="bg-gradient-to-br from-green-100 to-green-50 rounded-lg shadow-sm border-l-4 border-green-500 p-6">
                        <div class="flex flex-col justify-between h-full">
                            <p class="text-green-700 text-xs font-semibold mb-2 uppercase">Bulan Ini</p>
                            <div class="flex items-end justify-between">
                                <p class="text-3xl font-bold text-green-800">{{ $peminjamanBulanIni }}</p>
                                <svg class="w-10 h-10 text-green-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 8c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm0 2c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Pengembalian Bulan Ini -->
                    <div class="bg-gradient-to-br from-yellow-100 to-yellow-50 rounded-lg shadow-sm border-l-4 border-yellow-500 p-6">
                        <div class="flex flex-col justify-between h-full">
                            <p class="text-yellow-700 text-xs font-semibold mb-2 uppercase">Kembali Bulan Ini</p>
                            <div class="flex items-end justify-between">
                                <p class="text-3xl font-bold text-yellow-800">{{ $pengembalianBulanIni }}</p>
                                <svg class="w-10 h-10 text-yellow-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Menu Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Mengelola Peminjaman -->
                    <a href="{{ route('petugas.peminjaman.index') }}" class="group">
                        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition p-6 border border-purple-200 hover:border-purple-400 cursor-pointer h-full">
                            <div class="mb-4">
                                <svg class="w-12 h-12 text-purple-400 group-hover:text-purple-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-purple-600 transition">Mengelola Peminjaman</h3>
                            <p class="text-gray-600 text-sm">Lihat, tinjau, dan setujui permintaan peminjaman alat dari pengguna</p>
                        </div>
                    </a>

                    <!-- Mengelola Pengembalian -->
                    <a href="{{ route('petugas.pengembalian.index') }}" class="group">
                        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition p-6 border border-blue-200 hover:border-blue-400 cursor-pointer h-full">
                            <div class="mb-4">
                                <svg class="w-12 h-12 text-blue-400 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition">Mengelola Pengembalian</h3>
                            <p class="text-gray-600 text-sm">Lihat, tinjau, dan setujui permintaan pengembalian alat dari pengguna</p>
                        </div>
                    </a>

                    <!-- Mencetak Laporan -->
                    <a href="{{ route('petugas.laporan.index') }}" class="group">
                        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition p-6 border border-pink-200 hover:border-pink-400 cursor-pointer h-full">
                            <div class="mb-4">
                                <svg class="w-12 h-12 text-pink-400 group-hover:text-pink-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-pink-600 transition">Laporan</h3>
                            <p class="text-gray-600 text-sm">Generate laporan peminjaman, pengembalian, dan denda peralatan</p>
                        </div>
                    </a>
                </div>

                <!-- Recent Peminjaman -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-8">
                    <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-blue-100 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-bold text-gray-900">📋 Peminjaman Terbaru</h3>
                            <a href="{{ route('petugas.peminjaman.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">Lihat Semua →</a>
                        </div>
                    </div>
                    
                    @if($recentPeminjaman->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Nama</th>
                                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Alat</th>
                                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Tgl Pinjam</th>
                                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentPeminjaman as $item)
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-6 py-3 font-medium text-gray-900">{{ $item->user->name }}</td>
                                            <td class="px-6 py-3 text-gray-600">{{ $item->alat->nama_alat }}</td>
                                            <td class="px-6 py-3 text-gray-600">{{ $item->tgl_pinjam->format('d M Y') }}</td>
                                            <td class="px-6 py-3">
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
                                                    @case('returned')
                                                        <span class="px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">Dikembalikan</span>
                                                        @break
                                                @endswitch
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="px-6 py-8 text-center text-gray-500">
                            Tidak ada data peminjaman
                        </div>
                    @endif
                </div>

                <!-- Recent Pengembalian -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-pink-50 to-pink-100 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-bold text-gray-900">↩️ Pengembalian Terbaru</h3>
                            <a href="{{ route('petugas.pengembalian.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">Lihat Semua →</a>
                        </div>
                    </div>
                    
                    @if($recentPengembalian->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Nama</th>
                                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Alat</th>
                                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Tgl Kembali</th>
                                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Kondisi</th>
                                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentPengembalian as $item)
                                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                                            <td class="px-6 py-3 font-medium text-gray-900">{{ $item->peminjaman->user->name }}</td>
                                            <td class="px-6 py-3 text-gray-600">{{ $item->peminjaman->alat->nama_alat }}</td>
                                            <td class="px-6 py-3 text-gray-600">{{ $item->tgl_kembali_aktual->format('d M Y') }}</td>
                                            <td class="px-6 py-3">
                                                @switch($item->kondisi_alat)
                                                    @case('baik')
                                                        <span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded">Baik</span>
                                                        @break
                                                    @case('rusak_ringan')
                                                        <span class="px-2 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded">Rusak Ringan</span>
                                                        @break
                                                    @case('rusak_berat')
                                                        <span class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded">Rusak Berat</span>
                                                        @break
                                                    @case('hilang')
                                                        <span class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded">Hilang</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td class="px-6 py-3">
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
                        </div>
                    @else
                        <div class="px-6 py-8 text-center text-gray-500">
                            Tidak ada data pengembalian
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>
