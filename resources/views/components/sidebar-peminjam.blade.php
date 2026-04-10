<!-- Sidebar -->
<aside class="w-64 bg-gradient-to-b from-blue-500 to-blue-600 text-white min-h-screen fixed z-50">
    <div class="p-8">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold mb-1">PEMINJAM</h2>
            <h3 class="text-sm font-normal text-blue-100">Management System</h3>
        </div>

        <!-- Navigation Menu -->
        <nav class="space-y-1">
            <a href="{{ route('peminjam.dashboard') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition font-medium {{ request()->routeIs('peminjam.dashboard') ? 'text-white bg-blue-600 hover:bg-blue-700' : 'text-blue-100 hover:bg-blue-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 0V5a1 1 0 011-1h2a1 1 0 011 1v4m0 0V5a1 1 0 011-1h2a1 1 0 011 1v4"></path>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('peminjam.katalog') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('peminjam.katalog') ? 'text-white bg-blue-600 hover:bg-blue-700' : 'text-blue-100 hover:bg-blue-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                </svg>
                <span>Katalog</span>
            </a>

            <a href="{{ route('peminjam.riwayat-peminjaman') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('peminjam.riwayat-peminjaman') ? 'text-white bg-blue-600 hover:bg-blue-700' : 'text-blue-100 hover:bg-blue-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Riwayat Peminjaman</span>
            </a>

            <a href="{{ route('peminjam.riwayat-pengembalian') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('peminjam.riwayat-pengembalian') ? 'text-white bg-blue-600 hover:bg-blue-700' : 'text-blue-100 hover:bg-blue-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Riwayat Pengembalian</span>
            </a>
        </nav>

        <!-- Divider -->
        <div class="my-6 border-t border-blue-400"></div>

        <!-- Profile and Logout dengan SweetAlert -->
        <div class="px-4 pb-8">
            <a href="{{ route('profile.edit') }}"
                class="flex items-center px-4 py-3 rounded-lg transition font-medium text-blue-100 hover:bg-blue-400 mb-2">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Profile
            </a>

            <!-- Form logout tersembunyi -->
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>

            <!-- Tombol logout dengan SweetAlert -->
            <button type="button" onclick="confirmLogout()" 
                class="flex items-center w-full px-4 py-3 rounded-lg transition font-medium text-blue-100 hover:bg-red-500 hover:text-white">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                Logout
            </button>
        </div>
    </div>
</aside>

<!-- SweetAlert Script untuk Logout -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmLogout() {
    // Cek apakah SweetAlert2 tersedia
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Yakin ingin logout?',
            text: "Anda akan keluar dari sistem!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Logout!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        });
    } else {
        // Fallback ke confirm bawaan jika SweetAlert belum dimuat
        if (confirm('Yakin ingin logout? Anda akan keluar dari sistem!')) {
            document.getElementById('logout-form').submit();
        }
    }
}
</script>