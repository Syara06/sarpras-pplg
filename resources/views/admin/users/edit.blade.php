<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F7FF] min-h-screen font-sans antialiased">
    <div class="flex h-screen">
        @include('components.sidebar')

        <main class="ml-64 flex-1 overflow-auto">
            <!-- Header yang lebih bersih -->
            <div class="bg-white border-b border-gray-100">
                <div class="px-10 py-8 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">Manajemen <span class="text-[#CDC1FF]">User</span></h1>
                        <p class="text-xs text-slate-400 mt-1 uppercase tracking-widest font-semibold">Dashboard / Edit User</p>
                    </div>
                    <div class="flex items-center gap-4 bg-[#F8F7FF] px-4 py-2 rounded-2xl border border-gray-100">
                        <div class="text-right">
                            <p class="text-[10px] font-bold text-slate-400 uppercase leading-none mb-1">Admin</p>
                            <p class="text-sm font-bold text-slate-700">{{ Auth::user()->name }}</p>
                        </div>
                        <div class="w-10 h-10 bg-[#CDC1FF] rounded-xl flex items-center justify-center shadow-sm text-white font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-10 flex justify-center">
                <!-- Card Utama yang Lebih Rapi -->
                <div class="w-full max-w-6xl bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                    
                    <!-- Header Form Minimalis -->
                    <div class="px-10 pt-10 pb-6 flex items-center gap-5">
                        <div class="w-12 h-12 bg-[#F8F7FF] rounded-2xl flex items-center justify-center text-[#CDC1FF]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-slate-800">Edit Pengguna</h2>
                            <p class="text-slate-400 text-xs">Ubah nama pengguna dan role</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="px-10 pb-10 space-y-8">
                        @csrf
                        @method('PUT')

                        <!-- Grid Input Data Utama -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label for="name" class="block text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Nama Pengguna</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                    class="w-full px-5 py-3.5 bg-[#F8F7FF] border border-transparent rounded-2xl focus:bg-white focus:border-[#CDC1FF] focus:ring-0 transition-all font-semibold text-slate-700"
                                    placeholder="Nama pengguna">
                                @error('name') <p class="text-red-400 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="role" class="block text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Role</label>
                                <select name="role" id="role" required
                                    class="w-full px-5 py-3.5 bg-[#F8F7FF] border border-transparent rounded-2xl focus:bg-white focus:border-[#CDC1FF] focus:ring-0 transition-all font-semibold text-slate-700">
                                    <option value="">-- Pilih Role --</option>
                                    <option value="admin" @selected(old('role', $user->role) == 'admin')>Admin</option>
                                    <option value="petugas" @selected(old('role', $user->role) == 'petugas')>Petugas</option>
                                    <option value="peminjam" @selected(old('role', $user->role) == 'peminjam')>Peminjam</option>
                                </select>
                                @error('role') <p class="text-red-400 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Tombol Aksi yang Proporsional -->
                        <div class="flex items-center gap-4 pt-6 border-t border-gray-50">
                            <a href="{{ route('admin.users.index') }}" class="flex-1 py-4 text-slate-400 text-center rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-gray-50 transition-all">
                                Batal
                            </a>
                            <button type="submit" class="flex-[1.5] py-4 bg-[#CDC1FF] text-white rounded-2xl font-bold text-xs uppercase tracking-widest shadow-lg shadow-[#CDC1FF]/20 hover:bg-[#b8abff] transition-all">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>