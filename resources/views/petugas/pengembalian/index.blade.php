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

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Pengembalian Table -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    @if ($pengembalian->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-blue-100 border-b border-blue-200">
                                    <tr>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            No</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            ID Alat</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Nama</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Alat</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Tgl Kembali Aktual</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Petugas</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Kondisi</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Denda</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Status</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($pengembalian as $item)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-8 py-4 text-sm text-gray-900 font-medium">
                                                {{ ($pengembalian->currentPage() - 1) * $pengembalian->perPage() + $loop->iteration }}
                                            </td>
                                            <td class="px-8 py-4 text-sm text-gray-900 font-medium">
                                                {{ $item->peminjaman->id_alat ?? '-' }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-900">
                                                {{ $item->peminjaman->user->name }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">
                                                {{ $item->peminjaman->alat->nama_alat }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">
                                                {{ $item->tgl_kembali_aktual->format('d M Y') }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">
                                                {{ $item->user->name ?? 'Sistem' }}</td>
                                            <td class="px-8 py-4 text-sm">
                                                @switch($item->kondisi_alat)
                                                    @case('baik')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Baik</span>
                                                    @break

                                                    @case('rusak_ringan')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Rusak
                                                            Ringan</span>
                                                    @break

                                                    @case('rusak_berat')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Rusak
                                                            Berat</span>
                                                    @break
                                                @endswitch
                                            </td>
                                            <td class="px-8 py-4 text-sm text-gray-900 font-semibold">Rp
                                                {{ number_format($item->denda, 0, ',', '.') }}</td>
                                            <td class="px-8 py-4 text-sm">
                                                @switch($item->status_pengembalian)
                                                    @case('pending')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Menunggu</span>
                                                    @break

                                                    @case('approved')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">Disetujui</span>
                                                    @break

                                                    @case('rejected')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Ditolak</span>
                                                    @break
                                                @endswitch
                                            </td>
                                            <td class="px-8 py-4 text-sm">
                                                <div class="flex items-center gap-2">
                                                    <!-- Tombol Tinjau Kembali -->
                                                    <a href="{{ route('petugas.pengembalian.approve', $item->id_pengembalian) }}"
                                                        class="px-3 py-1 bg-blue-200 text-blue-700 rounded hover:bg-blue-300 transition text-xs font-semibold inline-flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                            </path>
                                                        </svg>
                                                        Tinjau Kembali
                                                    </a>

                                                    <!-- Tombol WhatsApp (aktif jika nomor HP tersedia) -->
                                                    @if (!empty($item->peminjaman->user->phone_number) || !empty($item->peminjaman->user->phone))
                                                        <a href="{{ route('petugas.pengembalian.whatsapp', $item->id_pengembalian) }}"
                                                            target="_blank"
                                                            class="px-3 py-1 bg-green-200 text-green-700 rounded hover:bg-green-300 transition text-xs font-semibold inline-flex items-center gap-2"
                                                            title="Kirim ke WhatsApp">
                                                            <svg class="w-4 h-4" fill="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path
                                                                    d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-5.46-4.45-9.91-9.91-9.91zm0 18.22c-1.49 0-2.94-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31c-.83-1.33-1.27-2.86-1.27-4.43 0-4.56 3.71-8.27 8.27-8.27s8.27 3.71 8.27 8.27-3.71 8.27-8.27 8.27zm4.55-6.18c-.25-.13-1.47-.73-1.7-.81-.23-.08-.4-.13-.56.13-.16.26-.63.81-.77.98-.14.16-.28.18-.53.05-.25-.13-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.38-.44.13-.16.17-.27.25-.45.08-.18.04-.34-.02-.48-.06-.14-.56-1.35-.77-1.85-.2-.48-.4-.42-.56-.43-.14 0-.3-.01-.46-.01-.16 0-.41.06-.63.29-.22.23-.86.84-.86 2.05 0 1.21.88 2.38 1 2.55.13.16 1.72 2.63 4.17 3.69.59.25 1.04.4 1.4.51.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.22-.16-.47-.29z" />
                                                            </svg>
                                                            WA
                                                        </a>
                                                    @else
                                                        <button
                                                            class="px-3 py-1 bg-gray-200 text-gray-500 rounded cursor-not-allowed text-xs font-semibold inline-flex items-center gap-2"
                                                            disabled title="Nomor HP tidak tersedia">
                                                            <svg class="w-4 h-4" fill="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path
                                                                    d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-5.46-4.45-9.91-9.91-9.91zm0 18.22c-1.49 0-2.94-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31c-.83-1.33-1.27-2.86-1.27-4.43 0-4.56 3.71-8.27 8.27-8.27s8.27 3.71 8.27 8.27-3.71 8.27-8.27 8.27zm4.55-6.18c-.25-.13-1.47-.73-1.7-.81-.23-.08-.4-.13-.56.13-.16.26-.63.81-.77.98-.14.16-.28.18-.53.05-.25-.13-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.38-.44.13-.16.17-.27.25-.45.08-.18.04-.34-.02-.48-.06-.14-.56-1.35-.77-1.85-.2-.48-.4-.42-.56-.43-.14 0-.3-.01-.46-.01-.16 0-.41.06-.63.29-.22.23-.86.84-.86 2.05 0 1.21.88 2.38 1 2.55.13.16 1.72 2.63 4.17 3.69.59.25 1.04.4 1.4.51.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.22-.16-.47-.29z" />
                                                            </svg>
                                                            WA
                                                        </button>
                                                    @endif
                                                </div>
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
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                </path>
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
