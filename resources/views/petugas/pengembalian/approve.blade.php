<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinjau Pengembalian - Petugas</title>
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
                    <h1 class="text-3xl font-bold text-gray-900">Tinjau Pengembalian</h1>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Back Button -->
                <a href="{{ route('petugas.pengembalian.index') }}"
                    class="text-blue-600 hover:text-blue-700 mb-6 inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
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
                                    <p class="text-gray-900">{{ $pengembalian->peminjaman->user->name }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-semibold text-gray-700">Email</label>
                                    <p class="text-gray-900">{{ $pengembalian->peminjaman->user->email }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Tool Details -->
                        <div
                            class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg p-6 border border-yellow-200">
                            <h3 class="text-lg font-bold text-yellow-800 mb-4">Informasi Alat</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-semibold text-gray-700">Nama Alat</label>
                                    <p class="text-gray-900">{{ $pengembalian->peminjaman->alat->nama_alat }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-semibold text-gray-700">Kategori</label>
                                    <p class="text-gray-900">
                                        {{ $pengembalian->peminjaman->alat->category->nama_kategori ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dates -->
                    <div
                        class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg p-6 border border-yellow-200">
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Tanggal Peminjaman</label>
                            <p class="text-gray-900 text-lg font-medium">
                                {{ $pengembalian->peminjaman->tgl_pinjam->format('d M Y') }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Tanggal Kembali Aktual</label>
                            <p class="text-gray-900 text-lg font-medium">
                                {{ $pengembalian->tgl_kembali_aktual->format('d M Y') }}</p>
                        </div>
                    </div>

                    <!-- Condition and Penalty -->
                    @if ($pengembalian->status_pengembalian === 'pending')
                        <!-- Will be inside the form below, skip rendering here -->
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div
                                class="bg-gradient-to-br from-pink-50 to-pink-100 rounded-lg p-6 border border-pink-200">
                                <label class="text-sm font-semibold text-gray-700">Kondisi Alat</label>
                                <p class="text-gray-900 mt-2">
                                    @switch($pengembalian->kondisi_alat)
                                        @case('baik')
                                            <span
                                                class="px-4 py-2 text-sm font-semibold text-green-700 bg-green-100 rounded-full">✅
                                                Baik</span>
                                        @break

                                        @case('rusak_ringan')
                                            <span
                                                class="px-4 py-2 text-sm font-semibold text-amber-700 bg-amber-100 rounded-full">⚠️
                                                Rusak Ringan</span>
                                        @break

                                        @case('rusak_berat')
                                            <span class="px-4 py-2 text-sm font-semibold text-red-700 bg-red-100 rounded-full">❌
                                                Rusak Berat</span>
                                        @break

                                        @case('hilang')
                                            <span
                                                class="px-4 py-2 text-sm font-semibold text-red-700 bg-red-100 rounded-full">🔴
                                                Hilang</span>
                                        @break
                                    @endswitch
                                </p>
                            </div>

                            <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg p-6 border border-red-200">
                                <label class="text-sm font-semibold text-gray-700">Denda</label>
                                <p class="text-gray-900 text-2xl font-bold mt-2">Rp
                                    {{ number_format($pengembalian->denda ?? 0, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- User's Notes (Read-only) -->
                    @if ($pengembalian->catatan)
                        <div class="mb-8 p-6 bg-blue-50 rounded-lg border border-blue-200">
                            <label class="text-sm font-semibold text-gray-700">📝 Catatan dari
                                {{ $pengembalian->peminjaman->user->name }}</label>
                            <p class="text-gray-900 mt-2 italic">{{ $pengembalian->catatan }}</p>
                        </div>
                    @endif

                    <!-- Status -->
                    <div class="mb-8 p-6 bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg border border-gray-200">
                        <label class="text-sm font-semibold text-gray-700">Status Saat Ini</label>
                        <p class="text-gray-900 mt-2">
                            @switch($pengembalian->status_pengembalian)
                                @case('pending')
                                    <span
                                        class="px-4 py-2 text-sm font-semibold text-amber-700 bg-amber-100 rounded-full">Menunggu
                                        Persetujuan</span>
                                @break

                                @case('approved')
                                    <span class="px-4 py-2 text-sm font-semibold text-green-700 bg-green-100 rounded-full">Sudah
                                        Disetujui</span>
                                @break

                                @case('rejected')
                                    <span
                                        class="px-4 py-2 text-sm font-semibold text-red-700 bg-red-100 rounded-full">Ditolak</span>
                                @break
                            @endswitch
                        </p>
                    </div>

                    <!-- Action Form -->
                    @if ($pengembalian->status_pengembalian === 'pending')
                        <form action="{{ route('petugas.pengembalian.update', $pengembalian->id_pengembalian) }}"
                            method="POST"
                            class="space-y-6 bg-gradient-to-br from-yellow-50 to-yellow-100 p-8 rounded-lg border-2 border-yellow-300">
                            @csrf
                            @method('PUT')

                            <h3 class="text-lg font-bold text-yellow-800 mb-4">⚙️ Form Tinjau Pengembalian</h3>

                            <!-- Baris 1: Kondisi Alat (kiri) dan Denda (kanan) -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <!-- Kondisi Alat -->
                                <div>
                                    <label for="kondisi_alat" class="block text-sm font-semibold text-gray-700 mb-2">🔍
                                        Kondisi Alat <span class="text-red-600">*</span></label>
                                    <select id="kondisi_alat" name="kondisi_alat"
                                        class="w-full rounded-lg border border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 p-3"
                                        required>
                                        <option value="">-- Pilih Kondisi --</option>
                                        <option value="baik" @selected($pengembalian->kondisi_alat === 'baik')>✅ Baik</option>
                                        <option value="rusak_ringan" @selected($pengembalian->kondisi_alat === 'rusak_ringan')>⚠️ Rusak Ringan
                                        </option>
                                        <option value="rusak_berat" @selected($pengembalian->kondisi_alat === 'rusak_berat')>❌ Rusak Berat</option>
                                        <option value="hilang" @selected($pengembalian->kondisi_alat === 'hilang')>🔴 Hilang</option>
                                    </select>
                                    @error('kondisi_alat')
                                        <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Denda -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">💰 Denda (Rp)</label>
                                    @php
                                        // Hitung keterlambatan dengan pembulatan ke bawah (startOfDay)
                                        $tglRencana = \Carbon\Carbon::parse(
                                            $pengembalian->peminjaman->tgl_kembali_direncanakan,
                                        )->startOfDay();
                                        $tglKembali = \Carbon\Carbon::parse($pengembalian->tgl_kembali)->startOfDay();
                                        $terlambatHari = $tglKembali->diffInDays($tglRencana, false); // false = bisa negatif
                                        
                                        // Denda keterlambatan
                                        $dendaKeterlambatan = $terlambatHari > 0 ? 2000 : 0;
                                        
                                        // Denda kerusakan berdasarkan kondisi
                                        $dendaKerusakan = 0;
                                        if ($pengembalian->kondisi_alat === 'rusak_ringan') {
                                            $dendaKerusakan = 50000; // Rp 50.000 untuk rusak ringan
                                        } elseif ($pengembalian->kondisi_alat === 'rusak_berat') {
                                            $dendaKerusakan = 100000; // Rp 100.000 untuk rusak berat
                                        } elseif ($pengembalian->kondisi_alat === 'hilang') {
                                            $dendaKerusakan = 200000; // Rp 200.000 untuk hilang
                                        }
                                        
                                        $defaultDenda = $dendaKeterlambatan + $dendaKerusakan;
                                    @endphp
                                    <input type="number" name="denda" value="{{ old('denda', $defaultDenda) }}"
                                        step="500"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                                    <p class="text-xs text-gray-500 mt-1">
                                        Breakdown denda:
                                        @if ($terlambatHari > 0)
                                            <span class="text-red-600 block">• Keterlambatan: Rp {{ number_format($dendaKeterlambatan, 0, ',', '.') }} ({{ $terlambatHari }} hari)</span>
                                        @endif
                                        @if ($dendaKerusakan > 0)
                                            <span class="text-red-600 block">• Kerusakan: Rp {{ number_format($dendaKerusakan, 0, ',', '.') }} 
                                                @if($pengembalian->kondisi_alat === 'rusak_ringan')
                                                    (rusak ringan)
                                                @elseif($pengembalian->kondisi_alat === 'rusak_berat')
                                                    (rusak berat)
                                                @else
                                                    (alat hilang)
                                                @endif
                                            </span>
                                        @endif
                                        <span class="text-green-600 block font-semibold">• Total: Rp {{ number_format($defaultDenda, 0, ',', '.') }}</span>
                                        <span class="text-gray-500 block mt-1">*Dapat diubah sesuai kebijakan</span>
                                    </p>
                                </div>
                            </div>

                            <!-- Baris 2: Status Keterlambatan (full width) -->
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">⏱️ Status
                                    Keterlambatan</label>
                                <div
                                    class="p-4 rounded-lg border 
        @if ($terlambatHari > 0) bg-red-50 border-red-300
        @elseif($terlambatHari == 0) bg-green-50 border-green-300
        @else bg-blue-50 border-blue-300 @endif">
                                    <div class="flex items-start gap-3">
                                        <div class="text-2xl">
                                            @if ($terlambatHari > 0)
                                                ⚠️
                                            @elseif($terlambatHari == 0)
                                                ✓
                                            @else
                                                ↺
                                            @endif
                                        </div>
                                        <div>
                                            <p
                                                class="font-bold text-base 
                    @if ($terlambatHari > 0) text-red-700
                    @elseif($terlambatHari == 0) text-green-700
                    @else text-blue-700 @endif">
                                                @if ($terlambatHari > 0)
                                                    Terlambat {{ $terlambatHari }} hari
                                                @elseif($terlambatHari == 0)
                                                    Tepat waktu
                                                @else
                                                    Kembali lebih awal {{ abs($terlambatHari) }} hari
                                                @endif
                                            </p>
                                            <p class="text-sm text-gray-600 mt-1">
                                                📅 Direncanakan: {{ $tglRencana->format('d M Y') }}<br>
                                                📅 Dikembalikan: {{ $tglKembali->format('d M Y') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4 border-yellow-300">

                            <!-- Informasi Pembayaran -->
                            @if($pengembalian->metode_pembayaran)
                                <div class="mb-6 p-6 rounded-lg border-2 border-blue-300 bg-blue-50">
                                    <h3 class="text-lg font-bold text-blue-900 mb-4">💳 Informasi Pembayaran</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                        <!-- Metode Pembayaran -->
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Metode Pembayaran</label>
                                            <div class="p-3 bg-white rounded-lg border border-blue-200">
                                                @if($pengembalian->metode_pembayaran === 'tunai')
                                                    <p class="text-gray-900 font-semibold">💵 Pembayaran Tunai</p>
                                                    <p class="text-xs text-gray-600 mt-1">Pembayaran dilakukan secara langsung kepada petugas</p>
                                                @else
                                                    <p class="text-gray-900 font-semibold">📱 Pembayaran QRIS</p>
                                                    <p class="text-xs text-gray-600 mt-1">Transfer melalui QRIS</p>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Status Pembayaran -->
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">Status Pembayaran</label>
                                            <div class="p-3 bg-white rounded-lg border border-blue-200">
                                                @if($pengembalian->status_pembayaran === 'belum_dibayar')
                                                    <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Belum Dibayar</span>
                                                @elseif($pengembalian->status_pembayaran === 'menunggu_verifikasi')
                                                    <span class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">Menunggu Verifikasi</span>
                                                @else
                                                    <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Terbayar</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- QRIS Barcode (jika QRIS) -->
                                    @if($pengembalian->metode_pembayaran === 'qris' && $pengembalian->qris_barcode)
                                        <div class="mb-6">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">📲 Barcode QRIS</label>
                                            <div class="p-4 bg-white rounded-lg border border-blue-200 flex justify-center">
                                                <img src="{{ asset('storage/' . $pengembalian->qris_barcode) }}" alt="QRIS Barcode" class="max-w-xs h-auto">
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Bukti Pembayaran -->
                                    @if($pengembalian->bukti_pembayaran)
                                        <div class="mb-6">
                                            <label class="block text-sm font-semibold text-gray-700 mb-2">📸 Bukti Pembayaran (dari Peminjam)</label>
                                            <div class="p-4 bg-white rounded-lg border border-blue-200">
                                                <img src="{{ asset('storage/' . $pengembalian->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="max-w-full max-h-96 rounded-lg">
                                                <p class="text-xs text-gray-600 mt-2">Bukti pembayaran yang diunggah oleh {{ $pengembalian->peminjaman->user->name }}</p>
                                            </div>
                                        </div>
                                    @else
                                        <div class="p-4 bg-yellow-50 rounded-lg border border-yellow-300">
                                            <p class="text-yellow-700 font-semibold">⚠️ Belum Ada Bukti Pembayaran</p>
                                            <p class="text-xs text-yellow-600 mt-1">Peminjam belum mengunggah bukti pembayaran</p>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <hr class="my-4 border-yellow-300">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="status_pengembalian"
                                        class="block text-sm font-semibold text-gray-700 mb-2">✅ Keputusan Persetujuan
                                        <span class="text-red-600">*</span></label>
                                    <select id="status_pengembalian" name="status_pengembalian"
                                        class="w-full rounded-lg border border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 p-3"
                                        required>
                                        <option value="">-- Pilih Keputusan --</option>
                                        <option value="approved">👍 Setujui Pengembalian</option>
                                        <option value="rejected">👎 Tolak Pengembalian</option>
                                    </select>
                                    @error('status_pengembalian')
                                        <span class="text-red-600 text-sm block mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Status Pembayaran (untuk petugas verifikasi) -->
                                @if($pengembalian->metode_pembayaran)
                                    <div>
                                        <label for="status_pembayaran"
                                            class="block text-sm font-semibold text-gray-700 mb-2">💰 Verifikasi Pembayaran
                                            <span class="text-red-600">*</span></label>
                                        <select id="status_pembayaran" name="status_pembayaran"
                                            class="w-full rounded-lg border border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 p-3"
                                            required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="belum_dibayar" @selected($pengembalian->status_pembayaran === 'belum_dibayar')>Belum Dibayar</option>
                                            <option value="menunggu_verifikasi" @selected($pengembalian->status_pembayaran === 'menunggu_verifikasi')>Menunggu Verifikasi</option>
                                            <option value="terbayar">✅ Terbayar / Terverifikasi</option>
                                        </select>
                                        @error('status_pembayaran')
                                            <span class="text-red-600 text-sm block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="catatan_petugas"
                                        class="block text-sm font-semibold text-gray-700 mb-2">📝 Catatan Petugas
                                        (Opsional)</label>
                                    <textarea id="catatan_petugas" name="catatan_petugas" rows="3"
                                        class="w-full rounded-lg border border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 p-3"
                                        placeholder="Misal: Alat rusak pada bagian X, sudah dikonfirmasi dengan user..."></textarea>
                                    @error('catatan_petugas')
                                        <span class="text-red-600 text-sm block mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Catatan Pembayaran (untuk petugas) -->
                                @if($pengembalian->metode_pembayaran)
                                    <div>
                                        <label for="catatan_pembayaran"
                                            class="block text-sm font-semibold text-gray-700 mb-2">💳 Catatan Pembayaran
                                            (Opsional)</label>
                                        <textarea id="catatan_pembayaran" name="catatan_pembayaran" rows="3"
                                            class="w-full rounded-lg border border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 p-3"
                                            placeholder="Misal: Bukti pembayaran sudah diterima dan diverifikasi..."></textarea>
                                        @error('catatan_pembayaran')
                                            <span class="text-red-600 text-sm block mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                            </div>

                            <div class="flex gap-4 pt-4">
                                <button type="submit"
                                    class="flex-1 px-6 py-3 bg-yellow-400 text-yellow-900 rounded-lg hover:bg-yellow-500 transition font-semibold font-bold">
                                    ✅ Simpan Keputusan
                                </button>
                                <a href="{{ route('petugas.pengembalian.index') }}"
                                    class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition font-semibold text-center font-bold">
                                    ❌ Batal
                                </a>
                            </div>
                        </form>
                    @else
                        <div class="p-6 bg-gray-100 rounded-lg border-2 border-gray-300">
                            <p class="text-gray-700 font-semibold">✓ Pengembalian ini sudah memiliki status
                                (<strong>{{ ucfirst(str_replace('_', ' ', $pengembalian->status_pengembalian)) }}</strong>)
                                dan tidak bisa diubah lagi.</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>

</html>
