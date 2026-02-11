<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-purple-50 via-blue-50 to-pink-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar Component -->
        @include('components.sidebar')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <!-- Top Bar -->
            <div class="bg-gradient-to-r from-purple-100 to-blue-100 border-b border-gray-200">
                <div class="px-8 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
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
                <div class="grid grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
                    <!-- Total Alat -->
                    <div class="bg-gradient-to-br from-purple-100 to-purple-50 rounded-lg shadow-sm border-l-4 border-purple-500 p-6">
                        <div class="flex flex-col justify-between h-full">
                            <p class="text-purple-700 text-sm font-semibold mb-2">Total Alat</p>
                            <div class="flex items-end justify-between">
                                <p class="text-3xl font-bold text-purple-800">{{ $totalAlat }}</p>
                                <svg class="w-10 h-10 text-purple-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20 7l-8-4-8 4m0 0l-2 1m2-1v10l8 4 8-4V7m-8 4v4"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Alat Tersedia -->
                    <div class="bg-gradient-to-br from-blue-100 to-blue-50 rounded-lg shadow-sm border-l-4 border-blue-400 p-6">
                        <div class="flex flex-col justify-between h-full">
                            <p class="text-blue-700 text-sm font-semibold mb-2">Alat Tersedia</p>
                            <div class="flex items-end justify-between">
                                <p class="text-3xl font-bold text-blue-800">{{ $alatTersedia }}</p>
                                <svg class="w-10 h-10 text-blue-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Alat di Pinjam -->
                    <div class="bg-gradient-to-br from-pink-100 to-pink-50 rounded-lg shadow-sm border-l-4 border-pink-400 p-6">
                        <div class="flex flex-col justify-between h-full">
                            <p class="text-pink-700 text-sm font-semibold mb-2">Alat di Pinjam</p>
                            <div class="flex items-end justify-between">
                                <p class="text-3xl font-bold text-pink-800">{{ $alatDiPinjam }}</p>
                                <svg class="w-10 h-10 text-pink-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Barang Rusak -->
                    <div class="bg-gradient-to-br from-yellow-100 to-yellow-50 rounded-lg shadow-sm border-l-4 border-yellow-400 p-6">
                        <div class="flex flex-col justify-between h-full">
                            <p class="text-yellow-700 text-sm font-semibold mb-2">Barang Rusak</p>
                            <div class="flex items-end justify-between">
                                <p class="text-3xl font-bold text-yellow-800">{{ $barangRusak }}</p>
                                <svg class="w-10 h-10 text-yellow-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 9v2m0 4v2m0-12a9 9 0 110 18 9 9 0 010-18z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Barang Diperbaiki -->
                    <div class="bg-gradient-to-br from-purple-100 to-pink-50 rounded-lg shadow-sm border-l-4 border-purple-400 p-6">
                        <div class="flex flex-col justify-between h-full">
                            <p class="text-purple-700 text-sm font-semibold mb-2">Barang Diperbaiki</p>
                            <div class="flex items-end justify-between">
                                <p class="text-3xl font-bold text-purple-800">{{ $barangDiperbaiki }}</p>
                                <svg class="w-10 h-10 text-purple-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Welcome Message -->
                <div class="bg-gradient-to-r from-purple-200 via-blue-200 to-pink-200 rounded-lg shadow-sm p-8 text-gray-900">
                    <h2 class="text-2xl font-bold mb-2 text-gray-800">Selamat Datang, {{ Auth::user()->name }}!</h2>
                    <p class="text-gray-700">Anda login sebagai Administrator. Kelola seluruh sistem manajemen alat dan peminjaman dari dashboard ini.</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
