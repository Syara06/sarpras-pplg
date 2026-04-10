<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengembalian - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar Component -->
        @include('components.sidebar')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <!-- Top Bar -->
            <div class="bg-white border-b border-gray-200">
                <div class="px-8 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Form<span class="text-[#65C18C]"> Tambah Pengembalian</span></h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-gray-600 font-medium">{{ Auth::user()->name }}</span>
                        <div class="w-10 h-10 bg-[#BFECFF] rounded-full flex items-center justify-center text-gray-700 font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Form Card -->
                <div class="max-w-2xl bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <!-- Header Form Gradasi -->
                    <div class="bg-gradient-to-r from-[#B7B1F2] to-[#FDB7EA] px-8 py-6">
                        <h2 class="text-xl font-bold text-white">Isi Form di Bawah Ini</h2>
                    </div>

                    <form action="{{ route('admin.pengembalian.store') }}" method="POST" class="p-8 space-y-5">
                        @csrf

                        <!-- Data Peminjaman -->
                        <div>
                            <label for="id_peminjaman" class="block text-sm font-semibold text-gray-700 mb-2">Data Peminjaman <span class="text-red-400">*</span></label>
                            <select name="id_peminjaman" id="id_peminjaman" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] bg-white @error('id_peminjaman') border-red-400 @enderror" required>
                                <option value="">-- Pilih Peminjaman Aktif --</option>
                                @foreach($peminjaman as $pinjam)
                                    <option value="{{ $pinjam->id_peminjaman }}" {{ old('id_peminjaman') == $pinjam->id_peminjaman ? 'selected' : '' }}>
                                        {{ $pinjam->user->name }} | {{ $pinjam->alat->name }} ({{ $pinjam->tgl_pinjam->format('d M Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_peminjaman')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Penerima & Tgl Aktual (Grid) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="id_user" class="block text-sm font-semibold text-gray-700 mb-2">Penerima <span class="text-red-400">*</span></label>
                                <select name="id_user" id="id_user" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] bg-white @error('id_user') border-red-400 @enderror" required>
                                    <option value="">Pilih Staff</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('id_user') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="tgl_kembali_aktual" class="block text-sm font-semibold text-gray-700 mb-2">Tgl Kembali <span class="text-red-400">*</span></label>
                                <input type="date" name="tgl_kembali_aktual" id="tgl_kembali_aktual" value="{{ old('tgl_kembali_aktual', date('Y-m-d')) }}" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] @error('tgl_kembali_aktual') border-red-400 @enderror" required>
                            </div>
                        </div>

                        <!-- Kondisi & Denda (Grid) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="kondisi_alat" class="block text-sm font-semibold text-gray-700 mb-2">Kondisi Alat <span class="text-red-400">*</span></label>
                                <select name="kondisi_alat" id="kondisi_alat" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] bg-white @error('kondisi_alat') border-red-400 @enderror" required>
                                    <option value="baik" {{ old('kondisi_alat') == 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="rusak_ringan" {{ old('kondisi_alat') == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                    <option value="rusak_berat" {{ old('kondisi_alat') == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                                </select>
                            </div>
                            <div>
                                <label for="denda" class="block text-sm font-semibold text-gray-700 mb-2">Denda (Rp)</label>
                                <input type="number" name="denda" id="denda" value="{{ old('denda', 0) }}" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] @error('denda') border-red-400 @enderror" required>
                            </div>
                        </div>

                        <!-- Catatan -->
                        <div>
                            <label for="catatan" class="block text-sm font-semibold text-gray-700 mb-2">Catatan Tambahan</label>
                            <textarea name="catatan" id="catatan" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF]" placeholder="Tulis catatan jika ada alat bermasalah...">{{ old('catatan') }}</textarea>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-4 pt-4 border-t border-gray-100">
                            <a href="{{ route('admin.pengembalian.index') }}" class="px-6 py-2 border border-gray-300 text-gray-500 rounded-lg hover:bg-gray-50 transition font-medium">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2 bg-[#D78FEE] text-white rounded-lg hover:bg-[#9B5DE0] transition font-bold shadow-sm">
                                Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>