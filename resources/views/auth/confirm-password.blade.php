<x-guest-layout>
    <div class="space-y-2 mb-6 text-center">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Konfirmasi Sandi Anda</h2>
        <p class="text-xs text-gray-500 dark:text-gray-400">Ini adalah halaman aman. Silakan konfirmasi kata sandi Anda sebelum melanjutkan.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm placeholder-gray-400" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <button type="submit" class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-sm font-semibold rounded-xl text-white bg-[#099885] hover:bg-[#077a6b] transition-transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-[#099885] shadow-lg shadow-teal-500/10">
                Konfirmasi
            </button>
        </div>
    </form>
</x-guest-layout>
