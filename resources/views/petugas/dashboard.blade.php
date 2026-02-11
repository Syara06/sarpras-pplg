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
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Peminjaman Menunggu Persetujuan -->
                    <div class="bg-gradient-to-br from-blue-100 to-blue-50 rounded-lg shadow-sm border-l-4 border-blue-500 p-6">
                        <div class="flex flex-col justify-between h-full">
                            <p class="text-blue-700 text-sm font-semibold mb-2">Peminjaman Menunggu Persetujuan</p>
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
                            <p class="text-pink-700 text-sm font-semibold mb-2">Pengembalian Menunggu Persetujuan</p>
                            <div class="flex items-end justify-between">
                                <p class="text-3xl font-bold text-pink-800">{{ $totalPengembalianMenunggu }}</p>
                                <svg class="w-10 h-10 text-pink-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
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

                <!-- Welcome Message -->
                <div class="bg-gradient-to-r from-purple-200 via-blue-200 to-pink-200 rounded-lg shadow-sm p-8 text-gray-900">
                    <h2 class="text-2xl font-bold mb-2 text-gray-800">Selamat Datang, {{ Auth::user()->name }}!</h2>
                    <p class="text-gray-700">Anda login sebagai Petugas. Kelola permintaan peminjaman dan pengembalian alat, serta generate laporan dari dashboard ini.</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
