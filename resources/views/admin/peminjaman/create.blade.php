<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman - {{ config('app.name') }}</title>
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
                        <h1 class="text-3xl font-bold text-gray-900">Form<span class="text-[#65C18C]"> Tambah Peminjaman</span></h1>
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
                <!-- Form Card -->
                <div class="max-w-2xl bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    <!-- Header Form Gradasi -->
                    <div class="bg-gradient-to-r from-[#B7B1F2] to-[#FDB7EA] px-8 py-6">
                        <h2 class="text-xl font-bold text-white">Isi Form di Bawah Ini</h2>
                    </div>

                    <form action="{{ route('admin.peminjaman.store') }}" method="POST" class="p-8 space-y-6">
                        @csrf

                        <!-- Peminjam -->
                        <div>
                            <label for="id_user" class="block text-sm font-semibold text-gray-700 mb-2">Peminjam <span class="text-red-400">*</span></label>
                            <select name="id_user" id="id_user" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] bg-white @error('id_user') border-red-400 @enderror" required>
                                <option value="">Pilih Peminjam</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('id_user') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('id_user')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Alat -->
                        <div>
                            <label for="id_alat" class="block text-sm font-semibold text-gray-700 mb-2">Alat yang Dipinjam <span class="text-red-400">*</span></label>
                            <select name="id_alat" id="id_alat" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] bg-white @error('id_alat') border-red-400 @enderror" required>
                                <option value="">Pilih Alat</option>
                                @foreach($alats as $alat)
                                    <option value="{{ $alat->id }}" {{ old('id_alat') == $alat->id ? 'selected' : '' }}>{{ $alat->name }} ({{ $alat->code }})</option>
                                @endforeach
                            </select>
                            @error('id_alat')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Grid Tanggal -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Tanggal Pinjam -->
                            <div>
                                <label for="tgl_pinjam" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Pinjam <span class="text-red-400">*</span></label>
                                <input type="date" name="tgl_pinjam" id="tgl_pinjam" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] @error('tgl_pinjam') border-red-400 @enderror" required>
                                @error('tgl_pinjam')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Estimasi Kembali -->
                            <div>
                                <label for="tgl_kembali_direncanakan" class="block text-sm font-semibold text-gray-700 mb-2">Estimasi Kembali <span class="text-red-400">*</span></label>
                                <input type="date" name="tgl_kembali_direncanakan" id="tgl_kembali_direncanakan" value="{{ old('tgl_kembali_direncanakan') }}" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#CDC1FF] @error('tgl_kembali_direncanakan') border-red-400 @enderror" required>
                                @error('tgl_kembali_direncanakan')
                                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-4 pt-6 border-t border-gray-100">
                            <a href="{{ route('admin.peminjaman.index') }}" class="px-6 py-2 border border-gray-300 text-gray-500 rounded-lg hover:bg-gray-50 transition font-medium">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2 bg-[#D78FEE] text-white rounded-lg hover:bg-[#9B5DE0] transition font-bold shadow-sm">
                                Simpan Peminjaman
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>