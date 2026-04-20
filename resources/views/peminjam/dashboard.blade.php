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
                <div class="mb-8">
                    <h1 class="text-4xl font-bold text-blue-700">Dashboard</h1>
                    <p class="text-gray-600 mt-2">Selamat datang, {{ Auth::user()->name }}</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <!-- Total Peminjaman -->
                    <div
                        class="bg-gradient-to-br from-blue-100 to-blue-50 rounded-lg shadow-sm p-6 border-l-4 border-blue-400">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-600 text-sm font-medium mb-2">Total Peminjaman</p>
                                <p class="text-3xl font-bold text-blue-700">{{ $totalPeminjaman }}</p>
                            </div>
                            <svg class="w-10 h-10 text-blue-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Menunggu Persetujuan -->
                    <div
                        class="bg-gradient-to-br from-amber-100 to-amber-50 rounded-lg shadow-sm p-6 border-l-4 border-amber-400">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-600 text-sm font-medium mb-2">Menunggu Persetujuan</p>
                                <p class="text-3xl font-bold text-amber-700">{{ $peminjamanMenunggu }}</p>
                            </div>
                            <svg class="w-10 h-10 text-amber-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Disetujui -->
                    <div
                        class="bg-gradient-to-br from-green-100 to-green-50 rounded-lg shadow-sm p-6 border-l-4 border-green-400">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-600 text-sm font-medium mb-2">Peminjaman Disetujui</p>
                                <p class="text-3xl font-bold text-green-700">{{ $peminjamanDisetujui }}</p>
                            </div>
                            <svg class="w-10 h-10 text-green-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Total Denda -->
                    <div
                        class="bg-gradient-to-br from-red-100 to-red-50 rounded-lg shadow-sm p-6 border-l-4 border-red-400">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-600 text-sm font-medium mb-2">Total Denda</p>
                                <p class="text-3xl font-bold text-red-700">Rp
                                    {{ number_format($totalDenda, 0, ',', '.') }}</p>
                            </div>
                            <svg class="w-10 h-10 text-red-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                    <!-- Kotak Peminjaman -->
                    <div class="bg-white border border-gray-300 rounded-2xl shadow-md p-5">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-800">📦 Peminjaman Terbaru</h3>
                            <a href="{{ route('peminjam.riwayat-peminjaman') }}"
                                class="text-sm text-blue-600 hover:underline">Lihat Semua →</a>
                        </div>
                        @if ($peminjamanTerbaru->count())
                            @foreach ($peminjamanTerbaru as $item)
                                <div class="border-b border-gray-100 py-3 last:border-0">
                                    <p class="font-semibold text-gray-900">{{ $item->alat->nama_alat }}</p>
                                    <p class="text-sm text-gray-500">{{ $item->alat->category->nama_kategori ?? '-' }}
                                    </p>
                                    <div class="flex justify-between items-center mt-1">
                                        <span class="text-xs text-gray-400">{{ $item->tgl_pinjam->format('d M Y') }} -
                                            {{ $item->tgl_kembali_direncanakan->format('d M Y') }}</span>
                                        <span
                                            class="text-xs px-2 py-1 rounded-full 
                            @if ($item->status_peminjaman == 'belum_disetujui') bg-amber-100 text-amber-700
                            @elseif($item->status_peminjaman == 'disetujui') bg-green-100 text-green-700
                            @else bg-red-100 text-red-700 @endif">
                                            {{ $item->status_peminjaman == 'belum_disetujui' ? 'Menunggu' : ($item->status_peminjaman == 'disetujui' ? 'Disetujui' : 'Ditolak') }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-gray-400 text-center py-6">Belum ada peminjaman</p>
                        @endif
                    </div>

                    <!-- Kotak Pengembalian -->
                    <div class="bg-white border border-gray-300 rounded-2xl shadow-md p-5">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-800">🔄 Pengembalian Terbaru</h3>
                            <a href="{{ route('peminjam.riwayat-pengembalian') }}"
                                class="text-sm text-blue-600 hover:underline">Lihat Semua →</a>
                        </div>
                        @if ($pengembalianTerbaru->count())
                            @foreach ($pengembalianTerbaru as $item)
                                <div class="border-b border-gray-100 py-3 last:border-0">
                                    <p class="font-semibold text-gray-900">{{ $item->peminjaman->alat->nama_alat }}
                                    </p>
                                    <p class="text-sm text-gray-500">Kondisi:
                                        <span
                                            class="font-medium 
                            @if ($item->kondisi_alat == 'baik') text-green-600
                            @elseif($item->kondisi_alat == 'rusak_ringan') text-amber-600
                            @else text-red-600 @endif">
                                            {{ $item->kondisi_alat == 'baik' ? 'Baik' : ($item->kondisi_alat == 'rusak_ringan' ? 'Rusak Ringan' : 'Rusak Berat') }}
                                        </span>
                                    </p>
                                    <div class="flex justify-between items-center mt-1">
                                        <span
                                            class="text-xs text-gray-400">{{ $item->tgl_kembali_aktual->format('d M Y') }}</span>
                                        <span class="text-xs font-semibold text-red-600">Rp
                                            {{ number_format($item->denda, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-gray-400 text-center py-6">Belum ada pengembalian</p>
                        @endif
                    </div>
                </div>
            </div>
    </div>
    </main>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
