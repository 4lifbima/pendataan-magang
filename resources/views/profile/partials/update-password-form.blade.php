<section class="space-y-6">
    <header>
        <h2 class="text-xl font-bold text-gray-900 dark:text-white tracking-tight">
            {{ __('Ubah Kata Sandi') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            {{ __('Pastikan akun Anda menggunakan kata sandi yang aman dan sulit ditebak.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div>
            <label for="update_password_current_password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider">{{ __('Kata Sandi Saat Ini') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-750 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-xs" />
        </div>

        <!-- New Password -->
        <div>
            <label for="update_password_password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider">{{ __('Kata Sandi Baru') }}</label>
            <input id="update_password_password" name="password" type="password" class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-750 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-xs" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-bold text-gray-500 uppercase tracking-wider">{{ __('Konfirmasi Kata Sandi Baru') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-750 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-xs" />
        </div>

        <!-- Submit Button & Saved Status -->
        <div class="flex items-center gap-4">
            <button type="submit" class="inline-flex justify-center items-center px-5 py-2.5 border border-transparent text-sm font-bold rounded-xl text-white bg-[#099885] hover:bg-[#077a6b] focus:outline-none focus:ring-2 focus:ring-[#099885] transition-all hover:shadow-lg shadow-teal-500/10">
                {{ __('Perbarui Sandi') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 flex items-center"
                >
                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ __('Sandi berhasil diperbarui.') }}
                </p>
            @endif
        </div>
    </form>
</section>
