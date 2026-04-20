<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-purple-50 via-blue-50 to-pink-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar Component -->
        @include('components.sidebar')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <!-- Top Bar -->
            <div class="bg-gradient-to-r from-purple-100 to-blue-100 border-b border-gray-200">
                <div class="px-8 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Manajemen Kategori</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-gray-600 font-medium">{{ Auth::user()->name }}</span>
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-purple-400 to-blue-400 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Alert Messages -->
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Header with Add Button -->
                <div class="mb-6 flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-900">Tabel Data Kategori</h2>
                    <a href="{{ route('admin.categories.create') }}"
                        class="px-6 py-2 bg-purple-400 text-white rounded-lg hover:bg-purple-500 transition font-medium flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        Tambah Kategori
                    </a>
                </div>

                <!-- Categories Table -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    @if ($categories->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-blue-100 border-b border-blue-200">
                                    <tr>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            No</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">
                                            Nama Kategori</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">
                                            Jumlah Alat</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($categories as $index => $category)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-8 py-4 text-sm text-gray-900 font-medium">
                                                {{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}
                                            </td>
                                            <td class="px-8 py-4 text-sm text-gray-900">{{ $category->name }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">
                                                <span
                                                    class="px-3 py-1 text-xs font-semibold text-purple-700 bg-purple-200 rounded-full">
                                                    {{ $category->tools()->count() }} alat
                                                </span>
                                            </td>
                                            <td class="px-8 py-4 text-sm">
                                                <div class="flex gap-3">
                                                    <a href="{{ route('admin.categories.show', $category->id) }}"
                                                        class="px-3 py-1 bg-blue-200 text-blue-700 rounded hover:bg-blue-300 transition text-xs font-semibold"
                                                        title="Lihat">
                                                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                                            </path>
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                            </path>
                                                        </svg>
                                                    </a>

                                                    <!-- Edit Button -->
                                                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                                                        class="px-3 py-1 bg-amber-100 text-amber-700 rounded hover:bg-amber-200 transition text-xs font-semibold"
                                                        title="Edit">
                                                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                            </path>
                                                        </svg>
                                                    </a>

                                                    <!-- Delete Button with SweetAlert -->
                                                    <form id="delete-form-{{ $category->id }}"
                                                        action="{{ route('admin.categories.destroy', $category->id) }}"
                                                        method="POST" style="display: none;">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                    
                                                    <button type="button"
                                                        onclick="confirmDeleteWithForm(document.getElementById('delete-form-{{ $category->id }}'), 'Apakah Anda yakin ingin menghapus kategori &quot;{{ $category->name }}&quot;?')"
                                                        class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 transition text-xs font-semibold"
                                                        title="Hapus">
                                                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3H4">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="px-8 py-4 border-t border-gray-200">
                            {{ $categories->links() }}
                        </div>
                    @else
                        <div class="px-8 py-16 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                </path>
                            </svg>
                            <p class="text-gray-600 text-sm mb-4">Tidak ada kategori ditemukan</p>
                            <a href="{{ route('admin.categories.create') }}"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition inline-block">
                                Tambah Kategori Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    @include('layouts.partials.alerts')
</body>

</html>
