<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Alat - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen font-sans text-slate-800">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        @include('components.sidebar-peminjam')

        <main class="ml-64 flex-1 flex flex-col overflow-hidden bg-white">
            <!-- Header (Clean & White) -->
            <header class="bg-white border-b border-gray-100 px-10 py-6 flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Katalog Alat</h1>
                    <p class="text-sm text-gray-400 font-medium">Pilih alat yang ingin kamu pinjam hari ini</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <span class="text-sm font-bold text-slate-600">{{ Auth::user()->name }}</span>
                    <!-- Avatar pakai Biru (Read) -->
                    <div class="w-10 h-10 bg-[#DBEAFE] rounded-xl flex items-center justify-center text-[#1E40AF] font-bold border border-[#93C5FD]">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

             @if(session('success'))
<div id="success-alert" class="mx-10 mt-6 p-4 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-xl flex items-center gap-3 text-sm font-bold transition-all duration-500 overflow-hidden">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    {{ session('success') }}
</div>
@endif

            <div class="p-10 overflow-y-auto">
                <!-- Search Bar -->
                <div class="mb-8 flex gap-4">
                    <input type="text" id="searchInput" placeholder="🔍 Cari nama alat..." 
                        class="flex-1 px-6 py-3 border border-blue-200 rounded-xl bg-blue-50 focus:bg-white focus:ring-2 focus:ring-blue-300 focus:border-blue-500 outline-none transition-all font-medium placeholder-gray-400">
                    <button onclick="resetSearch()" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition font-semibold">
                        Reset
                    </button>
                </div>

                <!-- Navigasi Tab (Biru Read) -->
                <div class="flex gap-3 mb-10 p-1 bg-blue-50 w-fit rounded-xl border border-blue-200">
                    <button onclick="showTab('all')" id="btn-all" class="px-6 py-2 bg-blue-500 text-white font-bold rounded-lg shadow-sm transition-all border border-transparent">
                        Semua Alat
                    </button>
                    <button onclick="showTab('category')" id="btn-category" class="px-6 py-2 text-blue-600 font-bold rounded-lg hover:text-blue-700 transition-all">
                        Kategori
                    </button>
                </div>

                <!-- Grid Alat -->
                <div id="tab-all" class="tab-content">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                        @forelse($tools as $tool)
                        <div class="group bg-white border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl hover:shadow-blue-500/10 transition-all duration-300">
                            <!-- Bagian Atas (Biru untuk Baik, Merah untuk Rusak) -->
                            <div class="h-44 flex items-center justify-center transition-colors {{ $tool->condition == 'Baik' ? 'bg-[#DBEAFE]' : 'bg-[#FEE2E2]' }}">
                                <span class="text-4xl group-hover:scale-110 transition-transform duration-300">
                                    {{ $tool->condition == 'Baik' ? '🛠️' : '⚠️' }}
                                </span>
                            </div>

                            <!-- Detail Alat -->
                            <div class="p-6">
                                <span class="text-[10px] font-black uppercase tracking-widest text-blue-600 mb-1 block">{{ $tool->category->name ?? 'UMUM' }}</span>
                                <h3 class="text-lg font-extrabold text-slate-900 mb-1 leading-tight">{{ $tool->name }}</h3>
                                <p class="text-xs text-slate-400 mb-5 leading-relaxed line-clamp-2">{{ $tool->description }}</p>

                                <div class="flex items-center justify-between mb-6 py-3 border-y border-dashed border-gray-100">
                                    <div class="flex flex-col">
                                        <span class="text-[9px] font-bold text-slate-300 uppercase leading-none mb-1">Stok</span>
                                        <span class="text-sm font-black text-slate-700 leading-none">{{ $tool->stock }}</span>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-tighter {{ $tool->condition == 'Baik' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-500' }}">
                                        {{ $tool->condition }}
                                    </span>
                                </div>

                                <!-- Tombol Pinjam (Kuning Edit) -->
                                @if($tool->stock > 0 && $tool->condition == 'Baik')
                                <button onclick="openModalPinjam('{{ $tool->id }}', '{{ $tool->name }}')" 
                                    class="w-full py-3 bg-[#FCD34D] hover:bg-[#FBBF24] text-[#78350F] font-black text-xs uppercase rounded-xl transition-all active:scale-[0.98] shadow-md hover:shadow-lg">
                                    Pinjam Sekarang
                                </button>
                                @else
                                <button disabled class="w-full py-3 bg-gray-50 text-gray-300 font-bold text-xs uppercase rounded-xl cursor-not-allowed">
                                    Habis
                                </button>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full py-24 text-center border-2 border-dashed border-gray-100 rounded-3xl bg-gray-50/50">
                            <p class="font-bold text-slate-400 italic">Belum ada alat tersedia.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <div id="tab-category" class="tab-content hidden">
                    @if($categories->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($categories as $category)
                                <div onclick="openCategoryDetail('{{ $category->id }}', '{{ $category->name }}', {{ json_encode($category->tools) }})" 
                                    class="group cursor-pointer relative bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-2xl p-6 hover:shadow-lg hover:border-blue-400 transition-all"
                                    data-tool-count="{{ $category->tools->count() }}">
                                    <div class="flex items-start justify-between mb-4">
                                        <div>
                                            <h3 class="text-xl font-bold text-blue-900 mb-1">📂 {{ $category->name }}</h3>
                                            <p class="text-sm text-blue-600">{{ $category->tools->count() }} alat tersedia</p>
                                        </div>
                                        <div class="text-3xl group-hover:scale-110 transition-transform">📋</div>
                                    </div>
                                    <div class="space-y-1 mb-4">
                                        @foreach($category->tools->take(3) as $tool)
                                            <p class="text-xs text-gray-600">• {{ $tool->name }}</p>
                                        @endforeach
                                        @if($category->tools->count() > 3)
                                            <p class="text-xs text-blue-500 font-semibold">+ {{ $category->tools->count() - 3 }} lainnya...</p>
                                        @endif
                                    </div>
                                    <div class="pt-4 border-t border-blue-200">
                                        <p class="text-xs text-blue-600 font-semibold group-hover:text-blue-700">Klik untuk lihat semua →</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-24 text-center border-2 border-dashed border-gray-100 rounded-3xl bg-gray-50/50">
                            <p class="font-bold text-slate-400 italic">Belum ada kategori tersedia.</p>
                        </div>
                    @endif
                </div>

                <!-- Modal Detail Kategori -->
                <div id="categoryModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm overflow-y-auto">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl my-8">
                        <!-- Header -->
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-8 py-6 flex justify-between items-center rounded-t-2xl">
                            <div>
                                <h2 class="text-2xl font-bold" id="categoryModalTitle">📂 Kategori</h2>
                                <p class="text-blue-100 text-sm mt-1" id="categoryModalCount">0 alat</p>
                            </div>
                            <button onclick="closeCategoryModal()" class="text-white hover:bg-blue-700 p-2 rounded-lg transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Tools Grid -->
                        <div class="p-8 max-h-[70vh] overflow-y-auto">
                            <div id="categoryToolsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <!-- Populated by JS -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Pinjam (Clean & Soft) -->
    <div id="modalPinjam" class="fixed inset-0 z-50 hidden flex items-center justify-center p-6">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-md" onclick="closeModal()"></div>
        <div class="relative bg-white w-full max-w-md rounded-3xl p-10 shadow-2xl animate-modal-in border-t-4 border-blue-500">
            <h2 class="text-2xl font-black text-slate-900 mb-1">Form Pinjam</h2>
            <p id="displayNamaAlat" class="text-blue-600 font-bold text-sm mb-8 inline-block border-b-2 border-blue-200">Nama Alat</p>

            <form action="{{ route('peminjam.pinjam.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="tool_id" id="inputToolId">
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 ml-1">Jumlah</label>
                        <input type="number" name="qty" min="1" value="1" required 
                            class="w-full px-5 py-3 bg-blue-50 border border-blue-200 rounded-xl font-bold focus:bg-white focus:ring-2 focus:ring-blue-300 focus:border-blue-500 transition-all outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 ml-1">Tgl Kembali</label>
                        <input type="date" name="return_date" required 
                            class="w-full px-5 py-3 bg-blue-50 border border-blue-200 rounded-xl font-bold focus:bg-white focus:ring-2 focus:ring-blue-300 focus:border-blue-500 transition-all outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 ml-1">Tujuan Penggunaan</label>
                    <textarea name="purpose" rows="3" required placeholder="Misal: Praktik studio foto..." 
                        class="w-full px-5 py-3 bg-blue-50 border border-blue-200 rounded-xl font-medium focus:bg-white focus:ring-2 focus:ring-blue-300 focus:border-blue-500 transition-all outline-none resize-none"></textarea>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 font-bold text-sm text-slate-400 hover:text-slate-600 transition-colors">Batal</button>
                    <!-- Tombol Kirim (Kuning Edit) -->
                    <button type="submit" class="flex-[2] py-4 bg-[#FCD34D] hover:bg-[#FBBF24] text-[#78350F] font-black rounded-2xl transition-all active:scale-[0.98] shadow-md hover:shadow-lg">
                        Konfirmasi Pinjam
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
            document.getElementById('tab-' + tabName).classList.remove('hidden');

            const btnAll = document.getElementById('btn-all');
            const btnCat = document.getElementById('btn-category');

            if(tabName === 'all') {
                btnAll.className = "px-6 py-2 bg-blue-500 text-white font-bold rounded-lg shadow-sm transition-all border border-transparent";
                btnCat.className = "px-6 py-2 text-blue-600 font-bold rounded-lg hover:text-blue-700 transition-all";
            } else {
                btnCat.className = "px-6 py-2 bg-blue-500 text-white font-bold rounded-lg shadow-sm transition-all border border-transparent";
                btnAll.className = "px-6 py-2 text-blue-600 font-bold rounded-lg hover:text-blue-700 transition-all";
            }
        }

        function openModalPinjam(id, nama) {
            document.getElementById('inputToolId').value = id;
            document.getElementById('displayNamaAlat').innerText = nama;
            document.getElementById('modalPinjam').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('modalPinjam').classList.add('hidden');
        }

document.addEventListener('DOMContentLoaded', function() {
    const alert = document.getElementById('success-alert');
    if (alert) {
        // Hilangkan setelah 3 detik (3000 ms)
        setTimeout(() => {
            // Beri efek fade out
            alert.style.opacity = '0';
            alert.style.maxHeight = '0';
            alert.style.marginTop = '0';
            alert.style.marginBottom = '0';
            alert.style.paddingTop = '0';
            alert.style.paddingBottom = '0';
            
            // Hapus elemen dari DOM setelah animasi selesai
            setTimeout(() => {
                alert.remove();
            }, 500); 
        }, 5000);
    }
});

// Search functionality - works on both tabs
let lastSearchTerm = '';

document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    lastSearchTerm = searchTerm;
    
    const activeTabAll = !document.getElementById('tab-all').classList.contains('hidden');
    const activeTabCategory = !document.getElementById('tab-category').classList.contains('hidden');
    
    if (activeTabAll) {
        // Filter tools in "Semua Alat" tab
        const toolCards = document.querySelectorAll('#tab-all .group');
        toolCards.forEach(card => {
            const toolName = card.querySelector('h3').textContent.toLowerCase();
            if (toolName.includes(searchTerm)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    } else if (activeTabCategory) {
        // Filter categories and their tools
        const categoryCards = document.querySelectorAll('#tab-category > div > div');
        categoryCards.forEach(card => {
            const categoryName = card.querySelector('h3').textContent.toLowerCase();
            const toolItems = card.querySelectorAll('p');
            
            let matchCount = 0;
            if (categoryName.includes(searchTerm)) {
                matchCount = card.dataset.toolCount || '0';
            } else {
                // Check if any tool in this category matches
                const toolNames = Array.from(toolItems).map(p => p.textContent.toLowerCase());
                matchCount = toolNames.filter(name => name.includes(searchTerm) && !name.includes('lainnya')).length;
            }
            
            if (matchCount > 0 || searchTerm === '') {
                card.style.display = '';
                // Add match badge if searching
                let badge = card.querySelector('.search-badge');
                if (searchTerm && matchCount > 0) {
                    if (!badge) {
                        badge = document.createElement('span');
                        badge.className = 'search-badge absolute top-3 right-3 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full';
                        card.style.position = 'relative';
                        card.appendChild(badge);
                    }
                    badge.textContent = matchCount + ' match';
                } else if (badge) {
                    badge.remove();
                }
            } else {
                card.style.display = 'none';
            }
        });
    }
});

function resetSearch() {
    document.getElementById('searchInput').value = '';
    lastSearchTerm = '';
    
    // Reset all tools
    const toolCards = document.querySelectorAll('#tab-all .group');
    toolCards.forEach(card => {
        card.style.display = '';
    });
    
    // Reset all categories
    const categoryCards = document.querySelectorAll('#tab-category > div > div');
    categoryCards.forEach(card => {
        card.style.display = '';
        const badge = card.querySelector('.search-badge');
        if (badge) badge.remove();
    });
}

function openCategoryDetail(categoryId, categoryName, tools) {
    const grid = document.getElementById('categoryToolsGrid');
    grid.innerHTML = '';
    
    // Filter tools if search term exists
    const searchTerm = lastSearchTerm.toLowerCase();
    const filteredTools = searchTerm ? 
        tools.filter(tool => 
            tool.name.toLowerCase().includes(searchTerm) || 
            (tool.description && tool.description.toLowerCase().includes(searchTerm))
        ) : 
        tools;
    
    document.getElementById('categoryModalTitle').textContent = '📂 ' + categoryName;
    document.getElementById('categoryModalCount').textContent = 
        (searchTerm && filteredTools.length < tools.length) ? 
        filteredTools.length + ' dari ' + tools.length + ' alat (matches)' : 
        tools.length + ' alat';
    
    if (filteredTools.length === 0 && searchTerm) {
        grid.innerHTML = '<div class="col-span-full text-center py-12"><p class="text-gray-400">Tidak ada alat yang cocok dengan pencarian</p></div>';
    } else {
        filteredTools.forEach(tool => {
            const toolCard = document.createElement('div');
            toolCard.className = 'group bg-white border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300';
            toolCard.innerHTML = `
                <div class="h-40 flex items-center justify-center transition-colors ${tool.condition == 'Baik' ? 'bg-[#DBEAFE]' : 'bg-[#FEE2E2]'}">
                    <span class="text-4xl group-hover:scale-110 transition-transform duration-300">
                        ${tool.condition == 'Baik' ? '🛠️' : '⚠️'}
                    </span>
                </div>
                <div class="p-5">
                    <h3 class="text-base font-bold text-slate-900 mb-1">${tool.name}</h3>
                    <p class="text-xs text-slate-400 mb-4 line-clamp-2">${tool.description || ''}</p>
                    <div class="flex items-center justify-between mb-4 py-2 border-y border-dashed border-gray-100">
                        <div class="flex flex-col">
                            <span class="text-[9px] font-bold text-slate-300 uppercase mb-1">Stok</span>
                            <span class="text-sm font-black text-slate-700">${tool.stock}</span>
                        </div>
                        <span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase ${tool.condition == 'Baik' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-500'}">
                            ${tool.condition}
                        </span>
                    </div>
                    ${tool.stock > 0 && tool.condition == 'Baik' ? `
                        <button onclick="openModalPinjam('${tool.id}', '${tool.name}')" 
                            class="w-full py-2 bg-[#FCD34D] hover:bg-[#FBBF24] text-[#78350F] font-bold text-xs uppercase rounded-lg transition-all active:scale-[0.98]">
                            Pinjam
                        </button>
                    ` : `
                        <button disabled class="w-full py-2 bg-gray-50 text-gray-300 font-bold text-xs uppercase rounded-lg cursor-not-allowed">
                            Habis
                        </button>
                    `}
                </div>
            `;
            grid.appendChild(toolCard);
        });
    }
    
    document.getElementById('categoryModal').classList.remove('hidden');
}

function closeCategoryModal() {
    document.getElementById('categoryModal').classList.add('hidden');
}
    </script>
    
    <style>
        @keyframes modal-in {
            from { opacity: 0; transform: translateY(20px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-modal-in {
            animation: modal-in 0.3s ease-out forwards;
        }
    </style>
</body>
</html>