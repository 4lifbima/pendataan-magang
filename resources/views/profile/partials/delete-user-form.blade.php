<section class="space-y-6">
    <header>
        <h2 class="text-xl font-bold text-gray-900 dark:text-white tracking-tight">
            {{ __('Hapus Akun') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            {{ __('Setelah akun Anda dihapus, semua sumber daya dan data yang terkait akan dihapus secara permanen. Unduh data penting terlebih dahulu sebelum melakukan tindakan ini.') }}
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex justify-center items-center px-5 py-2.5 border border-transparent text-sm font-bold rounded-xl text-white bg-rose-600 hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 transition-all hover:shadow-lg shadow-rose-500/10"
    >
        {{ __('Hapus Akun Permanen') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8 space-y-6 bg-white dark:bg-gray-800 rounded-2xl">
            @csrf
            @method('delete')

            <div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                    {{ __('Apakah Anda yakin ingin menghapus akun ini?') }}
                </h2>

                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('Tindakan ini tidak dapat dibatalkan. Masukkan kata sandi akun Anda untuk memverifikasi penghapusan permanen.') }}
                </p>
            </div>

            <div>
                <label for="password" class="sr-only">{{ __('Kata Sandi') }}</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="block w-full sm:w-3/4 rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-750 dark:text-white shadow-sm focus:border-rose-500 focus:ring-rose-500 sm:text-sm"
                    placeholder="{{ __('Masukkan Kata Sandi Anda') }}"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-xs" />
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100 dark:border-gray-700/50">
                <button 
                    type="button" 
                    x-on:click="$dispatch('close')"
                    class="px-5 py-2.5 text-sm font-bold text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-750 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl transition-colors border border-gray-200 dark:border-gray-700/60"
                >
                    {{ __('Batal') }}
                </button>

                <button 
                    type="submit" 
                    class="px-5 py-2.5 text-sm font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl transition-all shadow-md shadow-rose-500/10"
                >
                    {{ __('Ya, Hapus Akun') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
