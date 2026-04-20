<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alat - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Custom Blue Palette */
        .bg-blue-light {
            background-color: #BFECFF;
        }

        .bg-blue-soft {
            background-color: #CDC1FF;
        }

        .border-blue-soft {
            border-color: #CDC1FF;
        }

        .text-blue-dark {
            color: #5D54A4;
        }

        /* Warna teks agar tetap kontras */
    </style>
</head>

<body class="bg-[#F0F9FF]">
    <div class="flex h-screen">
        @include('components.sidebar')

        <main class="ml-64 flex-1 overflow-auto">
            <div class="bg-white border-b border-blue-100">
                <div class="px-8 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-blue-900">Edit Alat</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-blue-800 font-medium">{{ Auth::user()->name }}</span>
                        <div
                            class="w-10 h-10 bg-[#CDC1FF] rounded-full flex items-center justify-center text-white font-bold shadow-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <div class="mb-6 flex items-center gap-2">
                    <div class="w-2 h-8 bg-[#CDC1FF] rounded-full"></div>
                    <h2 class="text-2xl font-bold text-blue-900">Form Edit Alat</h2>
                </div>

                <div class="bg-white rounded-2xl shadow-md border border-blue-50 p-8 max-w-2xl">
                    <form action="{{ route('admin.tools.update', $tool->id) }}" method="POST"
                        enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="code" class="block text-sm font-semibold text-blue-900 mb-2">
                                Kode Alat <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="code" name="code" value="{{ old('code', $tool->code) }}"
                                placeholder="Contoh: ALT001"
                                class="w-full px-4 py-2 bg-blue-50 border border-blue-200 rounded-lg focus:outline-none focus:border-[#CDC1FF] focus:ring-2 focus:ring-[#CDC1FF] transition @error('code') border-red-500 @enderror"
                                required>
                            @error('code')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <div class="mb-4">
                                <label>Foto Alat (Kosongkan jika tidak ingin mengubah)</label>
                                @if ($tool->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $tool->image) }}" width="100"
                                            alt="Foto Lama">
                                    </div>
                                @endif
                                <input type="file" name="image" class="form-control">
                            </div>
                            <label for="name" class="block text-sm font-semibold text-blue-900 mb-2">
                                Nama Alat <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name', $tool->name) }}"
                                placeholder="Contoh: Kamera DSLR"
                                class="w-full px-4 py-2 bg-blue-50 border border-blue-200 rounded-lg focus:outline-none focus:border-[#CDC1FF] focus:ring-2 focus:ring-[#CDC1FF] transition @error('name') border-red-500 @enderror"
                                required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="category_id" class="block text-sm font-semibold text-blue-900 mb-2">
                                    Kategori
                                </label>
                                <select id="category_id" name="category_id"
                                    class="w-full px-4 py-2 bg-blue-50 border border-blue-200 rounded-lg focus:outline-none focus:border-[#CDC1FF] focus:ring-2 focus:ring-[#CDC1FF] transition cursor-pointer">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $tool->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="stock" class="block text-sm font-semibold text-blue-900 mb-2">
                                    Stok <span class="text-red-500">*</span>
                                </label>
                                <input type="number" id="stock" name="stock"
                                    value="{{ old('stock', $tool->stock) }}" min="0"
                                    class="w-full px-4 py-2 bg-blue-50 border border-blue-200 rounded-lg focus:outline-none focus:border-[#CDC1FF] focus:ring-2 focus:ring-[#CDC1FF] transition"
                                    required>
                            </div>
                        </div>

                        <div>
                            <label for="condition" class="block text-sm font-semibold text-blue-900 mb-2">
                                Kondisi <span class="text-red-500">*</span>
                            </label>
                            <select id="condition" name="condition"
                                class="w-full px-4 py-2 bg-blue-50 border border-blue-200 rounded-lg focus:outline-none focus:border-[#CDC1FF] focus:ring-2 focus:ring-[#CDC1FF] transition cursor-pointer"
                                required>
                                <option value="Baik"
                                    {{ old('condition', $tool->condition) === 'Baik' ? 'selected' : '' }}>Baik
                                </option>
                                <option value="Rusak"
                                    {{ old('condition', $tool->condition) === 'Rusak' ? 'selected' : '' }}>Rusak
                                </option>
                                <option value="Diperbaiki"
                                    {{ old('condition', $tool->condition) === 'Diperbaiki' ? 'selected' : '' }}>
                                    Diperbaiki</option>
                            </select>
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-semibold text-blue-900 mb-2">
                                Deskripsi
                            </label>
                            <textarea id="description" name="description" rows="3" placeholder="Masukkan deskripsi alat..."
                                class="w-full px-4 py-2 bg-blue-50 border border-blue-200 rounded-lg focus:outline-none focus:border-[#CDC1FF] focus:ring-2 focus:ring-[#CDC1FF] transition">{{ old('description', $tool->description) }}</textarea>
                        </div>

                        <div class="flex gap-4 pt-4">
                            <a href="{{ route('admin.tools.index') }}"
                                class="flex-1 text-center px-6 py-2.5 bg-white border-2 border-blue-200 text-blue-600 rounded-xl hover:bg-blue-50 transition font-bold">
                                Batal
                            </a>
                            <button type="submit"
                                class="flex-1 px-6 py-2.5 bg-[#CDC1FF] text-white rounded-xl hover:bg-[#b8a9ff] shadow-lg shadow-blue-100 transition font-bold">
                                Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
