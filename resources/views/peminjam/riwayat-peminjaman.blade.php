<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Riwayat Peminjaman - SIMSAR PPLG</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-blue-50 via-blue-50 to-yellow-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('components.sidebar-peminjam')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <header class="bg-white border-b border-gray-100 px-10 py-6 flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Katalog Alat</h1>
                    <p class="text-sm text-gray-400 font-medium">Pilih alat yang ingin kamu pinjam hari ini</p>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-sm font-bold text-slate-600">{{ Auth::user()->name }}</span>
                    <div
                        class="w-10 h-10 bg-[#DBEAFE] rounded-xl flex items-center justify-center text-[#1E40AF] font-bold border border-[#93C5FD]">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>
            <div class="p-8">
                <!-- Header -->
                <div class="mb-6">
                    <h2 class="text-3xl font-bold text-blue-700">Riwayat Peminjaman</h2>
                    <p class="text-gray-600 mt-2">Lihat semua data peminjaman Anda</p>
                </div>

                <!-- Peminjaman Table -->
                <!-- Peminjaman Table -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    @if ($peminjaman && $peminjaman->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-blue-100 border-b border-blue-200">
                                    <tr>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            ID</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Alat</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Jumlah</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Rencana Kembali</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Status</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($peminjaman as $item)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-8 py-4 text-sm text-gray-900 font-medium">
                                                {{ ($peminjaman->currentPage() - 1) * $peminjaman->perPage() + $loop->iteration }}
                                            </td>
                                            </td>
                                            <td class="px-8 py-4 text-sm text-gray-900">
                                                {{ $item->alat->nama_alat }}
                                            </td>
                                            <td class="px-8 py-4 text-sm text-gray-600">{{ $item->qty }} unit</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">
                                                {{ \Carbon\Carbon::parse($item->tgl_kembali_direncanakan)->format('d M Y') }}
                                            </td>
                                            <td class="px-8 py-4 text-sm">
                                                @switch($item->status_peminjaman)
                                                    @case('belum_disetujui')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Menunggu</span>
                                                    @break

                                                    @case('disetujui')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Disetujui</span>
                                                    @break

                                                    @case('rejected')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Ditolak</span>
                                                    @break

                                                    @case('overdue')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Terlambat</span>
                                                    @break

                                                    @case('returned')
                                                        <span
                                                            class="px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">Dikembalikan</span>
                                                    @break
                                                @endswitch
                                            </td>
                                            <td class="px-8 py-4 text-sm">
                                                <div class="flex gap-2">
                                                    <button
                                                        onclick="openDetailModal({{ $item->id_peminjaman }}, '{{ $item->alat->nama_alat }}', {{ $item->qty }}, '{{ $item->purpose }}', '{{ $item->user->name }}')"
                                                        class="px-3 py-1 bg-blue-200 text-blue-700 rounded hover:bg-blue-300 transition text-xs font-semibold">
                                                        👁️ Lihat Detail
                                                    </button>
                                                    @if ($item->status_peminjaman === 'disetujui')
                                                        <a href="{{ route('peminjam.form-pengembalian', $item->id_peminjaman) }}"
                                                            class="px-3 py-1 bg-yellow-300 text-yellow-900 rounded hover:bg-yellow-400 transition text-xs font-semibold inline-block">
                                                            ↩️ Kembalikan
                                                        </a>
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
                            {{ $peminjaman->links() }}
                        </div>
                    @else
                        <!-- Tampilan kalau kosong -->
                        <div class="px-8 py-16 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                </path>
                            </svg>
                            <p class="text-gray-600 text-sm">Anda belum memiliki peminjaman</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Detail Peminjaman -->
    <div id="detailModal"
        class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
        <div class="relative bg-white w-full max-w-md rounded-lg shadow-xl p-6">
            <button onclick="closeDetailModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
            <h2 class="text-xl font-bold text-gray-900 mb-4">📋 Detail Peminjaman</h2>
            <div class="space-y-3 text-sm">
                <div class="bg-blue-50 p-3 rounded-lg border border-blue-200">
                    <label class="font-semibold text-gray-700">Nama Alat</label>
                    <p class="text-gray-900" id="modalAlat"></p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-blue-50 p-3 rounded-lg border border-blue-200">
                        <label class="font-semibold text-gray-700">Jumlah</label>
                        <p class="text-gray-900" id="modalQty"></p>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg border border-blue-200">
                        <label class="font-semibold text-gray-700">Peminjam</label>
                        <p class="text-gray-900" id="modalUser"></p>
                    </div>
                </div>
                <div class="bg-yellow-50 p-3 rounded-lg border border-yellow-200">
                    <label class="font-semibold text-gray-700">Tujuan Peminjaman</label>
                    <p class="text-gray-900 whitespace-pre-wrap" id="modalPurpose"></p>
                </div>
                <div class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-lg">
                    <p class="text-xs text-amber-700"><strong>💡 Tips:</strong> Tunjukkan keterangan ini kepada petugas
                        saat mengambil barang</p>
                </div>
            </div>
            <button onclick="closeDetailModal()"
                class="w-full mt-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold">
                Tutup
            </button>
        </div>
    </div>

    <script>
        function openDetailModal(id, alat, qty, purpose, user) {
            document.getElementById('modalAlat').textContent = alat;
            document.getElementById('modalQty').textContent = qty + ' unit';
            document.getElementById('modalUser').textContent = user;
            document.getElementById('modalPurpose').textContent = purpose;
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>
