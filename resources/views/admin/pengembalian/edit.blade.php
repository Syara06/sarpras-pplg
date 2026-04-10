<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengembalian - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC]">
    <div class="flex h-screen">
        @include('components.sidebar')

        <main class="ml-64 flex-1 overflow-auto">
            <div class="bg-white border-b-2 border-[#BFECFF]">
                <div class="px-8 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-black text-gray-800 tracking-tight">Data <span class="text-[#CDC1FF]">Pengembalian</span></h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-gray-600 font-bold">{{ Auth::user()->name }}</span>
                        <div class="w-10 h-10 bg-[#BFECFF] rounded-xl flex items-center justify-center text-gray-700 font-black shadow-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <div class="max-w-3xl mx-auto">
                    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-blue-100/50 border border-[#BFECFF]/30 overflow-hidden">
                        
                        <div class="bg-[#FFCCEA] px-10 py-8">
                            <h2 class="text-gray-800 text-xl font-black uppercase tracking-widest">Update Status Kembali</h2>
                            <p class="text-gray-700/60 text-xs font-bold mt-1">Selesaikan administrasi pengembalian dan denda di sini.</p>
                        </div>

                        <form action="{{ route('admin.pengembalian.update', $pengembalian) }}" method="POST" class="p-10 space-y-6">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 gap-6">
                                <div class="space-y-2">
                                    <label for="id_peminjaman" class="text-xs font-black text-gray-500 uppercase tracking-wider ml-2">Referensi Peminjaman <span class="text-red-400">*</span></label>
                                    <select name="id_peminjaman" id="id_peminjaman" class="w-full px-5 py-4 bg-[#F8FAFC] border-2 border-transparent focus:border-[#BFECFF] focus:bg-white rounded-2xl transition-all font-bold text-gray-700 outline-none" required>
                                        <option value="">Pilih Peminjaman</option>
                                        @foreach($peminjaman as $pinjam)
                                            <option value="{{ $pinjam->id_peminjaman }}" {{ ($pengembalian->id_peminjaman == $pinjam->id_peminjaman) ? 'selected' : '' }}>
                                                👤 {{ $pinjam->user->name }} — 🛠️ {{ $pinjam->alat->name }} ({{ $pinjam->tgl_pinjam->format('d/m/Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_peminjaman') <p class="text-red-500 text-[10px] font-bold mt-1 ml-2">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="id_user" class="text-xs font-black text-gray-500 uppercase tracking-wider ml-2">Penerima (Admin) <span class="text-red-400">*</span></label>
                                    <select name="id_user" id="id_user" class="w-full px-5 py-3 bg-[#F8FAFC] border-2 border-transparent focus:border-[#BFECFF] focus:bg-white rounded-2xl transition-all font-bold text-gray-700 outline-none" required>
                                        <option value="">Pilih Penerima</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ ($pengembalian->id_user == $user->id) ? 'selected' : '' }}>{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="space-y-2">
                                    <label for="tgl_kembali_aktual" class="text-xs font-black text-gray-500 uppercase tracking-wider ml-2 text-[#CDC1FF]">Tgl Kembali Aktual</label>
                                    <input type="date" name="tgl_kembali_aktual" id="tgl_kembali_aktual" value="{{ $pengembalian->tgl_kembali_aktual->format('Y-m-d') }}" class="w-full px-5 py-3 bg-[#F8FAFC] border-2 border-transparent focus:border-[#CDC1FF] focus:bg-white rounded-2xl font-bold text-gray-600 outline-none" required>
                                </div>
                            </div>

                            <div class="bg-[#FFF6E3]/50 p-8 rounded-[2rem] border-2 border-[#FFF6E3] grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="kondisi_alat" class="text-xs font-black text-orange-400 uppercase tracking-wider ml-2">Kondisi Alat Saat Ini</label>
                                    <select name="kondisi_alat" id="kondisi_alat" class="w-full px-5 py-3 bg-white border-2 border-orange-100 rounded-2xl font-black text-gray-700 outline-none" required>
                                        <option value="baik" {{ ($pengembalian->kondisi_alat == 'baik') ? 'selected' : '' }}>✨ Baik / Normal</option>
                                        <option value="rusak_ringan" {{ ($pengembalian->kondisi_alat == 'rusak_ringan') ? 'selected' : '' }}>⚠️ Rusak Ringan</option>
                                        <option value="rusak_berat" {{ ($pengembalian->kondisi_alat == 'rusak_berat') ? 'selected' : '' }}>🚨 Rusak Berat</option>
                                    </select>
                                </div>

                                <div class="space-y-2">
                                    <label for="denda" class="text-xs font-black text-red-400 uppercase tracking-wider ml-2">Total Denda (Rp)</label>
                                    <div class="relative">
                                        <span class="absolute left-5 top-1/2 -translate-y-1/2 font-black text-gray-400">Rp</span>
                                        <input type="number" step="0.01" name="denda" id="denda" value="{{ $pengembalian->denda }}" class="w-full pl-12 pr-5 py-3 bg-white border-2 border-red-100 focus:border-red-200 rounded-2xl font-black text-gray-700 outline-none" required>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label for="catatan" class="text-xs font-black text-gray-500 uppercase tracking-wider ml-2">Catatan Kerusakan / Keterangan</label>
                                <textarea name="catatan" id="catatan" rows="3" class="w-full px-6 py-4 bg-[#F8FAFC] border-2 border-transparent focus:border-[#BFECFF] focus:bg-white rounded-2xl font-bold text-gray-700 outline-none placeholder:text-gray-300" placeholder="Tuliskan detail jika ada kerusakan atau alasan denda...">{{ $pengembalian->catatan }}</textarea>
                            </div>

                            <div class="flex gap-4 pt-4">
                                <a href="{{ route('admin.pengembalian.index') }}" class="flex-1 py-4 bg-white border-2 border-gray-100 text-gray-400 text-center rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-gray-50 transition-all">
                                    Batal
                                </a>
                                <button type="submit" class="flex-[2] py-4 bg-[#CDC1FF] text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-[#CDC1FF]/40 hover:scale-[1.02] active:scale-[0.98] transition-all">
                                    Update Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>