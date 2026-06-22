<x-guest-layout>
    <div class="space-y-2 mb-6 text-center">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Lupa Kata Sandi?</h2>
        <p class="text-xs text-gray-500 dark:text-gray-400">Masukkan email Anda dan kami akan mengirimkan tautan reset kata sandi</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Alamat Email</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm placeholder-gray-400" placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <button type="submit" class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-sm font-semibold rounded-xl text-white bg-[#099885] hover:bg-[#077a6b] transition-transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-[#099885] shadow-lg shadow-teal-500/10">
                Kirim Link Reset Sandi
            </button>
        </div>

        <!-- Back Link -->
        <div class="text-center pt-2">
            <p class="text-xs text-gray-500">
                <a href="{{ route('login') }}" class="font-semibold text-[#099885] hover:underline">Kembali ke halaman masuk</a>
            </p>
        </div>
    </form>
</x-guest-layout>
