<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengembalian - {{ config('app.name') }}</title>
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
                        <h1 class="text-3xl font-bold text-gray-900">Manajemen Pengembalian</h1>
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
                <!-- Action Buttons -->
                <div class="mb-6 flex justify-between items-center">
                    <div></div>
                    <a href="{{ route('admin.pengembalian.create') }}" class="bg-purple-400 text-white px-6 py-2 rounded-lg hover:bg-purple-500 transition font-medium">
                        + Tambah Pengembalian
                    </a>
                </div>

                <!-- Success Alert -->
                @if($message = Session::get('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                        {{ $message }}
                    </div>
                @endif

                <!-- Table Card -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-purple-100 border-b border-purple-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-purple-700">No</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-purple-700">Peminjam</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-purple-700">Alat</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-purple-700">Tgl Kembali</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-purple-700">Kondisi</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-purple-700">Denda</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-purple-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($pengembalian as $key => $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $key + 1 }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $item->peminjaman->user->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $item->peminjaman->alat->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->tgl_kembali_aktual->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        @switch($item->kondisi_alat)
                                            @case('baik')
                                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">Baik</span>
                                                @break
                                            @case('rusak_ringan')
                                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">Rusak Ringan</span>
                                                @break
                                            @case('rusak_berat')
                                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold">Rusak Berat</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">Rp {{ number_format($item->denda, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-sm flex gap-2">
                                        <a href="{{ route('admin.pengembalian.edit', $item) }}" class="text-blue-600 hover:text-blue-900 font-medium">Edit</a>
                                        <form action="{{ route('admin.pengembalian.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        <p class="mb-3">Belum ada data pengembalian</p>
                                        <a href="{{ route('admin.pengembalian.create') }}" class="text-blue-600 hover:text-blue-900 font-medium">Tambah Data Pengembalian Pertama</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
