<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengembalian - {{ config('app.name') }}</title>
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
                        <h1 class="text-3xl font-bold text-gray-900">Edit Pengembalian</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-gray-600 font-medium">{{ Auth::user()->name }}</span>
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Form Card -->
                <div class="max-w-2xl bg-white rounded-lg shadow-sm">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
                        <h2 class="text-xl font-bold text-white">Form Edit Pengembalian</h2>
                    </div>

                    <form action="{{ route('admin.pengembalian.update', $pengembalian) }}" method="POST" class="p-8 space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Data Peminjaman -->
                        <div>
                            <label for="id_peminjaman" class="block text-sm font-semibold text-gray-700 mb-2">Peminjaman <span class="text-red-500">*</span></label>
                            <select name="id_peminjaman" id="id_peminjaman" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('id_peminjaman') border-red-500 @enderror" required>
                                <option value="">Pilih Peminjaman</option>
                                @foreach($peminjaman as $pinjam)
                                    <option value="{{ $pinjam->id_peminjaman }}" {{ ($pengembalian->id_peminjaman == $pinjam->id_peminjaman) ? 'selected' : '' }}>
                                        {{ $pinjam->user->name }} - {{ $pinjam->alat->name }} ({{ $pinjam->tgl_pinjam->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_peminjaman')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Penerima Pengembalian -->
                        <div>
                            <label for="id_user" class="block text-sm font-semibold text-gray-700 mb-2">Penerima Pengembalian <span class="text-red-500">*</span></label>
                            <select name="id_user" id="id_user" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('id_user') border-red-500 @enderror" required>
                                <option value="">Pilih Penerima</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ ($pengembalian->id_user == $user->id) ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('id_user')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tgl Kembali Aktual -->
                        <div>
                            <label for="tgl_kembali_aktual" class="block text-sm font-semibold text-gray-700 mb-2">Tgl Kembali Aktual <span class="text-red-500">*</span></label>
                            <input type="date" name="tgl_kembali_aktual" id="tgl_kembali_aktual" value="{{ $pengembalian->tgl_kembali_aktual->format('Y-m-d') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('tgl_kembali_aktual') border-red-500 @enderror" required>
                            @error('tgl_kembali_aktual')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kondisi Alat -->
                        <div>
                            <label for="kondisi_alat" class="block text-sm font-semibold text-gray-700 mb-2">Kondisi Alat <span class="text-red-500">*</span></label>
                            <select name="kondisi_alat" id="kondisi_alat" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('kondisi_alat') border-red-500 @enderror" required>
                                <option value="baik" {{ ($pengembalian->kondisi_alat == 'baik') ? 'selected' : '' }}>Baik</option>
                                <option value="rusak_ringan" {{ ($pengembalian->kondisi_alat == 'rusak_ringan') ? 'selected' : '' }}>Rusak Ringan</option>
                                <option value="rusak_berat" {{ ($pengembalian->kondisi_alat == 'rusak_berat') ? 'selected' : '' }}>Rusak Berat</option>
                            </select>
                            @error('kondisi_alat')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Denda -->
                        <div>
                            <label for="denda" class="block text-sm font-semibold text-gray-700 mb-2">Denda (Rp) <span class="text-red-500">*</span></label>
                            <input type="number" step="0.01" name="denda" id="denda" value="{{ $pengembalian->denda }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('denda') border-red-500 @enderror" required>
                            @error('denda')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Catatan -->
                        <div>
                            <label for="catatan" class="block text-sm font-semibold text-gray-700 mb-2">Catatan</label>
                            <textarea name="catatan" id="catatan" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('catatan') border-red-500 @enderror" placeholder="Catatan tambahan (opsional)">{{ $pengembalian->catatan }}</textarea>
                            @error('catatan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3 pt-4">
                            <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                                Update
                            </button>
                            <a href="{{ route('admin.pengembalian.index') }}" class="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition font-medium text-center">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
