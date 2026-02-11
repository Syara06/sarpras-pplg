<!-- Sidebar -->
<aside class="w-64 bg-gradient-to-b from-purple-300 to-purple-400 text-white shadow-lg">
    <div class="p-6 border-b border-purple-500">
        <h1 class="text-2xl font-bold">Praukk Sarpras</h1>
        <p class="text-sm text-purple-100 mt-1">Peminjam</p>
    </div>

    <nav class="mt-6 px-4 space-y-2">
        <!-- Dashboard -->
        <a href="{{ route('peminjam.dashboard') }}" class="px-4 py-3 rounded-lg transition {{ request()->routeIs('peminjam.dashboard') ? 'bg-purple-500 text-white' : 'text-purple-100 hover:bg-purple-400 hover:text-white' }} flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 -3l7-4"></path>
            </svg>
            Dashboard
        </a>

        <!-- Riwayat Peminjaman -->
        <a href="{{ route('peminjam.riwayat-peminjaman') }}" class="px-4 py-3 rounded-lg transition {{ request()->routeIs('peminjam.riwayat-peminjaman') ? 'bg-purple-500 text-white' : 'text-purple-100 hover:bg-purple-400 hover:text-white' }} flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Riwayat Peminjaman
        </a>

        <!-- Riwayat Pengembalian -->
        <a href="{{ route('peminjam.riwayat-pengembalian') }}" class="px-4 py-3 rounded-lg transition {{ request()->routeIs('peminjam.riwayat-pengembalian') ? 'bg-purple-500 text-white' : 'text-purple-100 hover:bg-purple-400 hover:text-white' }} flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Riwayat Pengembalian
        </a>
    </nav>

    <!-- Divider -->
    <div class="border-t border-purple-500 my-4"></div>

    <!-- Profile and Logout -->
    <nav class="px-4 space-y-2 pb-6">
        <a href="{{ route('profile.edit') }}" class="px-4 py-3 rounded-lg transition text-purple-100 hover:bg-purple-400 hover:text-white flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Profile
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-4 py-3 rounded-lg transition text-purple-100 hover:bg-red-500 hover:text-white flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                Logout
            </button>
        </form>
    </nav>
</aside>
