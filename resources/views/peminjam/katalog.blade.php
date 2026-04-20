    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Katalog Alat - {{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-slate-100 min-h-screen font-sans text-slate-900">
        <div class="flex h-screen overflow-hidden">
            @include('components.sidebar-peminjam')

            <main class="ml-64 flex-1 flex flex-col overflow-hidden bg-white">
                <header class="bg-white border-b border-gray-100 px-10 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Katalog Alat</h1>
                        <p class="text-sm text-gray-400 font-medium">Pilih alat yang ingin kamu pinjam hari ini</p>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="text-sm font-bold text-slate-600">{{ Auth::user()->name }}</span>
                        <div
                            class="w-10 h-10 bg-[#DBEAFE] rounded-xl flex items-center justify-center text-[#1E40AF] font-bold border border-[#93C5FD]">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </header>

                @if (session('success'))
                    <div id="success-alert"
                        class="mx-10 mt-6 p-4 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-xl flex items-center gap-3 text-sm font-bold transition-all duration-500 overflow-hidden">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="p-10 overflow-y-auto">
                    <div class="mb-8 flex gap-4">
                        <input type="text" id="searchInput" placeholder="🔍 Cari nama alat..."
                            class="flex-1 px-6 py-3 border border-slate-300 rounded-xl bg-white focus:bg-white focus:ring-2 focus:ring-slate-400 focus:border-slate-500 outline-none transition-all font-medium placeholder-slate-400 text-slate-900">
                        <button onclick="resetSearch()"
                            class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition font-semibold">
                            Reset
                        </button>
                    </div>

                    <div class="flex gap-3 mb-10 p-1 bg-blue-50 w-fit rounded-xl border border-blue-200">
                        <button onclick="showTab('all')" id="btn-all"
                            class="px-6 py-2 bg-blue-500 text-white font-bold rounded-lg shadow-sm transition-all border border-transparent">
                            Semua Alat
                        </button>
                        <button onclick="showTab('category')" id="btn-category"
                            class="px-6 py-2 text-blue-600 font-bold rounded-lg hover:text-blue-700 transition-all">
                            Kategori
                        </button>
                    </div>

                    <div id="tab-all" class="tab-content">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                            @forelse($tools as $tool)
                                <div
                                    class="group bg-white border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl hover:shadow-blue-500/10 transition-all duration-300">

                                    <div class="relative h-48 overflow-hidden bg-gray-100">
                                        @if ($tool->image)
                                            <img src="{{ asset('storage/' . $tool->image) }}" alt="{{ $tool->name }}"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-blue-50">
                                                <span class="text-4xl">🛠️</span>
                                            </div>
                                        @endif

                                    </div>

                                    <div class="p-6">
                                        <span
                                            class="text-[10px] font-black uppercase tracking-widest text-blue-600 mb-1 block">
                                            {{ $tool->category->name ?? 'UMUM' }}
                                        </span>
                                        <h3 class="text-lg font-extrabold text-slate-900 mb-1 leading-tight">
                                            {{ $tool->name }}
                                        </h3>
                                        <p class="text-sm text-slate-500 mb-5 leading-relaxed line-clamp-2">
                                            {{ $tool->description }}
                                        </p>

                                        <div class="space-y-3 mb-6 py-3 border-t border-slate-200">
                                            <div class="flex items-center justify-between gap-4">
                                                <span class="text-[9px] font-bold text-slate-500 uppercase leading-none">Stok Baik</span>
                                                <span class="text-lg font-black text-slate-900 leading-none">{{ $tool->stok_baik }}</span>
                                            </div>
                                            <div class="flex items-center justify-between gap-4">
                                                <span class="text-[9px] font-bold text-slate-500 uppercase leading-none">Stok Perbaikan</span>
                                                <span class="text-lg font-black text-slate-900 leading-none">{{ $tool->stok_diperbaiki }}</span>
                                            </div>
                                            <div class="flex items-center justify-between gap-4">
                                                <span class="text-[9px] font-bold text-slate-500 uppercase leading-none">Stok Rusak</span>
                                                <span class="text-lg font-black text-slate-900 leading-none">{{ $tool->stok_rusak }}</span>
                                            </div>
                                            <div class="text-right">
                                                <span
                                                    class="text-[9px] font-bold text-slate-300 uppercase leading-none mb-1 block">Status</span>
                                                <span
                                                    class="text-[10px] font-bold {{ $tool->stok_baik > 0 ? 'text-emerald-500' : 'text-red-400' }}">
                                                    {{ $tool->stok_baik > 0 ? 'Tersedia' : 'Kosong' }}
                                                </span>
                                            </div>
                                        </div>

                                        @if ($tool->stok_baik > 0)
                                            <button
                                                onclick="openModalPinjam('{{ $tool->id }}', '{{ $tool->name }}')"
                                                class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-black text-xs uppercase rounded-xl transition-all active:scale-[0.98] shadow-md hover:shadow-lg">
                                                Pinjam Sekarang
                                            </button>
                                        @else
                                            <button disabled
                                                class="w-full py-3 bg-slate-200 text-slate-500 font-bold text-xs uppercase rounded-xl cursor-not-allowed">
                                                Stok Habis
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div
                                    class="col-span-full py-24 text-center border-2 border-dashed border-gray-100 rounded-3xl bg-gray-50/50">
                                    <p class="font-bold text-slate-400 italic">Belum ada alat tersedia.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div id="tab-category" class="tab-content hidden">
                        @if ($categories->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach ($categories as $category)
                                    <div onclick="openCategoryDetail('{{ $category->id }}', '{{ $category->name }}', {{ json_encode($category->tools) }})"
                                        class="group cursor-pointer relative bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-2xl p-6 hover:shadow-lg hover:border-blue-400 transition-all"
                                        data-tool-count="{{ $category->tools->count() }}">
                                        <div class="flex items-start justify-between mb-4">
                                            <div>
                                                <h3 class="text-xl font-bold text-blue-900 mb-1">📂
                                                    {{ $category->name }}
                                                </h3>
                                                <p class="text-sm text-blue-600">{{ $category->tools->count() }} alat
                                                    tersedia</p>
                                            </div>
                                            <div class="text-3xl group-hover:scale-110 transition-transform">📋</div>
                                        </div>
                                        <div class="space-y-1 mb-4">
                                            @foreach ($category->tools->take(3) as $tool)
                                                <p class="text-xs text-gray-600">• {{ $tool->name }}</p>
                                            @endforeach
                                            @if ($category->tools->count() > 3)
                                                <p class="text-xs text-blue-500 font-semibold">+
                                                    {{ $category->tools->count() - 3 }} lainnya...</p>
                                            @endif
                                        </div>
                                        <div class="pt-4 border-t border-blue-200">
                                            <p class="text-xs text-blue-600 font-semibold group-hover:text-blue-700">
                                                Klik
                                                untuk lihat semua →</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div
                                class="py-24 text-center border-2 border-dashed border-gray-100 rounded-3xl bg-gray-50/50">
                                <p class="font-bold text-slate-400 italic">Belum ada kategori tersedia.</p>
                            </div>
                        @endif
                    </div>

                    <div id="categoryModal"
                        class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm overflow-y-auto">
                        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl my-8">
                            <div
                                class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-8 py-6 flex justify-between items-center rounded-t-2xl">
                                <div>
                                    <h2 class="text-2xl font-bold" id="categoryModalTitle">📂 Kategori</h2>
                                    <p class="text-blue-100 text-sm mt-1" id="categoryModalCount">0 alat</p>
                                </div>
                                <button onclick="closeCategoryModal()"
                                    class="text-white hover:bg-blue-700 p-2 rounded-lg transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                            <div class="p-8 max-h-[70vh] overflow-y-auto">
                                <div id="categoryToolsGrid"
                                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <div id="modalPinjam" class="fixed inset-0 z-50 hidden flex items-center justify-center p-6">
            <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-md" onclick="closeModal()"></div>
            <div
                class="relative bg-white w-full max-w-md rounded-3xl p-10 shadow-2xl animate-modal-in border-t-4 border-blue-500">
                <h2 class="text-2xl font-black text-slate-900 mb-1">Form Pinjam</h2>
                <p id="displayNamaAlat"
                    class="text-blue-600 font-bold text-sm mb-8 inline-block border-b-2 border-blue-200">Nama Alat</p>

                <form action="{{ route('peminjam.pinjam.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="tool_id" id="inputToolId">

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label
                                class="block text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 ml-1">Jumlah</label>
                            <input type="number" name="qty" min="1" value="1" required
                                class="w-full px-5 py-3 bg-blue-50 border border-blue-200 rounded-xl font-bold focus:bg-white focus:ring-2 focus:ring-blue-300 focus:border-blue-500 outline-none transition-all">
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 ml-1">Tgl
                                Pinjam</label>
                            <input type="date" name="borrow_date" id="borrow_date" required
                                class="w-full px-5 py-3 bg-blue-50 border border-blue-200 rounded-xl font-bold focus:bg-white focus:ring-2 focus:ring-blue-300 focus:border-blue-500 outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 ml-1">Tgl
                            Kembali</label>
                        <input type="date" name="return_date" id="return_date" required
                            class="w-full px-5 py-3 bg-blue-50 border border-blue-200 rounded-xl font-bold focus:bg-white focus:ring-2 focus:ring-blue-300 focus:border-blue-500 outline-none transition-all">
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 ml-1">Tujuan
                            Penggunaan</label>
                        <textarea name="purpose" rows="3" required placeholder="Misal: Praktik studio foto..."
                            class="w-full px-5 py-3 bg-blue-50 border border-blue-200 rounded-xl font-medium focus:bg-white focus:ring-2 focus:ring-blue-300 focus:border-blue-500 outline-none resize-none"></textarea>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="button" onclick="closeModal()"
                            class="flex-1 font-bold text-sm text-slate-400 hover:text-slate-600 transition-colors">Batal</button>
                        <button type="submit"
                            class="flex-[2] py-4 bg-[#FCD34D] hover:bg-[#FBBF24] text-[#78350F] font-black rounded-2xl transition-all active:scale-[0.98] shadow-md">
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

                if (tabName === 'all') {
                    btnAll.className =
                        "px-6 py-2 bg-blue-500 text-white font-bold rounded-lg shadow-sm transition-all border border-transparent";
                    btnCat.className = "px-6 py-2 text-blue-600 font-bold rounded-lg hover:text-blue-700 transition-all";
                } else {
                    btnCat.className =
                        "px-6 py-2 bg-blue-500 text-white font-bold rounded-lg shadow-sm transition-all border border-transparent";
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

            // Script Alert Auto-hide
            document.addEventListener('DOMContentLoaded', function() {
                const alert = document.getElementById('success-alert');
                if (alert) {
                    setTimeout(() => {
                        alert.style.opacity = '0';
                        alert.style.maxHeight = '0';
                        setTimeout(() => alert.remove(), 500);
                    }, 5000);
                }
            });

            // Search Logic
            let lastSearchTerm = '';
            document.getElementById('searchInput').addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                lastSearchTerm = searchTerm;

                const activeTabAll = !document.getElementById('tab-all').classList.contains('hidden');
                if (activeTabAll) {
                    document.querySelectorAll('#tab-all .group').forEach(card => {
                        const toolName = card.querySelector('h3').textContent.toLowerCase();
                        card.style.display = toolName.includes(searchTerm) ? '' : 'none';
                    });
                }
            });

            function resetSearch() {
                document.getElementById('searchInput').value = '';
                document.querySelectorAll('#tab-all .group, #tab-category > div > div').forEach(el => el.style.display = '');
            }

            function openCategoryDetail(categoryId, categoryName, tools) {
                const grid = document.getElementById('categoryToolsGrid');
                grid.innerHTML = '';
                document.getElementById('categoryModalTitle').textContent = '📂 ' + categoryName;

                tools.forEach(tool => {
                    const toolCard = document.createElement('div');
                    toolCard.className =
                        'bg-white border border-gray-100 rounded-2xl p-5 hover:shadow-lg transition-all';
                    toolCard.innerHTML = `
                        <h3 class="font-bold text-slate-900">${tool.name}</h3>
                        <div class="mt-4 space-y-2 text-xs text-slate-500">
                            <div class="flex justify-between">
                                <span class="uppercase font-bold">Stok Baik</span>
                                <span>${tool.stok_baik}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="uppercase font-bold">Perbaikan</span>
                                <span>${tool.stok_perbaikan}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="uppercase font-bold">Rusak</span>
                                <span>${tool.stok_rusak}</span>
                            </div>
                        </div>
                    `;
                    grid.appendChild(toolCard);
                });
                document.getElementById('categoryModal').classList.remove('hidden');
            }

            function closeCategoryModal() {
                document.getElementById('categoryModal').classList.add('hidden');
            }

            function initDateRestrictions() {
                const today = new Date().toISOString().split('T')[0];
                const borrowInput = document.getElementById('borrow_date');
                const returnInput = document.getElementById('return_date');

                if (!borrowInput || !returnInput) return;

                borrowInput.min = today;
                borrowInput.value = today;

                borrowInput.addEventListener('change', function() {
                    returnInput.min = this.value;
                    if (returnInput.value < this.value) {
                        returnInput.value = this.value;
                    }
                });

                returnInput.min = today;
                returnInput.value = today;
            }

            const originalOpenModal = window.openModalPinjam;
            window.openModalPinjam = function(id, nama) {
                originalOpenModal(id, nama);
                setTimeout(initDateRestrictions, 50);
            };

            document.addEventListener('DOMContentLoaded', initDateRestrictions);
        </script>

        <style>
            @keyframes modal-in {
                from {
                    opacity: 0;
                    transform: translateY(20px) scale(0.95);
                }

                to {
                    opacity: 1;
                    transform: translateY(0) scale(1);
                }
            }

            .animate-modal-in {
                animation: modal-in 0.3s ease-out forwards;
            }
        </style>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </body>

    </html>
