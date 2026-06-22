<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pendaftaran Magang 2026') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="p-8 md:p-10 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Formulir Pendaftaran Magang</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Silakan isi data diri Anda dan anggota kelompok (jika ada), instansi tempat magang, rencana aplikasi yang akan dikembangkan, serta durasi pelaksanaan magang.
                    </p>
                </div>

                <form action="{{ route('magang.store') }}" method="POST" class="p-8 md:p-10 space-y-8">
                    @csrf

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="bg-rose-50 dark:bg-rose-950 border-l-4 border-rose-500 p-4 rounded-r-lg shadow-sm">
                            <div class="flex">
                                <svg class="h-6 w-6 text-rose-500 mr-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <div>
                                    <span class="text-sm font-semibold text-rose-800 dark:text-rose-200">Mohon perbaiki kesalahan berikut:</span>
                                    <ul class="list-disc list-inside text-xs text-rose-700 dark:text-rose-300 mt-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Section 1: Data Anggota 1 (Ketua / Mandiri) -->
                    <div class="space-y-4">
                        <h4 class="text-sm font-bold text-gray-400 uppercase tracking-wider">Anggota Utama (1)</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="nim_anggota_1" class="block text-sm font-medium text-gray-700 dark:text-gray-300">NIM Anggota 1 <span class="text-rose-500">*</span></label>
                                <input type="text" name="nim_anggota_1" id="nim_anggota_1" value="{{ old('nim_anggota_1') }}" required placeholder="Contoh: 2209106001" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                            </div>

                            <div>
                                <label for="nama_anggota_1" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap Anggota 1 <span class="text-rose-500">*</span></label>
                                <input type="text" name="nama_anggota_1" id="nama_anggota_1" value="{{ old('nama_anggota_1') }}" required placeholder="Contoh: Budi Santoso" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Data Anggota 2 (Opsional / Pasangan) -->
                    <div class="space-y-4 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <h4 class="text-sm font-bold text-gray-400 uppercase tracking-wider">Anggota Kedua (2) <span class="text-xs font-normal text-gray-400">(Opsional jika magang mandiri)</span></h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="nim_anggota_2" class="block text-sm font-medium text-gray-700 dark:text-gray-300">NIM Anggota 2</label>
                                <input type="text" name="nim_anggota_2" id="nim_anggota_2" value="{{ old('nim_anggota_2') }}" placeholder="Contoh: 2209106002" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                            </div>

                            <div>
                                <label for="nama_anggota_2" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap Anggota 2</label>
                                <input type="text" name="nama_anggota_2" id="nama_anggota_2" value="{{ old('nama_anggota_2') }}" placeholder="Contoh: Siti Aminah" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Instansi & Lokasi -->
                    <div class="space-y-4 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <h4 class="text-sm font-bold text-gray-400 uppercase tracking-wider">Instansi & Lokasi Magang</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="md:col-span-3">
                                <label for="instansi" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Instansi <span class="text-rose-500">*</span></label>
                                <input type="text" name="instansi" id="instansi" value="{{ old('instansi') }}" required placeholder="Contoh: Dinas Komunikasi dan Informatika Provinsi" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                            </div>

                            <div class="md:col-span-1">
                                <label for="kecamatan" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kecamatan <span class="text-rose-500">*</span></label>
                                <input type="text" name="kecamatan" id="kecamatan" value="{{ old('kecamatan') }}" required placeholder="Contoh: Samarinda Ulu" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                            </div>

                            <div class="md:col-span-2">
                                <label for="kabupaten_kota" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kabupaten / Kota <span class="text-rose-500">*</span></label>
                                <input type="text" name="kabupaten_kota" id="kabupaten_kota" value="{{ old('kabupaten_kota') }}" required placeholder="Contoh: Kota Samarinda" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Rencana Aplikasi & Durasi -->
                    <div class="space-y-4 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <h4 class="text-sm font-bold text-gray-400 uppercase tracking-wider">Detail Program & Durasi</h4>
                        
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="rencana_aplikasi" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Rencana Aplikasi Yang Dibuat <span class="text-rose-500">*</span></label>
                                <textarea name="rencana_aplikasi" id="rencana_aplikasi" rows="4" required placeholder="Jelaskan secara singkat rencana aplikasi atau program kerja yang akan Anda kembangkan di instansi tersebut..." class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">{{ old('rencana_aplikasi') }}</textarea>
                            </div>

                            <div>
                                <label for="durasi" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Durasi Magang <span class="text-rose-500">*</span></label>
                                <select name="durasi" id="durasi" required class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                                    <option value="" disabled selected>Pilih durasi magang</option>
                                    <option value="1.5 Bulan" {{ old('durasi') === '1.5 Bulan' ? 'selected' : '' }}>1.5 Bulan (Riset singkat)</option>
                                    <option value="4 Bulan" {{ old('durasi') === '4 Bulan' ? 'selected' : '' }}>4 Bulan (Penuh)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Action buttons -->
                    <div class="pt-6 border-t border-gray-100 dark:border-gray-700 flex items-center justify-end space-x-3">
                        <a href="{{ route('magang.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-6 py-2 border border-transparent rounded-lg text-sm font-semibold text-white bg-[#099885] hover:bg-[#077a6b] transition-colors shadow-sm">
                            Simpan Pendaftaran
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
