<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - Praukk Sarpras</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-purple-50 via-blue-50 to-pink-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('components.sidebar-peminjam')

        <!-- Main Content -->
        <main class="flex-1 overflow-auto">
            <div class="p-8">
                <!-- Header -->
                <div class="mb-6">
                    <h2 class="text-3xl font-bold text-purple-700">Riwayat Peminjaman</h2>
                    <p class="text-gray-600 mt-2">Lihat semua data peminjaman Anda</p>
                </div>

                <!-- Peminjaman Table -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    @if($peminjaman->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-purple-100 border-b border-purple-200">
                                    <tr>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">ID</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Alat</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Kategori</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Tanggal Pinjam</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Kembali Direncanakan</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($peminjaman as $item)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-8 py-4 text-sm text-gray-900 font-medium">#{{ $item->id_peminjaman }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-900">{{ $item->alat->nama_alat }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">{{ $item->alat->category->nama_kategori ?? 'N/A' }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">{{ $item->tgl_pinjam->format('d M Y') }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">{{ $item->tgl_kembali_direncanakan->format('d M Y') }}</td>
                                            <td class="px-8 py-4 text-sm">
                                                @switch($item->status_peminjaman)
                                                    @case('pending')
                                                        <span class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Menunggu</span>
                                                        @break
                                                    @case('approved')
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
                        <div class="px-8 py-16 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="text-gray-600 text-sm">Anda belum memiliki riwayat peminjaman</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>
