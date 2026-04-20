<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinjau Peminjaman - Petugas</title>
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
                    <h1 class="text-3xl font-bold text-gray-900">Tinjau Peminjaman</h1>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Back Button -->
                <a href="{{ route('petugas.peminjaman.index') }}" class="text-blue-600 hover:text-blue-700 mb-6 inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Kembali
                </a>

                <!-- Details Form -->
                <div class="bg-white rounded-lg shadow-sm p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <!-- User Details -->
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 border border-blue-200">
                            <h3 class="text-lg font-bold text-blue-700 mb-4">Informasi Pengguna</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-semibold text-gray-700">Nama</label>
                                    <p class="text-gray-900">{{ $peminjaman->user->name }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-semibold text-gray-700">Email</label>
                                    <p class="text-gray-900">{{ $peminjaman->user->email }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-semibold text-gray-700">Role</label>
                                    <p class="text-gray-900">
                                        @switch($peminjaman->user->role)
                                            @case('admin')
                                                <span class="px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">Admin</span>
                                                @break
                                            @case('petugas')
                                                <span class="px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">Petugas</span>
                                                @break
                                            @case('peminjam')
                                                <span class="px-3 py-1 text-xs font-semibold text-pink-700 bg-pink-100 rounded-full">Peminjam</span>
                                                @break
                                        @endswitch
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Tool Details -->
                        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg p-6 border border-yellow-200">
                            <h3 class="text-lg font-bold text-yellow-800 mb-4">Informasi Alat</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-semibold text-gray-700">Nama Alat</label>
                                    <p class="text-gray-900">{{ $peminjaman->alat->nama_alat }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-semibold text-gray-700">Kategori</label>
                                    <p class="text-gray-900">{{ $peminjaman->alat->category->nama_kategori ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-semibold text-gray-700">Status Alat</label>
                                    <p class="text-gray-900">
                                        @switch($peminjaman->alat->status_ketersediaan)
                                            @case('tersedia')
                                                <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Tersedia</span>
                                                @break
                                            @case('dipinjam')
                                                <span class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Dipinjam</span>
                                                @break
                                            @case('rusak')
                                                <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Rusak</span>
                                                @break
                                        @endswitch
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dates -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg p-6 border border-yellow-200">
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Tanggal Peminjaman</label>
                            <p class="text-gray-900 text-lg font-medium">{{ $peminjaman->tgl_pinjam->format('d M Y') }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Tanggal Kembali Direncanakan</label>
                            <p class="text-gray-900 text-lg font-medium">{{ $peminjaman->tgl_kembali_direncanakan->format('d M Y') }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Jumlah</label>
                            <p class="text-gray-900 text-lg font-medium">{{ $peminjaman->qty }} unit</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Tujuan Peminjaman</label>
                            <p class="text-gray-900 text-lg font-medium">{{ $peminjaman->purpose }}</p>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-8 p-6 bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg border border-gray-200">
                        <label class="text-sm font-semibold text-gray-700">Status Saat Ini</label>
                        <p class="text-gray-900 mt-2">
                            @switch($peminjaman->status_peminjaman)
                                @case('belum_disetujui')
                                    <span class="px-4 py-2 text-sm font-semibold text-amber-700 bg-amber-100 rounded-full">Menunggu Persetujuan</span>
                                    @break
                                @case('disetujui')
                                    <span class="px-4 py-2 text-sm font-semibold text-green-700 bg-green-100 rounded-full">Sudah Disetujui</span>
                                    @break
                                @case('rejected')
                                    <span class="px-4 py-2 text-sm font-semibold text-red-700 bg-red-100 rounded-full">Ditolak</span>
                                    @break
                            @endswitch
                        </p>
                    </div>

                    <!-- Action Form -->
                    @if($peminjaman->status_peminjaman === 'belum_disetujui')
                        <form action="{{ route('petugas.peminjaman.update', $peminjaman->id_peminjaman) }}" method="POST" class="space-y-6">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="status_peminjaman" class="block text-sm font-semibold text-gray-700 mb-2">Keputusan Persetujuan</label>
                                <select id="status_peminjaman" name="status_peminjaman" class="w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-blue-500 p-3" required>
                                    <option value="">-- Pilih Keputusan --</option>
                                    <option value="disetujui">✓ Setujui Peminjaman</option>
                                    <option value="rejected">✗ Tolak Peminjaman</option>
                                </select>
                                @error('status_peminjaman')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="catatan" class="block text-sm font-semibold text-gray-700 mb-2">Catatan (Opsional)</label>
                                <textarea id="catatan" name="catatan" rows="4" class="w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-blue-500 p-3" placeholder="Masukkan catatan atau alasan..."></textarea>
                                @error('catatan')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex gap-4">
                                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                                    Simpan Keputusan
                                </button>
                                <a href="{{ route('petugas.peminjaman.index') }}" class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition font-semibold">
                                    Batal
                                </a>
                                
                            </div>
                        </form>
                    @else
                        <div class="p-4 bg-gray-100 rounded-lg">
                            <p class="text-gray-600">Peminjaman ini sudah memiliki status dan tidak bisa diubah lagi.</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>
