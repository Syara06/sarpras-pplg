<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian - Petugas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-purple-50 via-blue-50 to-pink-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('components.sidebar-petugas')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <!-- Top Bar -->
            <div class="bg-gradient-to-r from-blue-100 to-blue-100 border-b border-gray-200">
                <div class="px-8 py-6">
                    <h1 class="text-3xl font-bold text-gray-900">Daftar Pengembalian</h1>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">

                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Pengembalian Table -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    @if($pengembalian->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-blue-100 border-b border-blue-200">
                                    <tr>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">No</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">ID Alat</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Nama</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Alat</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Tgl Kembali Aktual</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Petugas</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Kondisi</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Denda</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Status</th>
                                        <th class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($pengembalian as $item)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-8 py-4 text-sm text-gray-900 font-medium">{{ ($pengembalian->currentPage() - 1) * $pengembalian->perPage() + $loop->iteration }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-900 font-medium">{{ $item->peminjaman->id_alat ?? '-' }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-900">{{ $item->peminjaman->user->name }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">{{ $item->peminjaman->alat->nama_alat }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">{{ $item->tgl_kembali_aktual->format('d M Y') }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">{{ $item->user->name ?? 'Sistem' }}</td>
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
                                            <td class="px-8 py-4 text-sm text-gray-900 font-semibold">Rp {{ number_format($item->denda, 0, ',', '.') }}</td>
                                            <td class="px-8 py-4 text-sm">
                                                @switch($item->status_pengembalian)
                                                    @case('pending')
                                                        <span class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Menunggu</span>
                                                        @break
                                                    @case('approved')
                                                        <span class="px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">Disetujui</span>
                                                        @break
                                                    @case('rejected')
                                                        <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Ditolak</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td class="px-8 py-4 text-sm">
                                                <a href="{{ route('petugas.pengembalian.approve', $item->id_pengembalian) }}" class="px-3 py-1 bg-blue-200 text-blue-700 rounded hover:bg-blue-300 transition text-xs font-semibold inline-flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                    Tinjau Kembali
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="px-8 py-4 border-t border-gray-200">
                            {{ $pengembalian->links() }}
                        </div>
                    @else
                        <div class="px-8 py-16 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="text-gray-600 text-sm">Tidak ada data pengembalian</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>
