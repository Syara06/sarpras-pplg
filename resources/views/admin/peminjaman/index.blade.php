<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Peminjaman - {{ config('app.name') }}</title>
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
                        <h1 class="text-3xl font-bold text-gray-900">Manajemen Peminjaman</h1>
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
                    <a href="{{ route('admin.peminjaman.create') }}" class="bg-purple-400 text-white px-6 py-2 rounded-lg hover:bg-purple-500 transition font-medium">
                        + Tambah Peminjaman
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
                                <th class="px-6 py-4 text-left text-sm font-semibold text-purple-700">Tgl Pinjam</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-purple-700">Tgl Kembali Plan</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-purple-700">Status</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-purple-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($peminjaman as $key => $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class=\"px-6 py-4 text-sm text-gray-600\">{{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $item->user->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $item->alat->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->tgl_pinjam->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->tgl_kembali_direncanakan->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        @switch($item->status_peminjaman)
                                            @case('belum_disetujui')
                                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">Belum Disetujui</span>
                                                @break
                                            @case('disetujui')
                                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">Disetujui</span>
                                                @break
                                            @case('overdue')
                                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold">Overdue</span>
                                                @break
                                            @case('returned')
                                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">Returned</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td class="px-6 py-4 text-sm flex gap-2">
                                        <a href="{{ route('admin.peminjaman.edit', $item) }}"  class="px-3 py-1 bg-amber-100 text-amber-700 rounded hover:bg-amber-200 transition text-xs font-semibold" title="Edit">
                                                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                    </a>
                                        <form action="{{ route('admin.peminjaman.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirmDeleteWithForm(this, 'Apakah Anda yakin ingin menghapus data peminjaman ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 transition text-xs font-semibold" title="Hapus">
                                                            <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3H4"></path>
                                                            </svg>
                                                        </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        <p class="mb-3">Belum ada data peminjaman</p>
                                        <a href="{{ route('admin.peminjaman.create') }}" class="text-blue-600 hover:text-blue-900 font-medium">Tambah Data Peminjaman Pertama</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $peminjaman->links() }}
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
