<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Catatan - Kelola Alat</title>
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
                    <h1 class="text-3xl font-bold text-gray-900">Edit Alat</h1>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Back Button -->
                <a href="{{ route('petugas.tool-stock.index') }}"
                    class="text-blue-600 hover:text-blue-700 mb-6 inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                    Kembali
                </a>

                <!-- Form -->
                <div class="bg-white rounded-lg shadow-sm p-8 max-w-2xl">
                    <form action="{{ route('petugas.tool-stock.update', $toolStockLog->id) }}" method="POST"
                        enctype="multipart/form-data"class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Tambahkan Foto -->
                        <div class="mb-4">
                            <label>Foto Alat (Kosongkan jika tidak ingin mengubah)</label>
                            @if ($toolStockLog->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $toolStockLog->image) }}" width="100"
                                        alt="Foto Lama">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control">
                        </div>

                        <!-- Kode Alat -->
                        <div>
                            <label for="code" class="block text-sm font-semibold text-gray-700 mb-2">Kode Alat
                                <span class="text-red-600">*</span></label>
                            <input type="text" name="code" id="code"
                                placeholder="Misal: ALT001, PROJ-01, etc..."
                                value="{{ old('code', $toolStockLog->code) }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 outline-none">
                            @error('code')
                                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Nama Alat -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Alat
                                <span class="text-red-600">*</span></label>
                            <input type="text" name="name" id="name"
                                placeholder="Misal: Proyektor, Laptop, Printer, etc..."
                                value="{{ old('name', $toolStockLog->name) }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 outline-none">
                            @error('name')
                                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label for="category_id"
                                class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                            <select name="category_id" id="category_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 outline-none">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $toolStockLog->category_id) == $category->id)>
                                        {{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <!-- Stok Baik -->
                        <div>
                            <label for="stok_baik" class="block text-sm font-semibold text-gray-700 mb-2">Stok Baik
                                <span class="text-red-600">*</span></label>
                            <input type="number" name="stok_baik" id="stok_baik" value="{{ old('stok_baik', $toolStockLog->stok_baik) }}"
                                min="0" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 outline-none">
                            @error('stok_baik')
                                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Stok Perbaikan -->
                        <div>
                            <label for="stok_perbaikan" class="block text-sm font-semibold text-gray-700 mb-2">Stok
                                Perbaikan <span class="text-red-600">*</span></label>
                            <input type="number" name="stok_diperbaiki" id="stok_perbaikan"
                                value="{{ old('stok_diperbaiki', $toolStockLog->stok_diperbaiki) }}" min="0" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 outline-none">
                            @error('stok_diperbaiki')
                                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Stok Rusak -->
                        <div>
                            <label for="stok_rusak" class="block text-sm font-semibold text-gray-700 mb-2">Stok Rusak
                                <span class="text-red-600">*</span></label>
                            <input type="number" name="stok_rusak" id="stok_rusak" value="{{ old('stok_rusak', $toolStockLog->stok_rusak) }}"
                                min="0" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 outline-none">
                            @error('stok_rusak')
                                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi
                                (Opsional)</label>
                            <textarea name="description" id="description" rows="4" placeholder="Deskripsi singkat tentang alat ini..."
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500 outline-none resize-none">{{ old('description', $toolStockLog->description) }}</textarea>
                            @error('description')
                                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-4 pt-6 border-t border-gray-200">
                            <button type="submit"
                                class="flex-1 px-6 py-3 bg-purple-400 text-white rounded-lg hover:bg-purple-500 transition font-semibold">
                                Simpan
                            </button>
                            <a href="{{ route('petugas.tool-stock.index') }}"
                                class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition font-semibold text-center">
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
