<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Praukk Sarpras</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-50 via-blue-50 to-yellow-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('components.sidebar-peminjam')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <div class="p-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-4xl font-bold text-blue-700">Dashboard</h1>
                    <p class="text-gray-600 mt-2">Selamat datang, {{ Auth::user()->name }}</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <!-- Total Peminjaman -->
                    <div class="bg-gradient-to-br from-blue-100 to-blue-50 rounded-lg shadow-sm p-6 border-l-4 border-blue-400">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-600 text-sm font-medium mb-2">Total Peminjaman</p>
                                <p class="text-3xl font-bold text-blue-700">{{ $totalPeminjaman }}</p>
                            </div>
                            <svg class="w-10 h-10 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Menunggu Persetujuan -->
                    <div class="bg-gradient-to-br from-amber-100 to-amber-50 rounded-lg shadow-sm p-6 border-l-4 border-amber-400">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-600 text-sm font-medium mb-2">Menunggu Persetujuan</p>
                                <p class="text-3xl font-bold text-amber-700">{{ $peminjamanMenunggu }}</p>
                            </div>
                            <svg class="w-10 h-10 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Disetujui -->
                    <div class="bg-gradient-to-br from-green-100 to-green-50 rounded-lg shadow-sm p-6 border-l-4 border-green-400">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-600 text-sm font-medium mb-2">Peminjaman Disetujui</p>
                                <p class="text-3xl font-bold text-green-700">{{ $peminjamanDisetujui }}</p>
                            </div>
                            <svg class="w-10 h-10 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Total Denda -->
                    <div class="bg-gradient-to-br from-red-100 to-red-50 rounded-lg shadow-sm p-6 border-l-4 border-red-400">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-600 text-sm font-medium mb-2">Total Denda</p>
                                <p class="text-3xl font-bold text-red-700">Rp {{ number_format($totalDenda, 0, ',', '.') }}</p>
                            </div>
                            <svg class="w-10 h-10 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Peminjaman Terbaru -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-900">Peminjaman Terbaru</h3>
                            <a href="{{ route('peminjam.riwayat-peminjaman') }}" class="text-blue-600 hover:text-blue-700 text-sm font-semibold">Lihat Semua</a>
                        </div>
                        <div class="space-y-3">
                            @if($peminjamanTerbaru->count() > 0)
                                @foreach($peminjamanTerbaru as $item)
                                    <div class="p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded border border-blue-200 hover:border-blue-400 transition">
                                        <div class="flex justify-between items-start mb-2">
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ $item->alat->nama_alat }}</p>
                                                <p class="text-sm text-gray-600">{{ $item->alat->category->nama_kategori ?? 'N/A' }}</p>
                                            </div>
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                @if($item->status_peminjaman === 'belum_disetujui')
                                                    text-amber-700 bg-amber-100
                                                @elseif($item->status_peminjaman === 'disetujui')
                                                    text-green-700 bg-green-100
                                                @else
                                                    text-red-700 bg-red-100
                                                @endif
                                            ">
                                                @switch($item->status_peminjaman)
                                                    @case('belum_disetujui')
                                                        Menunggu
                                                        @break
                                                    @case('disetujui')
                                                        Disetujui
                                                        @break
                                                    @case('rejected')
                                                        Ditolak
                                                        @break
                                                @endswitch
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-500">{{ $item->tgl_pinjam->format('d M Y') }} - {{ $item->tgl_kembali_direncanakan->format('d M Y') }}</p>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-gray-600 text-sm text-center py-8">Anda belum memiliki data peminjaman</p>
                            @endif
                        </div>
                    </div>

                    <!-- Pengembalian Terbaru -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-900">Pengembalian Terbaru</h3>
                            <a href="{{ route('peminjam.riwayat-pengembalian') }}" class="text-blue-600 hover:text-blue-700 text-sm font-semibold">Lihat Semua</a>
                        </div>
                        <div class="space-y-3">
                            @if($pengembalianTerbaru->count() > 0)
                                @foreach($pengembalianTerbaru as $item)
                                    <div class="p-4 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded border border-yellow-200 hover:border-yellow-400 transition">
                                        <div class="flex justify-between items-start mb-2">
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ $item->peminjaman->alat->nama_alat }}</p>
                                                <p class="text-sm text-gray-600">Kondisi: 
                                                    @switch($item->kondisi_alat)
                                                        @case('baik')
                                                            <span class="text-green-600">Baik</span>
                                                            @break
                                                        @case('rusak_ringan')
                                                            <span class="text-amber-600">Rusak Ringan</span>
                                                            @break
                                                        @case('rusak_berat')
                                                            <span class="text-red-600">Rusak Berat</span>
                                                            @break
                                                    @endswitch
                                                </p>
                                            </div>
                                            <span class="text-red-600 font-semibold">Rp {{ number_format($item->denda, 0, ',', '.') }}</span>
                                        </div>
                                        <p class="text-sm text-gray-500">{{ $item->tgl_kembali_aktual->format('d M Y') }}</p>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-gray-600 text-sm text-center py-8">Anda belum memiliki data pengembalian</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
