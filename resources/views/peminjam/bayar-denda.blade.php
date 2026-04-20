<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bayar Denda - SIMSAR PPLG</title>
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
                <a href="{{ route('peminjam.riwayat-pengembalian') }}"
                    class="text-blue-600 hover:text-blue-700 mb-6 inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                    Kembali
                </a>

                <!-- Header -->
                <div class="mb-6">
                    <h2 class="text-3xl font-bold text-red-700">💰 Bayar Denda</h2>
                    <p class="text-gray-600 mt-2">Lengkapi pembayaran denda pengembalian alat</p>
                </div>

                <!-- Form Card -->
                <div class="bg-white rounded-lg shadow-sm p-8 max-w-3xl">
                    <form id="paymentForm" method="POST" action="{{ route('peminjam.bayar-denda.store', $pengembalian->id_pengembalian) }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('POST')

                        <!-- Informasi Denda -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-gray-200">
                            <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">ID Pengembalian</label>
                                <p class="text-gray-900 font-semibold">#{{ $pengembalian->id_pengembalian }}</p>
                            </div>

                            <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Alat</label>
                                <p class="text-gray-900 font-semibold">{{ $pengembalian->peminjaman->alat->nama_alat }}</p>
                            </div>

                            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Pengembalian</label>
                                <p class="text-gray-900 font-semibold">{{ $pengembalian->tgl_kembali_aktual->format('d M Y') }}</p>
                            </div>

                            <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Total Denda</label>
                                <p class="text-red-900 font-bold text-lg">Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <!-- Metode Pembayaran -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">💳 Metode Pembayaran <span class="text-red-600">*</span></label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-3 p-3 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-blue-50 transition">
                                    <input type="radio" name="metode_pembayaran" value="tunai" id="paymentTunai" required
                                        class="w-4 h-4 text-blue-600">
                                    <div>
                                        <span class="font-semibold text-gray-900">💵 Tunai</span>
                                        <p class="text-xs text-gray-600">Pembayaran langsung ke petugas</p>
                                    </div>
                                </label>

                                <label class="flex items-center gap-3 p-3 border-2 border-gray-200 rounded-lg cursor-pointer hover:bg-blue-50 transition">
                                    <input type="radio" name="metode_pembayaran" value="qris" id="paymentQris" required
                                        class="w-4 h-4 text-blue-600">
                                    <div>
                                        <span class="font-semibold text-gray-900">📱 QRIS</span>
                                        <p class="text-xs text-gray-600">Transfer via QRIS sesuai barcode</p>
                                    </div>
                                </label>
                            </div>
                            @error('metode_pembayaran')
                                <span class="text-red-600 text-sm mt-2 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- QRIS Section -->
                        <div id="qrisSection" class="p-4 bg-blue-50 border-2 border-blue-200 rounded-lg hidden">
                            <h3 class="font-bold text-blue-900 mb-3">📲 Scan QRIS untuk Pembayaran</h3>
                            <div class="bg-white p-4 rounded-lg border border-blue-300 flex justify-center mb-3">
                                <div id="qrisBarcode" class="text-center">
                                    <p class="text-gray-600 text-sm">Barcode akan ditampilkan oleh petugas</p>
                                </div>
                            </div>
                            <p class="text-xs text-blue-700">Pastikan nominal pembayaran sesuai dengan denda yang tertera</p>
                        </div>

                        <!-- Bukti Pembayaran -->
                        <div class="p-4 bg-yellow-50 border-2 border-yellow-200 rounded-lg">
                            <label for="buktiBayar" class="block text-sm font-semibold text-gray-700 mb-2">📸 Bukti Pembayaran <span class="text-red-600">*</span></label>
                            <p class="text-xs text-gray-600 mb-3">Unggah foto bukti pembayaran (receipt, screenshot transfer, atau foto pembayaran tunai)</p>
                            <input type="file" id="buktiBayar" name="bukti_pembayaran" accept="image/*" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 outline-none file:bg-blue-50 file:text-blue-700 file:font-semibold file:border-0 file:rounded file:cursor-pointer file:px-3 file:py-2">
                            @error('bukti_pembayaran')
                                <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                            @enderror

                            <div id="previewBukti" class="mt-3 hidden">
                                <p class="text-sm font-semibold text-gray-700 mb-2">Preview:</p>
                                <img id="previewImg" src="" alt="Preview" class="max-w-full max-h-48 rounded-lg border border-gray-300">
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex gap-4 pt-6">
                            <a href="{{ route('peminjam.riwayat-pengembalian') }}"
                                class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition font-semibold text-center">
                                ❌ Batal
                            </a>
                            <button type="submit"
                                class="flex-1 px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-semibold">
                                💰 Bayar Denda
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Payment method change handler
            const paymentRadios = document.querySelectorAll('input[name="metode_pembayaran"]');
            paymentRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.value === 'qris') {
                        document.getElementById('qrisSection').classList.remove('hidden');
                        loadQrisBarcode();
                    } else {
                        document.getElementById('qrisSection').classList.add('hidden');
                    }
                });
            });

            // File preview
            document.getElementById('buktiBayar').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        document.getElementById('previewImg').src = event.target.result;
                        document.getElementById('previewBukti').classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Form submission
            document.getElementById('paymentForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const buktiBayar = document.getElementById('buktiBayar');
                if (!buktiBayar.files || buktiBayar.files.length === 0) {
                    alert('Silakan unggah bukti pembayaran');
                    return;
                }

                const formData = new FormData(this);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

                const submitBtn = e.target.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';

                fetch('{{ route("peminjam.bayar-denda.store", $pengembalian->id_pengembalian) }}', {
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
                        const message = data?.message || 'Terjadi kesalahan saat mengirim pembayaran';
                        return Promise.reject(new Error(message));
                    }
                    return data;
                })
                .then(data => {
                    if (data.success) {
                        alert('Pembayaran denda berhasil dikirim! Petugas akan memverifikasi pembayaran Anda.');
                        window.location.href = '{{ route("peminjam.riwayat-pengembalian") }}';
                    } else {
                        alert('Error: ' + (data.message || 'Terjadi kesalahan'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert(error.message || 'Terjadi kesalahan saat mengirim pembayaran');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                });
            });
        });

        function loadQrisBarcode() {
            const qrisBarcode = document.getElementById('qrisBarcode');
            qrisBarcode.innerHTML = `
                <div class="text-center">
                    <svg class="w-48 h-48 mx-auto mb-2" viewBox="0 0 200 200" fill="black">
                    <path d="M20,20h40v40H20V20M50,50h30v30H50V50M130,20h40v40h-40V20M160,50h10v10h-10V50M20,130h40v40H20v-40M70,130h20v10H70v-10M110,110h10v10h-10v-10"/>
                </svg>
                <p class="text-sm font-semibold text-gray-700">QRIS (Scan untuk pembayaran)</p>
            </div>
            `;
        }
    </script>
</body>

</html>