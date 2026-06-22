<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white tracking-tight">
                    {{ __('Data Pendaftaran Magang') }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">Daftar lengkap kelompok mahasiswa Teknik Informatika UNG 2026</p>
            </div>
            
            <div class="flex items-center space-x-3 shrink-0">
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('magang.export') }}" class="inline-flex items-center px-4 py-2.5 border border-gray-200 dark:border-gray-700 rounded-xl text-sm font-bold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors shadow-sm">
                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        Ekspor CSV
                    </a>
                @endif
                
                @if (!Auth::user()->isAdmin() && !Auth::user()->magang)
                    <a href="{{ route('magang.create') }}" class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-xl text-sm font-bold text-white bg-[#099885] hover:bg-[#077a6b] transition-transform hover:-translate-y-0.5 shadow-lg shadow-teal-500/10">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Daftar Magang Baru
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900 min-h-screen" 
         x-data="{
             searchQuery: '',
             durasiFilter: 'all',
             statusLokasiFilter: 'all',
             statusVerifikasiFilter: 'all',
             matches(row) {
                 const q = this.searchQuery.toLowerCase().trim();
                 const matchesSearch = q === '' || 
                     row.nama1.toLowerCase().includes(q) ||
                     row.nim1.toLowerCase().includes(q) ||
                     row.nama2.toLowerCase().includes(q) ||
                     row.nim2.toLowerCase().includes(q) ||
                     row.instansi.toLowerCase().includes(q) ||
                     row.rencana.toLowerCase().includes(q) ||
                     row.kabKota.toLowerCase().includes(q) ||
                     row.kecamatan.toLowerCase().includes(q);

                 const matchesDurasi = this.durasiFilter === 'all' || row.durasi === this.durasiFilter;
                 const matchesStatusLokasi = this.statusLokasiFilter === 'all' || row.statusLokasi === this.statusLokasiFilter;
                 const matchesStatusVerifikasi = this.statusVerifikasiFilter === 'all' || 
                     (this.statusVerifikasiFilter === 'verified' && row.isVerified) ||
                     (this.statusVerifikasiFilter === 'pending' && !row.isVerified);

                 return matchesSearch && matchesDurasi && matchesStatusLokasi && matchesStatusVerifikasi;
             }
         }">
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Notifications -->
            @if (session('success'))
                <div class="bg-emerald-50 dark:bg-emerald-950/30 border-l-4 border-[#099885] p-4 rounded-r-2xl shadow-sm">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-[#099885] mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0110.125 21a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0113.875 3c1.252 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                        </svg>
                        <span class="text-sm font-semibold text-emerald-800 dark:text-emerald-200">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-rose-50 dark:bg-rose-950/30 border-l-4 border-rose-500 p-4 rounded-r-2xl shadow-sm">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-rose-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span class="text-sm font-semibold text-rose-800 dark:text-rose-200">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <!-- Filter Panel -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 space-y-4">
                <div class="flex flex-col md:flex-row gap-4">
                    <!-- Search Input -->
                    <div class="flex-1 relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text" 
                               x-model="searchQuery" 
                               placeholder="Cari berdasarkan nama, NIM, instansi, rencana aplikasi, atau kota..." 
                               class="pl-10 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-750 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm placeholder-gray-400">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-gray-100 dark:border-gray-700/50">
                    <!-- Filter Durasi -->
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Durasi Program</label>
                        <select x-model="durasiFilter" class="block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-750 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                            <option value="all">Semua Durasi</option>
                            <option value="4 Bulan">4 Bulan (Penuh)</option>
                            <option value="1.5 Bulan">1.5 Bulan (Riset Singkat)</option>
                        </select>
                    </div>

                    <!-- Filter Status Lokasi -->
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Status Rencana Lokasi</label>
                        <select x-model="statusLokasiFilter" class="block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-750 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                            <option value="all">Semua Status Lokasi</option>
                            <option value="Fix">Fix</option>
                            <option value="Belum Fix">Belum Fix</option>
                        </select>
                    </div>

                    <!-- Filter Status Verifikasi -->
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Status Verifikasi</label>
                        <select x-model="statusVerifikasiFilter" class="block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-750 dark:text-white shadow-sm focus:border-[#099885] focus:ring-[#099885] sm:text-sm">
                            <option value="all">Semua Status Verifikasi</option>
                            <option value="verified">Verified (Disetujui)</option>
                            <option value="pending">Pending (Menunggu)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-2xl border border-gray-100 dark:border-gray-700/60">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-left text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-850 text-gray-400 dark:text-gray-500 uppercase text-[10px] font-bold tracking-wider">
                            <tr>
                                <th scope="col" class="px-6 py-4">Anggota Utama</th>
                                <th scope="col" class="px-6 py-4">Anggota Pendamping</th>
                                <th scope="col" class="px-6 py-4">Instansi Magang</th>
                                <th scope="col" class="px-6 py-4">Lokasi Rencana</th>
                                <th scope="col" class="px-6 py-4">Rencana Program Aplikasi</th>
                                <th scope="col" class="px-6 py-4 text-center">Durasi</th>
                                <th scope="col" class="px-6 py-4 text-center">Status</th>
                                <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-gray-800">
                            @forelse ($magang as $data)
                                <tr x-show="matches({
                                        nama1: '{{ addslashes($data->nama_anggota_1) }}',
                                        nim1: '{{ $data->nim_anggota_1 }}',
                                        nama2: '{{ addslashes($data->nama_anggota_2 ?? '') }}',
                                        nim2: '{{ $data->nim_anggota_2 ?? '' }}',
                                        instansi: '{{ addslashes($data->instansi) }}',
                                        rencana: '{{ addslashes(str_replace(["\r", "\n", "'"], ' ', $data->rencana_aplikasi)) }}',
                                        durasi: '{{ $data->durasi }}',
                                        statusLokasi: '{{ $data->status_lokasi }}',
                                        kabKota: '{{ addslashes($data->kabupaten_kota) }}',
                                        kecamatan: '{{ addslashes($data->kecamatan) }}',
                                        isVerified: {{ $data->is_verified ? 'true' : 'false' }}
                                    })" 
                                    class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition-colors">
                                    
                                    <!-- Anggota 1 -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-bold text-gray-900 dark:text-white">{{ $data->nama_anggota_1 }}</div>
                                        <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $data->nim_anggota_1 }}</div>
                                    </td>
                                    
                                    <!-- Anggota 2 -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($data->nim_anggota_2)
                                            <div class="font-bold text-gray-900 dark:text-white">{{ $data->nama_anggota_2 }}</div>
                                            <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $data->nim_anggota_2 }}</div>
                                        @else
                                            <span class="text-xs text-gray-400 italic">Mandiri</span>
                                        @endif
                                    </td>
                                    
                                    <!-- Instansi -->
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-250">
                                        {{ $data->instansi }}
                                    </td>
                                    
                                    <!-- Lokasi -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-xs text-gray-400">Kec. {{ $data->kecamatan }}</div>
                                        <div class="text-xs font-bold text-gray-700 dark:text-gray-300 mt-0.5">{{ $data->kabupaten_kota }}</div>
                                    </td>
                                    
                                    <!-- Rencana Aplikasi -->
                                    <td class="px-6 py-4">
                                        <div class="text-gray-600 dark:text-gray-300 truncate max-w-xs text-xs" title="{{ $data->rencana_aplikasi }}">
                                            {{ $data->rencana_aplikasi }}
                                        </div>
                                    </td>
                                    
                                    <!-- Durasi -->
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $data->durasi === '4 Bulan' ? 'bg-teal-50 dark:bg-teal-950/30 text-[#099885]' : 'bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400' }}">
                                            {{ $data->durasi }}
                                        </span>
                                    </td>
                                    
                                    <!-- Status Lokasi / Verifikasi -->
                                    <td class="px-6 py-4 whitespace-nowrap text-center space-y-1">
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide {{ $data->status_lokasi === 'Fix' ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300' : 'bg-rose-50 text-rose-800 dark:bg-rose-950/40 dark:text-rose-300' }}">
                                                Lokasi: {{ $data->status_lokasi }}
                                            </span>
                                            <span class="inline-flex px-2 py-0.5 rounded text-[9px] font-semibold {{ $data->is_verified ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' }}">
                                                {{ $data->is_verified ? 'Verified' : 'Pending' }}
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <!-- Aksi -->
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-xs font-bold">
                                        <div class="flex items-center justify-center space-x-1.5">
                                            <a href="{{ route('magang.show', $data->id) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-250 dark:border-gray-600 rounded-lg text-xs font-bold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                                Detail
                                            </a>

                                            @if (Auth::user()->isAdmin() || (Auth::id() === $data->user_id && !$data->is_verified && now()->lessThanOrEqualTo('2026-07-01')))
                                                <a href="{{ route('magang.edit', $data->id) }}" class="inline-flex items-center px-3 py-1.5 border border-transparent rounded-lg text-xs font-bold text-white bg-amber-500 hover:bg-amber-600 transition-colors">
                                                    Ubah
                                                </a>
                                            @endif

                                            @if (Auth::user()->isAdmin() && !$data->is_verified)
                                                <form action="{{ route('magang.verify', $data->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent rounded-lg text-xs font-bold text-white bg-[#099885] hover:bg-[#077a6b] transition-colors">
                                                        Verify
                                                    </button>
                                                </form>
                                            @endif

                                            @if (Auth::user()->isAdmin())
                                                <form action="{{ route('magang.destroy', $data->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent rounded-lg text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 transition-colors">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-16 text-center text-gray-500 dark:text-gray-400">
                                        <div class="flex flex-col items-center justify-center space-y-3">
                                            <div class="p-4 bg-gray-50 dark:bg-gray-750 rounded-full text-gray-400">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                                </svg>
                                            </div>
                                            <p class="font-bold text-base text-gray-800 dark:text-white">Tidak ada data pendaftaran magang</p>
                                            @if(!Auth::user()->isAdmin())
                                                <p class="text-xs text-gray-400">Silakan daftarkan kelompok Anda terlebih dahulu.</p>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
