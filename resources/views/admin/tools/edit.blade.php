<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alat - {{ config('app.name') }}</title>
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
                        <h1 class="text-3xl font-bold text-gray-900">Edit Alat</h1>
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
                <!-- Form Title -->
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Form Edit Alat</h2>
                </div>

                <!-- Form -->
                <div class="bg-white rounded-lg shadow-sm p-8 max-w-2xl">
                    <form action="{{ route('admin.tools.update', $tool->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Kode Alat -->
                        <div>
                            <label for="code" class="block text-sm font-semibold text-gray-700 mb-2">
                                Kode Alat <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="code" 
                                name="code" 
                                value="{{ old('code', $tool->code) }}"
                                placeholder="Contoh: ALT001" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition @error('code') border-red-500 @enderror"
                                required
                            >
                            @error('code')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama Alat -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama Alat <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                value="{{ old('name', $tool->name) }}"
                                placeholder="Contoh: Kamera DSLR" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition @error('name') border-red-500 @enderror"
                                required
                            >
                            @error('name')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                Kategori
                            </label>
                            <select 
                                id="category_id" 
                                name="category_id" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition @error('category_id') border-red-500 @enderror"
                            >
                                <option value="">-- Pilih Kategori (Opsional) --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (old('category_id', $tool->category_id) == $category->id) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div>
                            <label for="stock" class="block text-sm font-semibold text-gray-700 mb-2">
                                Stok <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                id="stock" 
                                name="stock" 
                                value="{{ old('stock', $tool->stock) }}"
                                min="0"
                                placeholder="0" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition @error('stock') border-red-500 @enderror"
                                required
                            >
                            @error('stock')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kondisi -->
                        <div>
                            <label for="condition" class="block text-sm font-semibold text-gray-700 mb-2">
                                Kondisi <span class="text-red-500">*</span>
                            </label>
                            <select 
                                id="condition" 
                                name="condition" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition @error('condition') border-red-500 @enderror"
                                required
                            >
                                <option value="Baik" {{ (old('condition', $tool->condition) === 'Baik') ? 'selected' : '' }}>Baik</option>
                                <option value="Rusak" {{ (old('condition', $tool->condition) === 'Rusak') ? 'selected' : '' }}>Rusak</option>
                                <option value="Diperbaiki" {{ (old('condition', $tool->condition) === 'Diperbaiki') ? 'selected' : '' }}>Diperbaiki</option>
                            </select>
                            @error('condition')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                                Deskripsi
                            </label>
                            <textarea 
                                id="description" 
                                name="description" 
                                rows="4"
                                placeholder="Masukkan deskripsi alat (opsional)" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition @error('description') border-red-500 @enderror"
                            >{{ old('description', $tool->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-4 pt-4">
                            <a href="{{ route('admin.tools.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition font-medium">
                                Batal
                            </a>
                            <button 
                                type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium"
                            >
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
