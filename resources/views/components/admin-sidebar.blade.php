<aside class="w-64 bg-gray-800 dark:bg-gray-900 text-white min-h-screen">
    <div class="p-6">
        <h2 class="text-lg font-bold mb-8">{{ __('Admin Menu') }}</h2>
        
        <nav class="space-y-2">
            <!-- User -->
            <a href="{{ route('admin.users.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition @if(request()->routeIs('admin.users.*')) bg-blue-600 @else hover:bg-gray-700 @endif">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>{{ __('User') }}</span>
            </a>

            <!-- Alat -->
            <a href="{{ route('admin.tools.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition @if(request()->routeIs('admin.tools.*')) bg-blue-600 @else hover:bg-gray-700 @endif">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                </svg>
                <span>{{ __('Alat') }}</span>
            </a>

            <!-- Kategori -->
            <a href="{{ route('admin.categories.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition @if(request()->routeIs('admin.categories.*')) bg-blue-600 @else hover:bg-gray-700 @endif">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                </svg>
                <span>{{ __('Kategori') }}</span>
            </a>

            <!-- Peminjaman -->
            <a href="{{ route('admin.peminjaman.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition @if(request()->routeIs('admin.peminjaman.*')) bg-blue-600 @else hover:bg-gray-700 @endif">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ __('Peminjaman') }}</span>
            </a>

            <!-- Pengembalian -->
            <a href="{{ route('admin.pengembalian.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition @if(request()->routeIs('admin.pengembalian.*')) bg-blue-600 @else hover:bg-gray-700 @endif">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ __('Pengembalian') }}</span>
            </a>
        </nav>
    </div>
</aside>
