<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail User - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8fafc] text-slate-900">
    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('components.sidebar')

        <main class="ml-64 flex-1 flex flex-col">
            <!-- Top Bar -->
            <header class="bg-white border-b border-slate-200 px-8 py-5 flex justify-between items-center">
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Detail Informasi User</h1>
                    <p class="text-xs text-slate-500">Manajemen Data Anggota</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-sm font-semibold text-slate-700">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-slate-400 uppercase tracking-wider">Administrator</p>
                    </div>
                    <div class="w-10 h-10 bg-slate-100 border border-slate-200 rounded-full flex items-center justify-center font-bold text-slate-600">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="p-8">
                <div class="max-w-4xl mx-auto">
                    <!-- Back Link -->
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-blue-600 mb-6 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali ke Daftar User
                    </a>

                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <!-- Profile Header -->
                        <div class="px-8 py-8 border-b border-slate-100 flex items-center gap-6">
                            <div class="w-20 h-20 bg-blue-50 border border-blue-100 rounded-2xl flex items-center justify-center shadow-sm">
                                <span class="text-3xl font-bold text-blue-600">{{ substr($user->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-slate-800">{{ $user->name }}</h2>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-1">
                                    User ID: #{{ $user->id }}
                                </span>
                            </div>
                            <div class="ml-auto">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition shadow-sm">
                                    <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    Edit Profil
                                </a>
                            </div>
                        </div>

                        <!-- Data Grid -->
                        <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Email -->
                            <div class="space-y-1">
                                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Alamat Email</p>
                                <p class="text-base font-medium text-slate-700">{{ $user->email }}</p>
                            </div>

                            <!-- Role -->
                            <div class="space-y-1">
                                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Hak Akses</p>
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                    <p class="text-base font-medium text-slate-700">{{ ucfirst($user->role) }}</p>
                                </div>
                            </div>

                            <!-- Date Created -->
                            <div class="space-y-1">
                                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Bergabung Pada</p>
                                <p class="text-base font-medium text-slate-700">{{ $user->created_at->format('d F Y') }}</p>
                            </div>

                            <!-- Last Updated -->
                            <div class="space-y-1">
                                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Pembaruan Terakhir</p>
                                <p class="text-base font-medium text-slate-700">{{ $user->updated_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <!-- Info Footer (Optional) -->
                        <div class="px-8 py-4 bg-slate-50 border-t border-slate-100">
                            <p class="text-xs text-slate-400 text-center italic text-center">Data ini hanya dapat diubah oleh administrator sistem.</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>