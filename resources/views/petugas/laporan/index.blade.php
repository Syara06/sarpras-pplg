<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Petugas</title>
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
                <div class="px-8 py-6">
                    <h1 class="text-3xl font-bold text-gray-900">Laporan</h1>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">

                <!-- Report Generator Form -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Form -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h3 class="text-lg font-bold text-purple-700 mb-6">Filter Laporan</h3>

                            <form action="{{ route('petugas.laporan.generate') }}" method="POST" class="space-y-6">
                                @csrf

                                <div>
                                    <label for="jenis_laporan" class="block text-sm font-semibold text-gray-700 mb-2">Jenis Laporan</label>
                                    <select id="jenis_laporan" name="jenis_laporan" class="w-full rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-purple-500 p-3" required>
                                        <option value="">-- Pilih Jenis --</option>
                                        <option value="peminjaman">Laporan Peminjaman</option>
                                        <option value="pengembalian">Laporan Pengembalian</option>
                                        <option value="denda">Laporan Denda</option>
                                    </select>
                                    @error('jenis_laporan')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label for="dari_tanggal" class="block text-sm font-semibold text-gray-700 mb-2">Dari Tanggal</label>
                                    <input type="date" id="dari_tanggal" name="dari_tanggal" class="w-full rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-purple-500 p-3">
                                    @error('dari_tanggal')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label for="sampai_tanggal" class="block text-sm font-semibold text-gray-700 mb-2">Sampai Tanggal</label>
                                    <input type="date" id="sampai_tanggal" name="sampai_tanggal" class="w-full rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-purple-500 p-3">
                                    @error('sampai_tanggal')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit" class="w-full px-4 py-3 bg-purple-400 text-white rounded-lg hover:bg-purple-500 transition font-semibold">
                                    Generate Laporan
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Statistics -->
                    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Total Peminjaman -->
                        <div class="bg-gradient-to-br from-blue-100 to-blue-50 rounded-lg shadow-sm p-6 border-l-4 border-blue-400">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-gray-600 text-sm font-medium mb-2">Total Peminjaman</p>
                                    <p class="text-3xl font-bold text-blue-700">{{ $peminjaman->count() }}</p>
                                </div>
                                <svg class="w-10 h-10 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Total Pengembalian -->
                        <div class="bg-gradient-to-br from-pink-100 to-pink-50 rounded-lg shadow-sm p-6 border-l-4 border-pink-400">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-gray-600 text-sm font-medium mb-2">Total Pengembalian</p>
                                    <p class="text-3xl font-bold text-pink-700">{{ $pengembalian->count() }}</p>
                                </div>
                                <svg class="w-10 h-10 text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Total Denda -->
                        <div class="bg-gradient-to-br from-red-100 to-red-50 rounded-lg shadow-sm p-6 border-l-4 border-red-400">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-gray-600 text-sm font-medium mb-2">Total Denda</p>
                                    <p class="text-3xl font-bold text-red-700">Rp {{ number_format($pengembalian->sum('denda'), 0, ',', '.') }}</p>
                                </div>
                                <svg class="w-10 h-10 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Pengembalian Tertunda -->
                        <div class="bg-gradient-to-br from-amber-100 to-amber-50 rounded-lg shadow-sm p-6 border-l-4 border-amber-400">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-gray-600 text-sm font-medium mb-2">Pengembalian Tertunda</p>
                                    <p class="text-3xl font-bold text-amber-700">{{ $pengembalian->where('status_pengembalian', 'pending')->count() }}</p>
                                </div>
                                <svg class="w-10 h-10 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Recent Peminjaman -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Peminjaman Terbaru</h3>
                        <div class="space-y-3 max-h-64 overflow-y-auto">
                            @if($peminjaman->count() > 0)
                                @foreach($peminjaman->take(5) as $item)
                                    <div class="p-3 bg-blue-50 rounded border border-blue-200">
                                        <p class="font-semibold text-gray-900">{{ $item->user->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $item->alat->nama_alat }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $item->tgl_pinjam->format('d M Y') }}</p>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-gray-600 text-sm text-center py-8">Tidak ada data</p>
                            @endif
                        </div>
                    </div>

                    <!-- Recent Pengembalian -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Pengembalian Terbaru</h3>
                        <div class="space-y-3 max-h-64 overflow-y-auto">
                            @if($pengembalian->count() > 0)
                                @foreach($pengembalian->take(5) as $item)
                                    <div class="p-3 bg-pink-50 rounded border border-pink-200">
                                        <p class="font-semibold text-gray-900">{{ $item->peminjaman->user->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $item->peminjaman->alat->nama_alat }}</p>
                                        <p class="text-xs text-gray-500 mt-1">Denda: Rp {{ number_format($item->denda, 0, ',', '.') }}</p>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-gray-600 text-sm text-center py-8">Tidak ada data</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
