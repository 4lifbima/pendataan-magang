<section class="space-y-6">
    <header>
        <h2 class="text-xl font-bold text-gray-900 dark:text-white tracking-tight">
            {{ __('Informasi Profil') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            {{ __('Perbarui informasi profil akun dan alamat email Anda.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Name Input -->
        <div>
            <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-wider">{{ __('Nama Lengkap') }}</label>
            <input id="name" name="name" type="text" class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-750 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            <x-input-error class="mt-2 text-xs" :messages="$errors->get('name')" />
        </div>

        <!-- Email Input -->
        <div>
            <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wider">{{ __('Alamat Email') }}</label>
            <input id="email" name="email" type="email" class="mt-1.5 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-750 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            <x-input-error class="mt-2 text-xs" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3">
                    <p class="text-xs text-gray-700 dark:text-gray-300 bg-amber-50 dark:bg-amber-950/20 p-3 rounded-lg border border-amber-100 dark:border-amber-900/40">
                        {{ __('Alamat email Anda belum diverifikasi.') }}
                        <button form="send-verification" class="ml-1 underline text-xs text-amber-800 dark:text-amber-400 hover:text-amber-900 dark:hover:text-amber-300 font-semibold focus:outline-none">
                            {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-bold text-xs text-emerald-600 dark:text-emerald-400">
                            {{ __('Tautan verifikasi baru telah dikirim ke alamat email Anda.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Submit Button & Saved Status -->
        <div class="flex items-center gap-4">
            <button type="submit" class="inline-flex justify-center items-center px-5 py-2.5 border border-transparent text-sm font-bold rounded-xl text-white bg-[#099885] hover:bg-[#077a6b] focus:outline-none focus:ring-2 focus:ring-[#099885] transition-all hover:shadow-lg shadow-teal-500/10">
                {{ __('Simpan Perubahan') }}
            </button>

            @if (session('status') === 'profile-updated')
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
                    {{ __('Berhasil disimpan.') }}
                </p>
            @endif
        </div>
    </form>
</section>
