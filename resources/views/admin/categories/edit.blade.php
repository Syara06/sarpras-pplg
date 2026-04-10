<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC]"> <div class="flex h-screen">
        @include('components.sidebar')

        <main class="ml-64 flex-1 overflow-auto">
            <div class="bg-white border-b-2 border-[#BFECFF]">
                <div class="px-8 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-black text-gray-800 tracking-tight">Kategori <span class="text-[#CDC1FF]">Editor</span></h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-gray-600 font-bold">{{ Auth::user()->name }}</span>
                        <div class="w-10 h-10 bg-[#BFECFF] rounded-xl flex items-center justify-center text-gray-700 font-black shadow-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8 flex justify-center">
                <div class="w-full max-w-3xl">
                    
                    <div class="bg-white rounded-[2rem] shadow-xl shadow-blue-100/50 border border-[#BFECFF]/50 overflow-hidden">
                        
                        <div class="bg-[#CDC1FF] px-10 py-8">
                            <h2 class="text-white text-xl font-black uppercase tracking-widest">Update Informasi Kategori</h2>
                            <p class="text-white/80 text-xs font-bold mt-1">Pastikan nama kategori sesuai dengan jenis alat sarpras.</p>
                        </div>

                        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="p-10 space-y-8">
                            @csrf
                            @method('PUT')

                            <div class="space-y-3">
                                <label for="name" class="flex items-center gap-2 text-xs font-black text-gray-500 uppercase tracking-wider ml-2">
                                    <div class="w-2 h-2 bg-[#BFECFF] rounded-full"></div>
                                    Nama Kategori <span class="text-red-400">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    value="{{ old('name', $category->name) }}"
                                    class="w-full px-6 py-4 bg-[#F8FAFC] border-2 border-transparent focus:border-[#BFECFF] focus:bg-white rounded-2xl transition-all font-bold text-gray-700 shadow-sm outline-none"
                                    placeholder="Contoh: Fotografi, Audio, Proyeksi"
                                    required
                                >
                                @error('name')
                                    <p class="text-red-500 text-[10px] font-bold mt-2 ml-2 italic">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-4">
                                <label class="flex items-center gap-2 text-xs font-black text-gray-500 uppercase tracking-wider ml-2">
                                    <div class="w-2 h-2 bg-[#FFCCEA] rounded-full"></div>
                                    Daftar Alat Dalam Kategori
                                </label>
                                
                                <div class="bg-[#FFF6E3]/50 border-2 border-[#FFF6E3] rounded-[2rem] p-6">
                                    <p class="text-[10px] text-orange-400 font-black uppercase mb-4 tracking-tighter">Centang alat yang ingin dikelompokkan ke kategori ini:</p>
                                    
                                    @if($availableTools->count() > 0)
                                        <div class="grid grid-cols-1 gap-3 max-h-64 overflow-y-auto pr-2 custom-scrollbar">
                                            @foreach($availableTools as $tool)
                                                <label class="group flex items-center p-3 bg-white border border-gray-100 rounded-xl cursor-pointer hover:border-[#CDC1FF] hover:shadow-md transition-all">
                                                    <input 
                                                        type="checkbox" 
                                                        name="tools[]" 
                                                        value="{{ $tool->id }}"
                                                        class="w-4 h-4 text-[#D78FEE] border-gray-300 rounded focus:ring-[#D78FEE]"
                                                        {{ in_array($tool->id, $assignedTools) ? 'checked' : '' }}
                                                    >
                                                    <div class="ml-3 flex-1">
                                                        <p class="text-sm font-medium text-gray-700">{{ $tool->name }}</p>
                                                        <p class="text-xs text-gray-400">{{ $tool->code }}</p>
                                                    </div>
                                                    {{-- Tampilkan kategori yang sudah ada --}}
                                                    @if($tool->category)
                                                        <span class="ml-2 px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded font-medium">
                                                            {{ $tool->category->name }}
                                                        </span>
                                                    @else
                                                        <span class="ml-2 px-2 py-1 bg-gray-200 text-gray-600 text-xs rounded font-medium">
                                                            Belum ada
                                                        </span>
                                                    @endif
                                                </label>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-6">
                                            <p class="text-gray-400 text-xs font-bold italic">Belum ada data alat yang tersedia.</p>
                                        </div>
                                    @endif
                                </div>

                                {{-- Info Box --}}
                                <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                    <p class="text-xs text-blue-700">
                                        💡 <strong>Tips:</strong> Anda dapat mengubah kategori alat dengan mudah. Alat yang sudah ada kategori akan dipindahkan ke kategori ini saat Anda menyimpan perubahan.
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-4 pt-4">
                                <a href="{{ route('admin.categories.index') }}" class="flex-1 py-4 bg-white border-2 border-gray-100 text-gray-400 text-center rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-gray-50 hover:text-gray-600 transition-all">
                                    Batal
                                </a>
                                <button 
                                    type="submit" 
                                    class="flex-[2] py-4 bg-[#CDC1FF] text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-[#CDC1FF]/40 hover:translate-y-[-2px] active:translate-y-[0px] transition-all"
                                >
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #CDC1FF; border-radius: 10px; }
    </style>
    @include('layouts.partials.alerts')
    @include('layouts.partials.confirm-scripts')
</body>
</html>z