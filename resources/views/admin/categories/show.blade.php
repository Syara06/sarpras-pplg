<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kategori - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F9FD] min-h-screen font-sans antialiased text-slate-700">
    <div class="flex h-screen">
        @include('components.sidebar')

        <main class="ml-64 flex-1 flex flex-col">
            <!-- Header Header yang Bersih -->
            <header class="bg-white border-b border-slate-100 px-12 py-8 flex justify-between items-center">
                <div>
                    <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                        <span>Master Data</span>
                        <svg class="w-2 h-2" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/></svg>
                        <span>Kategori</span>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-800">Detail <span class="text-[#CDC1FF]">Kategori</span></h1>
                </div>
                
                <a href="{{ route('admin.categories.index') }}" class="group flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-all">
                    <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Kembali
                </a>
            </header>

            <div class="p-12 overflow-y-auto">
                <!-- Info Utama Kategori -->
                <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm mb-10">
                    <div class="flex items-center gap-6">
                        <div class="w-20 h-20 bg-[#F8F7FF] rounded-[2rem] flex items-center justify-center text-[#CDC1FF]">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Nama Kategori</p>
                            <h2 class="text-3xl font-bold text-slate-800">{{ $category->name }}</h2>
                        </div>
                    </div>
                </div>

                <!-- Tabel Daftar Alat -->
                <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                    <div class="px-10 py-8 border-b border-slate-50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 italic">Daftar Alat dalam Kategori Ini</h3>
                        <span class="px-4 py-1 bg-slate-50 text-slate-400 rounded-full text-[10px] font-bold uppercase tracking-tighter border border-slate-100">
                            Total: {{ $category->tools->count() }} Perangkat
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] bg-slate-50/50">
                                    <th class="px-10 py-5">No</th>
                                    <th class="px-10 py-5">Informasi Alat</th>
                                    <th class="px-10 py-5 text-center">Stok Alat</th>
                                    <th class="px-10 py-5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($category->tools as $key => $tool)
                                <tr class="group hover:bg-slate-50/50 transition-colors">
                                    <td class="px-10 py-6 text-sm font-medium text-slate-300 italic">
                                        {{ sprintf('%02d', $key + 1) }}
                                    </td>
                                    <td class="px-10 py-6">
                                        <p class="text-sm font-bold text-slate-700 group-hover:text-[#CDC1FF] transition-colors">{{ $tool->name }}</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">{{ $tool->description ?? 'No Description' }}</p>
                                    </td>
                                    <td class="px-10 py-6">
                                        <div class="flex justify-center">
                                            <span class="px-4 py-1.5 bg-[#F8F7FF] text-[#CDC1FF] rounded-xl text-xs font-bold border border-[#F8F7FF]">
                                                {{ $tool->stock }} Unit
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-10 py-6">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('admin.tools.edit', $tool->id) }}" title="Edit Alat" class="px-3 py-1 bg-amber-100 text-amber-700 rounded hover:bg-amber-200 transition text-xs font-semibold">
                                                ✏️ Edit
                                            </a>
                                            <button onclick="removeTool({{ $tool->id }}, '{{ $tool->name }}')" title="Hapus dari Kategori" class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 transition text-xs font-semibold">
                                                🗑️ Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-10 py-20 text-center">
                                        <div class="flex flex-col items-center gap-3 opacity-30">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                            <p class="text-sm font-semibold italic">Belum ada alat di kategori ini</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="mt-10 flex gap-4 justify-center">
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="px-6 py-3 bg-amber-400 text-amber-900 rounded-lg hover:bg-amber-500 transition font-bold">
                        ✏️ Kelola Kategori
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-bold">
                        ← Kembali
                    </a>
                </div>
                
                <p class="text-center mt-10 text-[10px] font-bold text-slate-300 uppercase tracking-[0.4em]">
                    Sistem Inventaris Sarpras v1.0
                </p>
            </div>
        </main>
    </div>
    @include('layouts.partials.alerts')
    @include('layouts.partials.confirm-scripts')
</body>
</html>