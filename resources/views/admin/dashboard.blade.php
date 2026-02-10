<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar Component -->
        @include('components.sidebar')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <!-- Top Bar -->
            <div class="bg-white border-b border-gray-200">
                <div class="px-8 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-gray-600 font-medium">{{ Auth::user()->name }}</span>
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Stats Cards -->
                <div class="grid grid-cols-3 gap-6 mb-8">
                    <!-- Total Users -->
                    <div class="bg-white rounded-lg shadow-sm border-l-4 border-blue-500 p-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-semibold mb-2">Total Users</p>
                                <p class="text-4xl font-bold text-gray-800">{{ $totalUsers }}</p>
                            </div>
                            <svg class="w-12 h-12 text-blue-100" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12a3 3 0 100-6 3 3 0 000 6z"></path>
                                <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm3.657 7.657a4 4 0 11-5.314-5.314 4 4 0 015.314 5.314z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Verified Users -->
                    <div class="bg-white rounded-lg shadow-sm border-l-4 border-green-500 p-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-semibold mb-2">Verified Users</p>
                                <p class="text-4xl font-bold text-gray-800">{{ $verifiedUsers }}</p>
                            </div>
                            <svg class="w-12 h-12 text-green-100" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Unverified Users -->
                    <div class="bg-white rounded-lg shadow-sm border-l-4 border-amber-500 p-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-semibold mb-2">Unverified Users</p>
                                <p class="text-4xl font-bold text-gray-800">{{ $totalUsers - $verifiedUsers }}</p>
                            </div>
                            <svg class="w-12 h-12 text-amber-100" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
                        <h2 class="text-xl font-bold text-white">Daftar User</h2>
                    </div>

                    @if($users->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-100 border-b border-gray-200">
                                    <tr>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">ID</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Nama</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Email</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Bergabung</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($users as $user)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-8 py-4 text-sm text-gray-900 font-medium">#{{ $user->id }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-900">{{ $user->name }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                                            <td class="px-8 py-4 text-sm">
                                                @if($user->email_verified_at)
                                                    <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Verified</span>
                                                @else
                                                    <span class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Unverified</span>
                                                @endif
                                            </td>
                                            <td class="px-8 py-4 text-sm text-gray-600">{{ $user->created_at->format('d M Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="px-8 py-16 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="text-gray-600 text-sm">Tidak ada user ditemukan</p>
                        </div>
                    @endif
                </div>

                <!-- Log Aktivitas -->
                <div class="mt-8 bg-white rounded-lg shadow-sm overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
                        <h2 class="text-xl font-bold text-white">Log Aktivitas</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100 border-b border-gray-200">
                                <tr>
                                    <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">User</th>
                                    <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aktivitas</th>
                                    <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tipe</th>
                                    <th class="px-8 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <!-- Sample Activity Data -->
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-8 py-4 text-sm text-gray-900 font-medium">admin</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Login ke sistem</td>
                                    <td class="px-8 py-4 text-sm">
                                        <span class="px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">Login</span>
                                    </td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Hari ini @ 10:30</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-8 py-4 text-sm text-gray-900 font-medium">admin</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Mengakses dashboard user</td>
                                    <td class="px-8 py-4 text-sm">
                                        <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Akses</span>
                                    </td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Hari ini @ 10:35</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-8 py-4 text-sm text-gray-900 font-medium">test</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Mendaftar akun baru</td>
                                    <td class="px-8 py-4 text-sm">
                                        <span class="px-3 py-1 text-xs font-semibold text-purple-700 bg-purple-100 rounded-full">Registrasi</span>
                                    </td>
                                    <td class="px-8 py-4 text-sm text-gray-600">10 Feb 2026 @ 08:15</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-8 py-4 text-sm text-gray-900 font-medium">admin</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Logout dari sistem</td>
                                    <td class="px-8 py-4 text-sm">
                                        <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Logout</span>
                                    </td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Kemarin @ 17:45</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
