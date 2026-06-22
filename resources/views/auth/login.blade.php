<x-guest-layout>
    <div class="space-y-2 mb-6 text-center">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Selamat Datang Kembali</h2>
        <p class="text-xs text-gray-500 dark:text-gray-400">Silakan masukkan email dan password untuk masuk ke akun Anda</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Alamat Email</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm placeholder-gray-400" placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center">
                <label for="password" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-[#099885] hover:underline" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm placeholder-gray-400" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 dark:border-gray-700 text-[#099885] shadow-sm focus:ring-[#099885] dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-xs text-gray-600 dark:text-gray-400">Ingat saya</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit" class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-sm font-semibold rounded-xl text-white bg-[#099885] hover:bg-[#077a6b] transition-transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-[#099885] shadow-lg shadow-teal-500/10">
                Masuk ke Aplikasi
            </button>
        </div>

        <!-- Register Link -->
        @if (Route::has('register'))
            <div class="text-center pt-2">
                <p class="text-xs text-gray-500">
                    Belum memiliki akun mahasiswa? 
                    <a href="{{ route('register') }}" class="font-semibold text-[#099885] hover:underline">Daftar Sekarang</a>
                </p>
            </div>
        @endif
    </form>
</x-guest-layout>
