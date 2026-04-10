<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F0F9FF]">
    <div class="flex h-screen">
        @include('components.sidebar')

        <main class="ml-64 flex-1 overflow-auto">
            <div class="bg-white border-b-2 border-[#BFECFF]">
                <div class="px-8 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-black text-blue-900 tracking-tight">Data <span class="text-[#CDC1FF]">Peminjaman</span></h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-blue-800 font-bold">{{ Auth::user()->name }}</span>
                        <div class="w-10 h-10 bg-[#BFECFF] rounded-xl flex items-center justify-center text-blue-900 font-black shadow-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <div class="max-w-3xl mx-auto">
                    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-blue-100/50 border border-[#BFECFF]/30 overflow-hidden">
                        
                        <div class="bg-gradient-to-r from-[#BFECFF] to-[#CDC1FF] px-10 py-8">
                            <h2 class="text-blue-900 text-xl font-black uppercase tracking-widest">Update Transaksi Pinjam</h2>
                            <p class="text-blue-800/70 text-xs font-bold mt-1 italic">* Pastikan ketersediaan stok alat sebelum menyetujui.</p>
                        </div>

                        <form action="{{ route('admin.peminjaman.update', $peminjaman) }}" method="POST" class="p-10 space-y-6">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="id_user" class="text-xs font-black text-gray-500 uppercase tracking-wider ml-2">Peminjam <span class="text-red-400">*</span></label>
                                    <select name="id_user" id="id_user" class="w-full px-5 py-3 bg-[#F8FAFC] border-2 border-transparent focus:border-[#BFECFF] focus:bg-white rounded-2xl transition-all font-bold text-gray-700 outline-none" required>
                                        <option value="">Pilih Peminjam</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ ($peminjaman->id_user == $user->id) ? 'selected' : '' }}>{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_user') <p class="text-red-500 text-[10px] font-bold mt-1 ml-2">{{ $message }}</p> @enderror
                                </div>

                                <div class="space-y-2">
                                    <label for="id_alat" class="text-xs font-black text-gray-500 uppercase tracking-wider ml-2">Alat Sarpras <span class="text-red-400">*</span></label>
                                    <select name="id_alat" id="id_alat" class="w-full px-5 py-3 bg-[#F8FAFC] border-2 border-transparent focus:border-[#BFECFF] focus:bg-white rounded-2xl transition-all font-bold text-gray-700 outline-none" required>
                                        <option value="">Pilih Alat</option>
                                        @foreach($alats as $alat)
                                            <option value="{{ $alat->id }}" {{ ($peminjaman->id_alat == $alat->id) ? 'selected' : '' }}>{{ $alat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_alat') <p class="text-red-500 text-[10px] font-bold mt-1 ml-2">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="tgl_pinjam" class="text-xs font-black text-gray-500 uppercase tracking-wider ml-2 text-blue-400">Tanggal Pinjam</label>
                                    <input type="date" name="tgl_pinjam" id="tgl_pinjam" value="{{ $peminjaman->tgl_pinjam->format('Y-m-d') }}" class="w-full px-5 py-3 bg-[#F8FAFC] border-2 border-[#BFECFF]/20 rounded-2xl font-bold text-gray-600 outline-none focus:ring-2 focus:ring-[#BFECFF]" required>
                                </div>

                                <div class="space-y-2">
                                    <label for="tgl_kembali_direncanakan" class="text-xs font-black text-gray-500 uppercase tracking-wider ml-2 text-pink-400">Deadline Kembali</label>
                                    <input type="date" name="tgl_kembali_direncanakan" id="tgl_kembali_direncanakan" value="{{ $peminjaman->tgl_kembali_direncanakan->format('Y-m-d') }}" class="w-full px-5 py-3 bg-[#F8FAFC] border-2 border-[#FFCCEA]/30 rounded-2xl font-bold text-gray-600 outline-none focus:ring-2 focus:ring-[#FFCCEA]" required>
                                </div>
                            </div>

                            <div class="bg-[#FFF6E3]/50 p-6 rounded-[2rem] border-2 border-[#FFF6E3]">
                                <label for="status_peminjaman" class="block text-xs font-black text-orange-400 uppercase tracking-widest mb-3 ml-2 text-center">Status Persetujuan Admin</label>
                                <select name="status_peminjaman" id="status_peminjaman" class="w-full px-6 py-4 bg-white border-2 border-orange-100 focus:border-orange-200 rounded-2xl transition-all font-black text-center text-gray-700 outline-none cursor-pointer" required>
                                    <option value="belum_disetujui" class="text-gray-400" {{ ($peminjaman->status_peminjaman == 'belum_disetujui') ? 'selected' : '' }}>🕒 Belum Disetujui</option>
                                    <option value="disetujui" class="text-green-500" {{ ($peminjaman->status_peminjaman == 'disetujui') ? 'selected' : '' }}>✅ Disetujui</option>
                                    <option value="overdue" class="text-red-500" {{ ($peminjaman->status_peminjaman == 'overdue') ? 'selected' : '' }}>❌ Overdue (Terlambat)</option>
                                    <option value="returned" class="text-blue-500" {{ ($peminjaman->status_peminjaman == 'returned') ? 'selected' : '' }}>📦 Returned (Selesai)</option>
                                </select>
                            </div>

                            <div class="flex gap-4 pt-6">
                                <a href="{{ route('admin.peminjaman.index') }}" class="flex-1 py-4 bg-white border-2 border-gray-100 text-gray-400 text-center rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-gray-50 transition-all">
                                    Batal
                                </a>
                                <button type="submit" class="flex-[2] py-4 bg-[#CDC1FF] text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-[#CDC1FF]/40 hover:scale-[1.02] active:scale-[0.98] transition-all">
                                    Simpan Perubahan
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