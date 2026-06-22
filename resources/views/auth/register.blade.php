<x-guest-layout>
    <div class="space-y-2 mb-6 text-center">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Pendaftaran Akun Mahasiswa</h2>
        <p class="text-xs text-gray-500 dark:text-gray-400">Buat akun untuk mulai mengisi data pendaftaran magang kelompok Anda</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Lengkap</label>
            <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm placeholder-gray-400" placeholder="Contoh: Ahmad Rian">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Alamat Email</label>
            <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm placeholder-gray-400" placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm placeholder-gray-400" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm placeholder-gray-400" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit" class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-sm font-semibold rounded-xl text-white bg-[#099885] hover:bg-[#077a6b] transition-transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-[#099885] shadow-lg shadow-teal-500/10">
                Daftar Akun
            </button>
        </div>

        <!-- Login Link -->
        <div class="text-center pt-2">
            <p class="text-xs text-gray-500">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="font-semibold text-[#099885] hover:underline">Masuk di sini</a>
            </p>
        </div>
    </form>
</x-guest-layout>
