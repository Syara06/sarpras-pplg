<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Petugas</title>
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
                <div class="px-8 py-6">
                    <h1 class="text-3xl font-bold text-gray-900">📊 Laporan</h1>
                    <p class="text-gray-600 mt-2">Lihat laporan peminjaman, pengembalian, dan stok alat</p>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8 space-y-6">
                <!-- Laporan Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Laporan Peminjaman Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition border-t-4 border-blue-500">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-2xl">📋</h2>
                                <span class="text-4xl font-bold text-blue-300">1</span>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Laporan Peminjaman</h3>
                            <p class="text-gray-600 text-sm mb-4">Daftar siapa saja yang meminjam alat, kapan, dan status peminjaman mereka.</p>
                            <a href="{{ route('petugas.laporan.peminjaman') }}" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition font-semibold text-sm gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Lihat Laporan
                            </a>
                        </div>
                    </div>

                    <!-- Laporan Pengembalian Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition border-t-4 border-green-500">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-2xl">↩️</h2>
                                <span class="text-4xl font-bold text-green-300">2</span>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Laporan Pengembalian</h3>
                            <p class="text-gray-600 text-sm mb-4">Data barang yang sudah dikembalikan, kondisinya, dan denda (jika ada).</p>
                            <a href="{{ route('petugas.laporan.pengembalian') }}" class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-semibold text-sm gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Lihat Laporan
                            </a>
                        </div>
                    </div>

                    <!-- Laporan Stok Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition border-t-4 border-yellow-500">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-2xl">📦</h2>
                                <span class="text-4xl font-bold text-yellow-300">3</span>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Laporan Stok Alat</h3>
                            <p class="text-gray-600 text-sm mb-4">Catatan keluar-masuk barang dan status stok alat saat ini.</p>
                            <a href="{{ route('petugas.laporan.stok') }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition font-semibold text-sm gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Lihat Laporan
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Info Section -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-3">💡 Tips Menggunakan Laporan</h3>
                    <ul class="text-blue-800 space-y-2 text-sm">
                        <li>✅ Gunakan <strong>Filter Tanggal</strong> untuk laporan mingguan atau bulanan</li>
                        <li>✅ Gunakan <strong>Filter Status</strong> untuk melihat laporan spesifik (belum terverifikasi, rusak, dll)</li>
                        <li>✅ Klik tombol <strong>🖨️ Cetak PDF</strong> untuk download dan print laporan</li>
                        <li>✅ Laporan bisa disajikan ke kepala lab atau pembimbing tanpa perlu cek data satu-satu</li>
                    </ul>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
