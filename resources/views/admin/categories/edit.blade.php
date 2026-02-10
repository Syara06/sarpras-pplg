<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - {{ config('app.name') }}</title>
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
                        <h1 class="text-3xl font-bold text-gray-900">Edit Kategori</h1>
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
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Form Edit Kategori</h2>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-8 max-w-3xl">
                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Nama Kategori -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama Kategori <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                value="{{ old('name', $category->name) }}"
                                placeholder="Contoh: Fotografi, Audio, Proyeksi" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition @error('name') border-red-500 @enderror"
                                required
                            >
                            @error('name')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pilih Alat -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Alat dalam Kategori Ini
                            </label>
                            <p class="text-xs text-gray-600 mb-3">Pilih alat mana saja yang ingin dimasukkan ke kategori ini</p>
                            
                            @if($availableTools->count() > 0)
                                <div class="space-y-2 max-h-64 overflow-y-auto border border-gray-300 rounded-lg p-4">
                                    @foreach($availableTools as $tool)
                                        <label class="flex items-center p-2 hover:bg-gray-50 rounded cursor-pointer">
                                            <input 
                                                type="checkbox" 
                                                name="tools[]" 
                                                value="{{ $tool->id }}"
                                                class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                                {{ in_array($tool->id, $assignedTools) ? 'checked' : '' }}
                                            >
                                            <span class="ml-3 text-sm text-gray-700">
                                                <strong>{{ $tool->name }}</strong> 
                                                <span class="text-gray-500">({{ $tool->code }})</span>
                                                @if(in_array($tool->id, $assignedTools))
                                                    <span class="ml-2 px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded">Terpilih</span>
                                                @endif
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            @else
                                <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg text-center">
                                    <p class="text-gray-600 text-sm">Tidak ada alat yang tersedia</p>
                                </div>
                            @endif
                            @error('tools')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-4 pt-4">
                            <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition font-medium">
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
