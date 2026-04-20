<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Alat - {{ config('app.name') }}</title>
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
                        <h1 class="text-3xl font-bold text-gray-900">Form<span class="text-[#65C18C]"> Tambah Alat</span>
                        </h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-gray-600 font-medium">{{ Auth::user()->name }}</span>
                        <div
                            class="w-10 h-10 bg-[#BFECFF] rounded-full flex items-center justify-center text-gray-700 font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Form Card (Gak Full Layar - max-w-2xl) -->
                <div class="max-w-2xl bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <!-- Header Form pakai gradasi ungu-biru pastel sesuai contohmu -->
                    <div class="bg-gradient-to-r from-[#B7B1F2] to-[#FDB7EA] px-8 py-6">
                        <h2 class="text-xl font-bold text-white">Isi Form di Bawah Ini</h2>
                    </div>

                    <form action="{{ route('admin.tools.store') }}" method="POST" enctype="multipart/form-data"
                        class="p-8 space-y-6">
                        @csrf
                        <div class="mb-3">
                            <label>Foto Alat</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            @error('image')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama Alat -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Alat <span
                                    class="text-red-400">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] @error('name') border-red-400 @enderror"
                                placeholder="Masukkan nama alat" required>
                            @error('name')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kode Alat -->
                        <div>
                            <label for="code" class="block text-sm font-semibold text-gray-700 mb-2">Kode Alat <span
                                    class="text-red-400">*</span></label>
                            <input type="text" name="code" id="code" value="{{ old('code') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] @error('code') border-red-400 @enderror"
                                placeholder="Contoh: ALT-001" required>
                            @error('code')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">Kategori
                                Alat</label>
                            <select name="category_id" id="category_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] bg-white @error('category_id') border-red-400 @enderror">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stok Baik, Perbaikan, Rusak (3 kolom) -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="stok_baik" class="block text-sm font-semibold text-gray-700 mb-2">Stok Baik <span class="text-red-400">*</span></label>
                                <input type="number" name="stok_baik" id="stok_baik" value="{{ old('stok_baik') }}" min="0"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] @error('stok_baik') border-red-400 @enderror" required>
                                @error('stok_baik')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="stok_perbaikan" class="block text-sm font-semibold text-gray-700 mb-2">Stok Perbaikan <span class="text-red-400">*</span></label>
                                <input type="number" name="stok_diperbaiki" id="stok_perbaikan" value="{{ old('stok_diperbaiki') }}" min="0"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] @error('stok_diperbaiki') border-red-400 @enderror" required>
                                @error('stok_diperbaiki')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="stok_rusak" class="block text-sm font-semibold text-gray-700 mb-2">Stok Rusak <span class="text-red-400">*</span></label>
                                <input type="number" name="stok_rusak" id="stok_rusak" value="{{ old('stok_rusak') }}" min="0"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] @error('stok_rusak') border-red-400 @enderror" required>
                                @error('stok_rusak')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="description"
                                class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                            <textarea name="description" id="description" rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] @error('description') border-red-400 @enderror"
                                placeholder="Keterangan tambahan alat...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-4 pt-6 border-t border-gray-100">
                            <a href="{{ route('admin.tools.index') }}"
                                class="px-6 py-2 border border-gray-300 text-gray-500 rounded-lg hover:bg-gray-50 transition font-medium">
                                Batal
                            </a>
                            <button type="submit"
                                class="px-6 py-2 bg-[#D78FEE] text-white rounded-lg hover:bg-[#9B5DE0] transition font-bold shadow-sm">
                                Simpan Alat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>