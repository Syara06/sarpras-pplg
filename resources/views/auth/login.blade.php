<x-guest-layout>

    <!-- Judul Form -->
    <div class="mb-8 text-center sm:text-left">
        <h2 class="text-2xl font-bold text-slate-800 dark:text-blue-900">Selamat Datang!</h2>
        <p class="text-slate-500 dark:text-white-400 text-sm">Silakan masuk untuk mengakses fitur pada web Sarpras.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-slate-700 dark:text-slate-300 font-semibold" />
            <x-text-input id="email" class="block mt-1 w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-slate-900" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <div class="flex justify-between items-center">
                <x-input-label for="password" :value="__('Kata Sandi')" class="text-slate-700 dark:text-slate-300 font-semibold" />
                @if (Route::has('password.request'))
                    <a class="text-xs text-blue-600 hover:text-blue-500 transition" href="{{ route('password.request') }}">
                        Lupa Kata Sandi?
                    </a>
                @endif
            </div>
            <x-text-input id="password" class="block mt-1 w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-slate-900"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- login -->
        <div class="flex items-center justify-between mt-8">
            <div class="text-sm text-slate-600 dark:text-slate-400">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="block font-bold text-blue-700 hover:text-blue-900 transition">
                    Daftar di Sini
                </a>
            </div>

            <!-- Tombol Login -->
<x-primary-button class="px-6 py-2 bg-blue-600 hover:bg-blue-700 transition duration-150 ease-in-out border-none shadow-none rounded-md">
    {{ __('Masuk') }}
</x-primary-button>
        </div>
    </form>
</x-guest-layout>
