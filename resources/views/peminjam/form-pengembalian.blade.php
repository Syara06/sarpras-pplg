<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Form Pengembalian & Pembayaran - SIMSAR PPLG</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-blue-50 via-blue-50 to-yellow-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('components.sidebar-peminjam')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <div class="p-8">
                <!-- Back Button -->
                <a href="{{ route('peminjam.riwayat-peminjaman') }}"
                    class="text-blue-600 hover:text-blue-700 mb-6 inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                    Kembali
                </a>

                <!-- Header -->
                <div class="mb-6">
                    <h2 class="text-3xl font-bold text-blue-700">↩️ Form Pengembalian & Pembayaran</h2>
                    <p class="text-gray-600 mt-2">Lengkapi formulir pengembalian alat dan pembayaran denda (jika ada)</p>
                </div>

                <!-- Form Card -->
                <div class="bg-white rounded-lg shadow-sm p-8 max-w-3xl">
                    <form id="returnForm" method="POST" action="{{ route('peminjam.return.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        <input type="hidden" name="id_peminjaman" id="returnPeminjamanId" value="{{ $peminjaman->id_peminjaman }}">
                        @php
                            $plannedReturnDate = \Carbon\Carbon::parse($peminjaman->tgl_kembali_direncanakan)->startOfDay();
                            $isLate = $plannedReturnDate->lt(\Carbon\Carbon::now()->startOfDay());
                        @endphp
                        <input type="hidden" name="tgl_kembali_aktual" value="{{ now()->toDateString() }}">

                        <!-- Informasi Peminjaman -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-gray-200">
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Alat</label>
                                <p class="text-gray-900 font-semibold">{{ $peminjaman->alat->nama_alat }}</p>
                            </div>

                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Dipinjam</label>
                                <p class="text-gray-900 font-semibold">{{ $peminjaman->qty }} unit</p>
                            </div>

                            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Rencana Kembali</label>
                                <p class="text-gray-900 font-semibold">{{ \Carbon\Carbon::parse($peminjaman->tgl_kembali_direncanakan)->format('d M Y') }}</p>
                            </div>

                            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Pengembalian Hari Ini</label>
                                <p class="text-gray-900 font-semibold">{{ now()->format('d M Y') }}</p>
                            </div>
                        </div>

                        <!-- Status Keterlambatan -->
                        <div id="lateWarning" class="p-4 rounded-lg border-2 border-red-300 bg-red-50 {{ $isLate ? '' : 'hidden' }}">
                            <div class="flex items-start gap-3">
                                <span class="text-2xl">⚠️</span>
                                <div>
                                    <p class="font-semibold text-red-700">Pengembalian Terlambat</p>
                                    <p class="text-sm text-red-600 mt-1">Anda terlambat dari tanggal rencana kembali. Otomatis akan dikenakan denda <strong>Rp 2.000</strong></p>
                                </div>
                            </div>
                        </div>

                        <div id="onTimeMessage" class="p-4 rounded-lg border-2 border-green-300 bg-green-50 {{ $isLate ? 'hidden' : '' }}">
                            <div class="flex items-start gap-3">
                                <span class="text-2xl">✅</span>
                                <div>
                                    <p class="font-semibold text-green-700">Pengembalian Tepat Waktu</p>
                                    <p class="text-sm text-green-600 mt-1">Anda mengembalikan tepat waktu. Tidak ada denda.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Catatan -->
                        <div>
                            <label for="catatan" class="block text-sm font-semibold text-gray-700 mb-2">📝 Catatan Tambahan (Opsional)</label>
                            <textarea id="catatan" name="catatan_peminjam" rows="3" placeholder="Misal: Barang sudah ready untuk diambil..."
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 outline-none resize-none"></textarea>
                            @error('catatan_peminjam')
                                <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex gap-4 pt-6">
                            <a href="{{ route('peminjam.riwayat-peminjaman') }}"
                                class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition font-semibold text-center">
                                ❌ Batal
                            </a>
                            <button type="submit"
                                class="flex-1 px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition font-semibold">
                                ✅ Kirim Pengembalian
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form submission
            document.getElementById('returnForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

                const submitBtn = e.target.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';

                fetch('{{ route("peminjam.return.store") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(async response => {
                    const data = await response.json().catch(() => null);
                    if (!response.ok) {
                        const message = data?.message || 'Terjadi kesalahan saat mengirim pengajuan';
                        return Promise.reject(new Error(message));
                    }
                    return data;
                })
                .then(data => {
                    if (data.success) {
                        alert('Pengajuan pengembalian berhasil dikirim!');
                        window.location.href = '{{ route("peminjam.riwayat-peminjaman") }}';
                    } else {
                        alert('Error: ' + (data.message || 'Terjadi kesalahan'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert(error.message || 'Terjadi kesalahan saat mengirim pengajuan');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                });
            });
        });

    </script>
</body>

</html>
