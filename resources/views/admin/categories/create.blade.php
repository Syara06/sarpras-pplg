<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori - {{ config('app.name') }}</title>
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
                        <h1 class="text-3xl font-bold text-gray-900">Form<span class="text-[#65C18C]"> Tambah Kategori</span></h1>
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
                <!-- Form Card (Compact) -->
                <div class="max-w-2xl bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    
                    <!-- Header Form Gradasi -->
                    <div class="bg-gradient-to-r from-[#B7B1F2] to-[#FDB7EA] px-8 py-6">
                        <h2 class="text-xl font-bold text-white">Isi Form di Bawah Ini</h2>
                    </div>

                    <form action="{{ route('admin.categories.store') }}" method="POST" class="p-8 space-y-6">
                        @csrf

                        <!-- Nama Kategori -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama Kategori <span class="text-red-400">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                value="{{ old('name') }}"
                                placeholder="Contoh: Elektronik, Alat Berat, Musik" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] @error('name') border-red-400 @enderror"
                                required
                            >
                            @error('name')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pilih Alat (Checkbox List) -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Hubungkan dengan Alat (Opsional)
                            </label>
                            
                            @if($tools->count() > 0)
                                <div class="space-y-2 max-h-64 overflow-y-auto border border-gray-100 rounded-lg p-4 bg-gray-50">
                                    @foreach($tools as $tool)
                                        <label class="flex items-center p-2 cursor-pointer group hover:bg-white rounded-lg transition">
                                            <input 
                                                type="checkbox" 
                                                name="tools[]" 
                                                value="{{ $tool->id }}"
                                                class="w-4 h-4 text-[#D78FEE] border-gray-300 rounded focus:ring-[#D78FEE]"
                                                {{ in_array($tool->id, old('tools', [])) ? 'checked' : '' }}
                                            >
                                            <span class="ml-3 text-sm text-gray-600 group-hover:text-gray-900 transition flex-1">
                                                <span class="font-medium">{{ $tool->name }}</span>
                                                <span class="text-gray-400 text-xs ml-2">({{ $tool->code }})</span>
                                            </span>
                                            {{-- Tampilkan kategori yang sudah ada --}}
                                            @if($tool->category)
                                                <span class="ml-2 px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded font-medium">
                                                    {{ $tool->category->name }}
                                                </span>
                                            @else
                                                <span class="ml-2 px-2 py-1 bg-gray-200 text-gray-600 text-xs rounded font-medium">
                                                    Belum ada kategori
                                                </span>
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                                
                                {{-- Info Box --}}
                                <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                    <p class="text-xs text-blue-700">
                                        💡 <strong>Tips:</strong> Alat yang sudah ada kategori dapat dipindahkan ke kategori baru. Cukup pilih alat yang ingin diubah, dan kategori lamanya akan diganti otomatis.
                                    </p>
                                </div>
                            @else
                                <div class="p-4 bg-gray-50 border border-dashed border-gray-200 rounded-lg text-center">
                                    <p class="text-gray-400 text-xs">Belum ada data alat tersedia</p>
                                </div>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-4 pt-6 border-t border-gray-100">
                            <a href="{{ route('admin.categories.index') }}" 
                               class="px-6 py-2 border border-gray-300 text-gray-500 rounded-lg hover:bg-gray-50 transition font-medium text-sm">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2 bg-[#D78FEE] text-white rounded-lg hover:bg-[#9B5DE0] transition font-bold shadow-sm text-sm">
                                Simpan Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
    @include('layouts.partials.alerts')
    @include('layouts.partials.confirm-scripts')
</body>
</html>