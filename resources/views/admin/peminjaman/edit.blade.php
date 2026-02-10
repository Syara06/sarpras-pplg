<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman - {{ config('app.name') }}</title>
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
                        <h1 class="text-3xl font-bold text-gray-900">Edit Peminjaman</h1>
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
                <!-- Form Card -->
                <div class="max-w-2xl bg-white rounded-lg shadow-sm">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
                        <h2 class="text-xl font-bold text-white">Form Edit Peminjaman</h2>
                    </div>

                    <form action="{{ route('admin.peminjaman.update', $peminjaman) }}" method="POST" class="p-8 space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Peminjam -->
                        <div>
                            <label for="id_user" class="block text-sm font-semibold text-gray-700 mb-2">Peminjam <span class="text-red-500">*</span></label>
                            <select name="id_user" id="id_user" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('id_user') border-red-500 @enderror" required>
                                <option value="">Pilih Peminjam</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ ($peminjaman->id_user == $user->id) ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('id_user')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Alat -->
                        <div>
                            <label for="id_alat" class="block text-sm font-semibold text-gray-700 mb-2">Alat <span class="text-red-500">*</span></label>
                            <select name="id_alat" id="id_alat" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('id_alat') border-red-500 @enderror" required>
                                <option value="">Pilih Alat</option>
                                @foreach($alats as $alat)
                                    <option value="{{ $alat->id }}" {{ ($peminjaman->id_alat == $alat->id) ? 'selected' : '' }}>{{ $alat->name }}</option>
                                @endforeach
                            </select>
                            @error('id_alat')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tgl Pinjam -->
                        <div>
                            <label for="tgl_pinjam" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Pinjam <span class="text-red-500">*</span></label>
                            <input type="date" name="tgl_pinjam" id="tgl_pinjam" value="{{ $peminjaman->tgl_pinjam->format('Y-m-d') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('tgl_pinjam') border-red-500 @enderror" required>
                            @error('tgl_pinjam')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tgl Kembali Direncanakan -->
                        <div>
                            <label for="tgl_kembali_direncanakan" class="block text-sm font-semibold text-gray-700 mb-2">Tgl Kembali Direncanakan <span class="text-red-500">*</span></label>
                            <input type="date" name="tgl_kembali_direncanakan" id="tgl_kembali_direncanakan" value="{{ $peminjaman->tgl_kembali_direncanakan->format('Y-m-d') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('tgl_kembali_direncanakan') border-red-500 @enderror" required>
                            @error('tgl_kembali_direncanakan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status Peminjaman -->
                        <div>
                            <label for="status_peminjaman" class="block text-sm font-semibold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                            <select name="status_peminjaman" id="status_peminjaman" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('status_peminjaman') border-red-500 @enderror" required>
                                <option value="pending" {{ ($peminjaman->status_peminjaman == 'pending') ? 'selected' : '' }}>Pending</option>
                                <option value="active" {{ ($peminjaman->status_peminjaman == 'active') ? 'selected' : '' }}>Active</option>
                                <option value="overdue" {{ ($peminjaman->status_peminjaman == 'overdue') ? 'selected' : '' }}>Overdue</option>
                                <option value="returned" {{ ($peminjaman->status_peminjaman == 'returned') ? 'selected' : '' }}>Returned</option>
                            </select>
                            @error('status_peminjaman')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3 pt-4">
                            <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                                Update
                            </button>
                            <a href="{{ route('admin.peminjaman.index') }}" class="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition font-medium text-center">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
