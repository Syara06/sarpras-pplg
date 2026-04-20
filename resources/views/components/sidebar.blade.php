<!-- Sidebar -->
<aside class="w-64 bg-gradient-to-b from-blue-500 to-blue-600 text-white min-h-screen fixed z-50">
    <div class="p-8">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold mb-1">SIMSAR PPLG</h2>
            <h3 class="text-sm font-normal text-blue-100">Admin</h3>
        </div>

        <!-- Navigation Menu -->
        <nav class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition font-medium {{ request()->routeIs('admin.dashboard') ? 'text-white bg-blue-600 hover:bg-blue-700' : 'text-blue-100 hover:bg-blue-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 0V5a1 1 0 011-1h2a1 1 0 011 1v4m0 0V5a1 1 0 011-1h2a1 1 0 011 1v4"></path>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.users.index') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.users.*') ? 'text-white bg-blue-600 hover:bg-blue-700' : 'text-blue-100 hover:bg-blue-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>User</span>
            </a>

             <a href="{{ route('admin.categories.index') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.categories.*') ? 'text-white bg-blue-600 hover:bg-blue-700' : 'text-blue-100 hover:bg-blue-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                </svg>
                <span>Kategori</span>
            </a>

            <a href="{{ route('admin.tools.index') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.tools.*') ? 'text-white bg-blue-600 hover:bg-blue-700' : 'text-blue-100 hover:bg-blue-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                </svg>
                <span>Alat</span>
            </a>

            <a href="{{ route('admin.peminjaman.index') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.peminjaman.*') ? 'text-white bg-blue-600 hover:bg-blue-700' : 'text-blue-100 hover:bg-blue-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Peminjaman</span>
            </a>

            <a href="{{ route('admin.pengembalian.index') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.pengembalian.*') ? 'text-white bg-blue-600 hover:bg-blue-700' : 'text-blue-100 hover:bg-blue-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Pengembalian</span>
            </a>

            <a href="{{ route('admin.log-activities') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.log-activities') ? 'text-white bg-blue-600 hover:bg-blue-700' : 'text-blue-100 hover:bg-blue-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span>Log Aktivitas</span>
            </a>
        </nav>

        <!-- Divider -->
        <div class="my-6 border-t border-blue-400"></div>

        <!-- Logout dengan SweetAlert -->
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
        
        <button type="button" onclick="confirmLogout()" class="w-full flex items-center px-4 py-3 text-blue-100 hover:bg-red-500 rounded-lg transition">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            <span>Logout</span>
        </button>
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
            confirmButtonColor: '#FF3737',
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