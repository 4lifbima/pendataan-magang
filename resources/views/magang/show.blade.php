<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detail Pendataan Magang') }}
            </h2>
            <a href="{{ route('magang.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Flash notifications -->
            @if (session('success'))
                <div class="bg-emerald-50 dark:bg-emerald-950 border-l-4 border-[#099885] p-4 rounded-r-lg shadow-sm">
                    <div class="flex items-center">
                        <svg class="h-6 w-6 text-[#099885] mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-medium text-emerald-800 dark:text-emerald-200">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-rose-50 dark:bg-rose-950 border-l-4 border-rose-500 p-4 rounded-r-lg shadow-sm">
                    <div class="flex">
                        <svg class="h-6 w-6 text-rose-500 mr-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div>
                            <span class="text-sm font-medium text-rose-800 dark:text-rose-200">Ada kesalahan:</span>
                            <ul class="list-disc list-inside text-xs text-rose-700 dark:text-rose-300 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Detail Card -->
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-8 md:p-10 border-b border-gray-100 dark:border-gray-700 bg-gradient-to-r from-teal-500/5 to-indigo-500/5 dark:from-teal-950/10 dark:to-indigo-950/10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold text-[#099885] uppercase tracking-wider">Instansi Tempat Magang</span>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-0.5">{{ $magang->instansi }}</h3>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-teal-50 dark:bg-teal-900/40 text-[#099885]">
                            {{ $magang->durasi }}
                        </span>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $magang->is_verified ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' }}">
                            {{ $magang->is_verified ? 'Verified' : 'Pending Verifikasi' }}
                        </span>
                    </div>
                </div>

                <div class="p-8 md:p-10 space-y-8">
                    <!-- Grid: Members -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="bg-gray-50 dark:bg-gray-700/30 p-5 rounded-xl border border-gray-100 dark:border-gray-700/50">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Anggota Kelompok 1</span>
                            <div class="mt-2">
                                <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $magang->nama_anggota_1 }}</p>
                                <p class="text-sm font-semibold text-[#099885] font-mono mt-0.5">{{ $magang->nim_anggota_1 }}</p>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700/30 p-5 rounded-xl border border-gray-100 dark:border-gray-700/50">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Anggota Kelompok 2</span>
                            <div class="mt-2">
                                @if ($magang->nim_anggota_2)
                                    <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $magang->nama_anggota_2 }}</p>
                                    <p class="text-sm font-semibold text-[#099885] font-mono mt-0.5">{{ $magang->nim_anggota_2 }}</p>
                                @else
                                    <p class="text-sm text-gray-400 dark:text-gray-500 italic mt-1">Tidak Ada (Magang Mandiri)</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Grid: Location & App description -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Kecamatan</span>
                            <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">{{ $magang->kecamatan }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Kabupaten / Kota</span>
                            <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">{{ $magang->kabupaten_kota }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Status Rencana Lokasi</span>
                            <div class="flex items-center space-x-1.5 mt-1">
                                <span class="inline-block w-2.5 h-2.5 rounded-full {{ $magang->status_lokasi === 'Fix' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                <span class="text-base font-semibold text-gray-900 dark:text-white">{{ $magang->status_lokasi }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Rencana Aplikasi</span>
                        <div class="bg-gray-50 dark:bg-gray-700/30 p-5 rounded-xl border border-gray-100 dark:border-gray-700/50 text-sm text-gray-800 dark:text-gray-200 whitespace-pre-line leading-relaxed">
                            {{ $magang->rencana_aplikasi }}
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100 dark:border-gray-700 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="text-xs text-gray-400">
                            <p>Dibuat pada: {{ $magang->created_at->isoFormat('D MMMM YYYY, HH:mm') }} WIB</p>
                            <p>Pembaruan terakhir: {{ $magang->updated_at->isoFormat('D MMMM YYYY, HH:mm') }} WIB</p>
                        </div>

                        <div class="flex space-x-2">
                            <!-- Verify (Admin only) -->
                            @if (Auth::user()->isAdmin() && !$magang->is_verified)
                                <form action="{{ route('magang.verify', $magang->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg text-sm font-semibold text-white bg-[#099885] hover:bg-[#077a6b] transition-colors shadow-sm">
                                        Verifikasi & Tetapkan Lokasi (Fix)
                                    </button>
                                </form>
                            @endif

                            <!-- Edit (Admin or Owner before deadline/unverified) -->
                            @if (Auth::user()->isAdmin() || (Auth::id() === $magang->user_id && !$magang->is_verified && now()->lessThanOrEqualTo('2026-07-01')))
                                <a href="{{ route('magang.edit', $magang->id) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg text-sm font-semibold text-white bg-amber-500 hover:bg-amber-600 transition-colors shadow-sm">
                                    Ubah Seluruh Data
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inline Location update form for Students -->
            @if (Auth::id() === $magang->user_id && !$magang->is_verified && now()->lessThanOrEqualTo('2026-07-01'))
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700 p-8 md:p-10 space-y-4">
                    <h4 class="font-bold text-gray-800 dark:text-white text-md">Pembaruan Cepat Lokasi</h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Mahasiswa diizinkan untuk mengubah lokasi sebelum tanggal <strong>1 Juli 2026</strong>. Masukkan lokasi kecamatan dan kabupaten/kota yang baru di bawah.
                    </p>
                    
                    <form action="{{ route('magang.update-lokasi', $magang->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                        @csrf
                        <div>
                            <label for="kecamatan" class="block text-xs font-semibold text-gray-500 uppercase">Kecamatan</label>
                            <input type="text" name="kecamatan" id="kecamatan" value="{{ old('kecamatan', $magang->kecamatan) }}" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                        </div>

                        <div>
                            <label for="kabupaten_kota" class="block text-xs font-semibold text-gray-500 uppercase">Kabupaten / Kota</label>
                            <input type="text" name="kabupaten_kota" id="kabupaten_kota" value="{{ old('kabupaten_kota', $magang->kabupaten_kota) }}" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                        </div>

                        <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-semibold rounded-lg text-white bg-[#099885] hover:bg-[#077a6b] transition-colors h-[42px]">
                            Simpan Lokasi
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
