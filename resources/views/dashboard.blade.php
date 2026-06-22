<x-app-layout>
    @if (Auth::user()->isAdmin())
        <x-slot name="header">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white tracking-tight">
                        {{ __('Dashboard Portal Magang') }}
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">Jurusan Teknik Informatika - Universitas Negeri Gorontalo</p>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 text-xs font-bold bg-teal-50 dark:bg-teal-950/40 text-[#099885] border border-teal-100 dark:border-teal-900/60 rounded-full">
                        Tahun Akademik 2026
                    </span>
                </div>
            </div>
        </x-slot>

        <div class="py-8 bg-gray-50 dark:bg-gray-900 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <!-- Success/Warning Messages -->
                @if (session('success'))
                    <div class="bg-emerald-50 dark:bg-emerald-950/40 border-l-4 border-[#099885] p-4 rounded-r-2xl shadow-sm transition-all duration-300">
                        <div class="flex items-center">
                            <div class="p-1 bg-emerald-100 dark:bg-emerald-900/50 rounded-full text-[#099885] mr-3">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-emerald-800 dark:text-emerald-200">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="bg-amber-50 dark:bg-amber-950/40 border-l-4 border-amber-500 p-4 rounded-r-2xl shadow-sm transition-all duration-300">
                        <div class="flex items-center">
                            <div class="p-1 bg-amber-100 dark:bg-amber-900/50 rounded-full text-amber-500 mr-3">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <span class="text-sm font-semibold text-amber-800 dark:text-amber-200">{{ session('warning') }}</span>
                        </div>
                    </div>
                @endif

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Total Registrations -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-teal-500/5 rounded-full group-hover:scale-110 transition-transform"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Total Pendaftaran</p>
                                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ $totalRegistrations }}</h3>
                                <p class="text-[10px] text-gray-500 mt-1">Kelompok mahasiswa terdaftar</p>
                            </div>
                            <div class="bg-teal-50 dark:bg-teal-950/50 p-4 rounded-xl text-[#099885] shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Total Students -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-indigo-500/5 rounded-full group-hover:scale-110 transition-transform"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Total Mahasiswa</p>
                                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ $totalStudents }}</h3>
                                <p class="text-[10px] text-gray-500 mt-1">Termasuk anggota kelompok</p>
                            </div>
                            <div class="bg-indigo-50 dark:bg-indigo-950/50 p-4 rounded-xl text-indigo-500 shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0110.089 21m-2.112-2.3a9.96 9.96 0 002.112 2.3m0 0a11.386 11.386 0 01-4.914-1.764m4.914 1.764v-.109c0-1.113-.285-2.16-.786-3.07m-2.016-1.677a9.96 9.96 0 00-2.112 2.3m-.016-2.3A9.321 9.321 0 002.25 18a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M4.5 16.25v-.003c0-1.113.288-2.16.786-3.07M15 7.875a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM19.5 9.75a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zM6.75 9.75a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Verified Locations -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-emerald-500/5 rounded-full group-hover:scale-110 transition-transform"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Lokasi Verified (Fix)</p>
                                <h3 class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">{{ $totalVerified }}</h3>
                                <p class="text-[10px] text-gray-500 mt-1">Disetujui program studi</p>
                            </div>
                            <div class="bg-emerald-50 dark:bg-emerald-950/50 p-4 rounded-xl text-emerald-500 shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0110.125 21a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0113.875 3c1.252 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Total Instansi -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-sky-500/5 rounded-full group-hover:scale-110 transition-transform"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Instansi Tujuan</p>
                                <h3 class="text-3xl font-extrabold text-sky-600 dark:text-sky-400 mt-2">{{ $totalInstansi }}</h3>
                                <p class="text-[10px] text-gray-500 mt-1">Mitra/Lokasi magang</p>
                            </div>
                            <div class="bg-sky-50 dark:bg-sky-950/50 p-4 rounded-xl text-sky-500 shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3m6-10.5h.75m-.75 3h.75m-.75 3h.75m-3-6h.75m-.75 3h.75m-.75 3h.75" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Secondary Data Row -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
                    <!-- Left: Durasi breakdown & Actions -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 flex flex-col justify-between">
                        <div>
                            <h4 class="font-extrabold text-gray-900 dark:text-white text-lg tracking-tight">Program Magang</h4>
                            <p class="text-xs text-gray-400 mt-1">Distribusi berdasarkan durasi program studi</p>
                            
                            <div class="space-y-5 mt-8">
                                <div>
                                    <div class="flex justify-between items-center text-sm font-semibold mb-1">
                                        <span class="text-gray-600 dark:text-gray-300">Penuh (4 Bulan)</span>
                                        <span class="text-[#099885]">{{ $durasi4Bulan }} Kelompok</span>
                                    </div>
                                    <div class="w-full bg-gray-100 dark:bg-gray-700 h-2.5 rounded-full overflow-hidden">
                                        <div class="bg-[#099885] h-full rounded-full transition-all duration-500" style="width: {{ $totalRegistrations > 0 ? ($durasi4Bulan / $totalRegistrations) * 100 : 0 }}%"></div>
                                    </div>
                                </div>
                                
                                <div>
                                    <div class="flex justify-between items-center text-sm font-semibold mb-1">
                                        <span class="text-gray-600 dark:text-gray-300">Riset Singkat (1.5 Bulan)</span>
                                        <span class="text-amber-500">{{ $durasi1_5Bulan }} Kelompok</span>
                                    </div>
                                    <div class="w-full bg-gray-100 dark:bg-gray-700 h-2.5 rounded-full overflow-hidden">
                                        <div class="bg-amber-500 h-full rounded-full transition-all duration-500" style="width: {{ $totalRegistrations > 0 ? ($durasi1_5Bulan / $totalRegistrations) * 100 : 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 space-y-3">
                            <a href="{{ route('magang.export') }}" class="w-full inline-flex justify-center items-center px-4 py-3 border border-transparent shadow-sm text-sm font-bold rounded-xl text-white bg-[#099885] hover:bg-[#077a6b] transition-transform hover:-translate-y-0.5 shadow-teal-500/10">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                                Unduh Rekap Excel / CSV
                            </a>
                            <a href="{{ route('magang.index') }}" class="w-full inline-flex justify-center items-center px-4 py-3 border border-gray-200 dark:border-gray-700 shadow-sm text-sm font-bold rounded-xl text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                Kelola Seluruh Data Magang
                            </a>
                        </div>
                    </div>

                    <!-- Right (2 Cols): Recent Registrations -->
                    <div class="md:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-center mb-6">
                                <div>
                                    <h4 class="font-extrabold text-gray-900 dark:text-white text-lg tracking-tight">Pendaftaran Terbaru</h4>
                                    <p class="text-xs text-gray-400 mt-1">Registrasi kelompok mahasiswa terbaru</p>
                                </div>
                                <a href="{{ route('magang.index') }}" class="text-xs font-bold text-[#099885] hover:underline bg-teal-50 dark:bg-teal-950/40 px-3 py-1.5 rounded-lg border border-teal-100/50 dark:border-teal-900/50">
                                    Lihat Semua
                                </a>
                            </div>
                            
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm">
                                    <thead>
                                        <tr class="border-b border-gray-100 dark:border-gray-700 text-gray-400 font-bold text-xs uppercase tracking-wider">
                                            <th class="pb-3 font-semibold">Anggota Utama</th>
                                            <th class="pb-3 font-semibold">Instansi Tujuan</th>
                                            <th class="pb-3 font-semibold">Lokasi</th>
                                            <th class="pb-3 font-semibold text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                                        @forelse ($recentMagangs as $recent)
                                            <tr class="text-gray-700 dark:text-gray-300 hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                                                <td class="py-3.5">
                                                    <div class="font-bold text-gray-900 dark:text-white">{{ $recent->nama_anggota_1 }}</div>
                                                    <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $recent->nim_anggota_1 }}</div>
                                                </td>
                                                <td class="py-3.5 font-medium text-gray-600 dark:text-gray-300">{{ $recent->instansi }}</td>
                                                <td class="py-3.5 text-xs text-gray-400">Kec. {{ $recent->kecamatan }}</td>
                                                <td class="py-3.5 text-center">
                                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase {{ $recent->is_verified ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300 border border-emerald-100 dark:border-emerald-900/50' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300 border border-amber-100 dark:border-amber-900/50' }}">
                                                        {{ $recent->is_verified ? 'Verified' : 'Pending' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="py-10 text-center text-gray-400">Belum ada data pendaftaran kelompok magang.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

            <!-- MAHASISWA DASHBOARD -->
            @else
                @php
                    $targetDate = new \DateTime($deadline);
                    $nowDate = new \DateTime();
                    $interval = $nowDate->diff($targetDate);
                    $daysLeft = $nowDate > $targetDate ? 0 : $interval->days;
                    $totalDaysWindow = 45;
                    $progressPercent = max(0, min(100, ($daysLeft / $totalDaysWindow) * 100));
                @endphp

                <style>
                    .no-scrollbar::-webkit-scrollbar {
                        display: none;
                    }
                    .no-scrollbar {
                        -ms-overflow-style: none;
                        scrollbar-width: none;
                    }
                </style>

                <div x-data="{ 
                    activeTab: '{{ $errors->any() || session('error') ? 'form' : (session('status') === 'profile-updated' || session('status') === 'password-updated' ? 'profile' : 'home') }}'
                }" class="flex-1 flex flex-col h-full bg-gray-50 overflow-hidden relative text-gray-800 rounded-none">

                    <!-- Mobile App Top Bar -->
                    <div class="h-16 bg-white border-b border-gray-200/80 flex items-center justify-between px-5 shrink-0 z-10 shadow-sm">
                        <div class="flex items-center space-x-3">
                            <img src="/ung.png" class="h-9 w-auto object-contain" alt="Logo UNG">
                            <div>
                                <span class="block text-[10px] text-gray-400 font-extrabold uppercase tracking-wider leading-none">PENDATAAN MAGANG</span>
                                <span class="block text-xs font-extrabold text-gray-850 leading-none mt-1">TI UNG <span class="text-[#099885]">2026</span></span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></span>
                            <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Aktif</span>
                        </div>
                    </div>

                    <!-- Scrollable App Content Pane -->
                    <div class="flex-1 overflow-y-auto px-4 py-5 space-y-5 pb-24 no-scrollbar">

                        <!-- Global Success/Error Alerts -->
                        @if (session('success'))
                            <div class="bg-emerald-50 border border-emerald-200 p-3.5 rounded-2xl flex items-center space-x-3 text-emerald-800 text-xs shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
                                <div class="p-1 bg-emerald-100 rounded-full text-[#099885] shrink-0">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="font-semibold leading-normal">{{ session('success') }}</span>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="bg-rose-50 border border-rose-200 p-3.5 rounded-2xl flex items-center space-x-3 text-rose-800 text-xs shadow-sm" x-data="{ show: true }" x-show="show" x-transition>
                                <div class="p-1 bg-rose-100 rounded-full text-rose-600 shrink-0">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <span class="font-semibold leading-normal">{{ session('error') }}</span>
                            </div>
                        @endif

                        <!-- Tab 1: Beranda -->
                        <div x-show="activeTab === 'home'" x-transition:enter="transition ease-out duration-200" class="space-y-5">
                            <!-- Greeting Banner -->
                            <div class="bg-gradient-to-r from-[#099885] to-[#077a6b] rounded-3xl p-5 shadow-md relative overflow-hidden">
                                <div class="absolute -right-12 -bottom-12 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                                <div class="relative z-10 space-y-2">
                                    <span class="inline-flex px-2 py-0.5 rounded-full bg-white/20 text-white text-[9px] font-bold uppercase tracking-wider">
                                        Mahasiswa
                                    </span>
                                    <h3 class="text-lg font-extrabold text-white tracking-tight leading-tight">Halo, {{ Auth::user()->name }}!</h3>
                                    <p class="text-[11px] text-teal-50/90 leading-relaxed">
                                        Lengkapi data kelompok & rencana lokasi magang Anda sebelum batas waktu berakhir.
                                    </p>
                                </div>
                            </div>

                            <!-- Status Cards Grid -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-white border border-gray-250/60 shadow-sm rounded-2xl p-4 flex flex-col justify-between space-y-2">
                                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Verifikasi Admin</span>
                                    @if($magang && $magang->is_verified)
                                        <div class="inline-flex items-center space-x-1.5 text-emerald-600">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <span class="text-xs font-bold uppercase tracking-wider">VERIFIED</span>
                                        </div>
                                    @else
                                        <div class="inline-flex items-center space-x-1.5 text-amber-500">
                                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                            <span class="text-xs font-bold uppercase tracking-wider">PENDING</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="bg-white border border-gray-250/60 shadow-sm rounded-2xl p-4 flex flex-col justify-between space-y-2">
                                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Rencana Lokasi</span>
                                    @if($magang && $magang->status_lokasi === 'Fix')
                                        <div class="inline-flex items-center space-x-1.5 text-emerald-600">
                                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0110.125 21a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0113.875 3c1.252 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                            </svg>
                                            <span class="text-xs font-bold uppercase tracking-wider">FIX</span>
                                        </div>
                                    @else
                                        <div class="inline-flex items-center space-x-1.5 text-rose-500">
                                            <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                            <span class="text-xs font-bold uppercase tracking-wider">BELUM FIX</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Deadline Alert Progress Card -->
                            <div class="bg-white border border-gray-250/60 shadow-sm rounded-2xl p-4 space-y-3">
                                <div class="flex justify-between items-center text-[10px] font-bold uppercase tracking-wider text-gray-500">
                                    <span>Tenggat Waktu Pendaftaran</span>
                                    <span class="text-[#099885] font-extrabold">{{ $daysLeft }} Hari Tersisa</span>
                                </div>
                                <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-[#099885] h-full rounded-full" style="width: {{ $progressPercent }}%"></div>
                                </div>
                                <p class="text-[9px] text-gray-400 leading-normal">
                                    Batas akhir pengisian/penyesuaian data kelompok dan lokasi secara mandiri ditutup otomatis pada <strong>1 Juli 2026</strong>.
                                </p>
                            </div>

                            <!-- Group Info Card -->
                            <div class="bg-white border border-gray-250/60 shadow-sm rounded-2xl p-4 space-y-4">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-gray-700 pb-2 border-b border-gray-100">Detail Kelompok Magang</h4>
                                
                                @if($magang)
                                    <div class="space-y-3 text-xs">
                                        <div class="bg-gray-50 border border-gray-200/40 p-3 rounded-xl">
                                            <span class="block text-[9px] text-gray-400 font-bold uppercase">Instansi Tujuan</span>
                                            <span class="block font-bold text-[#099885] mt-1">{{ $magang->instansi }}</span>
                                            <span class="block text-[10px] text-gray-500 mt-0.5">Kec. {{ $magang->kecamatan }}, {{ $magang->kabupaten_kota }}</span>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3">
                                            <div class="bg-gray-50 border border-gray-200/40 p-3 rounded-xl">
                                                <span class="block text-[9px] text-gray-400 font-bold uppercase">Ketua Kelompok</span>
                                                <span class="block font-bold text-gray-700 mt-1 truncate">{{ $magang->nama_anggota_1 }}</span>
                                                <span class="block text-[10px] text-gray-500 font-mono mt-0.5">{{ $magang->nim_anggota_1 }}</span>
                                            </div>
                                            <div class="bg-gray-50 border border-gray-200/40 p-3 rounded-xl">
                                                <span class="block text-[9px] text-gray-400 font-bold uppercase">Rekan Kelompok</span>
                                                @if($magang->nim_anggota_2)
                                                    <span class="block font-bold text-gray-700 mt-1 truncate">{{ $magang->nama_anggota_2 }}</span>
                                                    <span class="block text-[10px] text-gray-500 font-mono mt-0.5">{{ $magang->nim_anggota_2 }}</span>
                                                @else
                                                    <span class="block text-[10px] text-gray-400 italic mt-1.5">Mandiri</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="bg-gray-50 border border-gray-200/40 p-3 rounded-xl">
                                            <span class="block text-[9px] text-gray-400 font-bold uppercase">Rencana Rancang Bangun Aplikasi</span>
                                            <p class="text-[11px] text-gray-600 mt-1.5 whitespace-pre-line leading-relaxed">{{ $magang->rencana_aplikasi }}</p>
                                        </div>

                                        <div class="flex justify-between items-center text-[10px] text-gray-500 pt-2 border-t border-gray-100">
                                            <span>Durasi Program: <strong>{{ $magang->durasi }}</strong></span>
                                            @if(!$magang->is_verified && !$isPastDeadline)
                                                <button @click="activeTab = 'form'" class="text-[#099885] font-extrabold hover:underline">
                                                    Ubah Data
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-6 px-3 space-y-4">
                                        <div class="w-12 h-12 rounded-full bg-teal-50 text-[#099885] flex items-center justify-center mx-auto">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                            </svg>
                                        </div>
                                        <div class="space-y-1">
                                            <h5 class="text-xs font-bold text-gray-700">Data Kelompok Belum Diisi</h5>
                                            <p class="text-[10px] text-gray-400 leading-normal max-w-[240px] mx-auto">Segera isi nama anggota kelompok, instansi mitra, dan rancangan aplikasi Anda.</p>
                                        </div>
                                        <button @click="activeTab = 'form'" class="inline-flex items-center px-4 py-2 text-xs font-bold rounded-xl text-white bg-[#099885] hover:bg-[#077a6b] transition-colors shadow-sm">
                                            Isi Form Sekarang
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Tab 2: Form Magang -->
                        <div x-show="activeTab === 'form'" x-transition:enter="transition ease-out duration-200" class="space-y-5">
                            <div class="bg-white border border-gray-250/60 shadow-sm rounded-2xl p-4 space-y-4">
                                <div class="pb-2 border-b border-gray-100">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-800">Formulir Pendaftaran Magang</h4>
                                    <p class="text-[9px] text-gray-400 mt-0.5">Lengkapi data pendaftaran magang kelompok Anda secara teliti.</p>
                                </div>

                                @if($magang && $magang->is_verified)
                                    <div class="bg-emerald-50 border border-emerald-100 p-3.5 rounded-xl flex items-start space-x-2 text-emerald-800 text-[10px] leading-relaxed">
                                        <svg class="w-4 h-4 shrink-0 text-emerald-600 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                        </svg>
                                        <span>Data Anda telah diverifikasi oleh Admin Jurusan. Formulir dinonaktifkan secara otomatis.</span>
                                    </div>
                                @elseif($isPastDeadline)
                                    <div class="bg-rose-50 border border-rose-100 p-3.5 rounded-xl flex items-start space-x-2 text-rose-800 text-[10px] leading-relaxed">
                                        <svg class="w-4 h-4 shrink-0 text-rose-600 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                        </svg>
                                        <span>Batas waktu pendaftaran (1 Juli 2026) telah terlewati. Data terkunci secara permanen.</span>
                                    </div>
                                @endif

                                <form action="{{ $magang ? route('magang.update', $magang->id) : route('magang.store') }}" method="POST" class="space-y-4">
                                    @csrf
                                    @if($magang)
                                        @method('PUT')
                                    @endif

                                    @php
                                        $locked = ($magang && $magang->is_verified) || $isPastDeadline;
                                    @endphp

                                    <div class="space-y-3">
                                        <!-- Ketua Group -->
                                        <div class="p-3 bg-gray-50/50 border border-gray-200/50 rounded-xl space-y-3">
                                            <span class="block text-[9px] text-gray-400 font-bold uppercase tracking-wider">Ketua Kelompok (Anggota 1)</span>
                                            
                                            <div>
                                                <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Nama Lengkap</label>
                                                <input type="text" name="nama_anggota_1" value="{{ old('nama_anggota_1', $magang ? $magang->nama_anggota_1 : Auth::user()->name) }}" required @if($locked) disabled @endif class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all disabled:opacity-50">
                                                <x-input-error :messages="$errors->get('nama_anggota_1')" class="mt-1 text-[10px]" />
                                            </div>

                                            <div>
                                                <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">NIM Ketua</label>
                                                <input type="text" name="nim_anggota_1" value="{{ old('nim_anggota_1', $magang ? $magang->nim_anggota_1 : '') }}" required placeholder="Contoh: 2209106015" @if($locked) disabled @endif class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all disabled:opacity-50">
                                                <x-input-error :messages="$errors->get('nim_anggota_1')" class="mt-1 text-[10px]" />
                                            </div>
                                        </div>

                                        <!-- Anggota 2 -->
                                        <div class="p-3 bg-gray-50/50 border border-gray-200/50 rounded-xl space-y-3">
                                            <span class="block text-[9px] text-gray-400 font-bold uppercase tracking-wider">Rekan Kelompok (Anggota 2 - Opsional)</span>
                                            
                                            <div>
                                                <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Nama Lengkap Rekan</label>
                                                <input type="text" name="nama_anggota_2" value="{{ old('nama_anggota_2', $magang ? $magang->nama_anggota_2 : '') }}" placeholder="Kosongkan jika magang mandiri" @if($locked) disabled @endif class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all disabled:opacity-50">
                                                <x-input-error :messages="$errors->get('nama_anggota_2')" class="mt-1 text-[10px]" />
                                            </div>

                                            <div>
                                                <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">NIM Rekan</label>
                                                <input type="text" name="nim_anggota_2" value="{{ old('nim_anggota_2', $magang ? $magang->nim_anggota_2 : '') }}" placeholder="Kosongkan jika magang mandiri" @if($locked) disabled @endif class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all disabled:opacity-50">
                                                <x-input-error :messages="$errors->get('nim_anggota_2')" class="mt-1 text-[10px]" />
                                            </div>
                                        </div>

                                        <!-- Detail Instansi & Lokasi -->
                                        <div class="p-3 bg-gray-50/50 border border-gray-200/50 rounded-xl space-y-3">
                                            <span class="block text-[9px] text-gray-400 font-bold uppercase tracking-wider">Mitra & Rencana Lokasi</span>

                                            <div>
                                                <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Instansi / Perusahaan</label>
                                                <input type="text" name="instansi" value="{{ old('instansi', $magang ? $magang->instansi : '') }}" required placeholder="Contoh: BAPPEDA Gorontalo" @if($locked) disabled @endif class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all disabled:opacity-50">
                                                <x-input-error :messages="$errors->get('instansi')" class="mt-1 text-[10px]" />
                                            </div>

                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Kecamatan</label>
                                                    <input type="text" name="kecamatan" value="{{ old('kecamatan', $magang ? $magang->kecamatan : '') }}" required placeholder="Kecamatan" @if($locked) disabled @endif class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all disabled:opacity-50">
                                                    <x-input-error :messages="$errors->get('kecamatan')" class="mt-1 text-[10px]" />
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Kabupaten / Kota</label>
                                                    <input type="text" name="kabupaten_kota" value="{{ old('kabupaten_kota', $magang ? $magang->kabupaten_kota : '') }}" required placeholder="Kabupaten/Kota" @if($locked) disabled @endif class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all disabled:opacity-50">
                                                    <x-input-error :messages="$errors->get('kabupaten_kota')" class="mt-1 text-[10px]" />
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Project / Rencana Aplikasi & Durasi -->
                                        <div class="p-3 bg-gray-50/50 border border-gray-200/50 rounded-xl space-y-3">
                                            <span class="block text-[9px] text-gray-400 font-bold uppercase tracking-wider">Aplikasi & Durasi Program</span>

                                            <div>
                                                <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Rencana Bangun Aplikasi</label>
                                                <textarea name="rencana_aplikasi" rows="3" required placeholder="Deskripsikan fitur utama..." @if($locked) disabled @endif class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all disabled:opacity-50 leading-relaxed">{{ old('rencana_aplikasi', $magang ? $magang->rencana_aplikasi : '') }}</textarea>
                                                <x-input-error :messages="$errors->get('rencana_aplikasi')" class="mt-1 text-[10px]" />
                                            </div>

                                            <div>
                                                <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Durasi Magang</label>
                                                <select name="durasi" required @if($locked) disabled @endif class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all disabled:opacity-50">
                                                    <option value="" disabled selected>Pilih durasi program...</option>
                                                    <option value="1.5 Bulan" {{ old('durasi', $magang ? $magang->durasi : '') === '1.5 Bulan' ? 'selected' : '' }}>1.5 Bulan (Riset Singkat)</option>
                                                    <option value="4 Bulan" {{ old('durasi', $magang ? $magang->durasi : '') === '4 Bulan' ? 'selected' : '' }}>4 Bulan (Penuh)</option>
                                                </select>
                                                <x-input-error :messages="$errors->get('durasi')" class="mt-1 text-[10px]" />
                                            </div>
                                        </div>
                                    </div>

                                    @if(!$locked)
                                        <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-3 border border-transparent text-xs font-bold rounded-xl text-white bg-[#099885] hover:bg-[#077a6b] transition-transform shadow-md shadow-teal-500/10 hover:-translate-y-0.5">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                            </svg>
                                            Simpan Pendaftaran Magang
                                        </button>
                                    @else
                                        <div class="w-full inline-flex justify-center items-center px-4 py-3 border border-gray-200 text-xs font-bold rounded-xl text-gray-400 bg-gray-50 cursor-not-allowed select-none">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                            </svg>
                                            Formulir Terkunci
                                        </div>
                                    @endif
                                </form>
                            </div>
                        </div>

                        <!-- Tab 3: Akun / Profil -->
                        <div x-show="activeTab === 'profile'" x-transition:enter="transition ease-out duration-200" class="space-y-5">
                            <!-- Profile Info Summary -->
                            <div class="bg-white border border-gray-250/60 shadow-sm rounded-2xl p-4 space-y-4">
                                <div class="pb-2 border-b border-gray-100">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-800">Pengaturan Informasi Profil</h4>
                                    <p class="text-[9px] text-gray-400 mt-0.5">Kelola nama terdaftar dan alamat email Anda.</p>
                                </div>

                                <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                                    @csrf
                                    @method('patch')
                                    
                                    <div>
                                        <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Nama Lengkap</label>
                                        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all">
                                        <x-input-error :messages="$errors->get('name')" class="mt-1 text-[10px]" />
                                    </div>

                                    <div>
                                        <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Alamat Email</label>
                                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all">
                                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-[10px]" />
                                    </div>

                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-xs font-bold rounded-xl text-white bg-[#099885] hover:bg-[#077a6b] transition-transform">
                                        Simpan Perubahan
                                    </button>
                                </form>
                            </div>

                            <!-- Change Password Card -->
                            <div class="bg-white border border-gray-250/60 shadow-sm rounded-2xl p-4 space-y-4">
                                <div class="pb-2 border-b border-gray-100">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-800">Ganti Kata Sandi</h4>
                                    <p class="text-[9px] text-gray-400 mt-0.5">Amankan akun Anda dengan mengganti kata sandi secara berkala.</p>
                                </div>

                                <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                                    @csrf
                                    @method('put')
                                    
                                    <div>
                                        <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Sandi Saat Ini</label>
                                        <input type="password" name="current_password" required class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all">
                                        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1 text-[10px]" />
                                    </div>

                                    <div>
                                        <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Sandi Baru</label>
                                        <input type="password" name="password" required class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all">
                                        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1 text-[10px]" />
                                    </div>

                                    <div>
                                        <label class="block text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">Konfirmasi Sandi Baru</label>
                                        <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-gray-300 bg-white text-xs py-2.5 px-3 text-gray-800 focus:border-[#099885] focus:ring-[#099885] transition-all">
                                        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1 text-[10px]" />
                                    </div>

                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-xs font-bold rounded-xl text-white bg-[#099885] hover:bg-[#077a6b] transition-transform">
                                        Perbarui Sandi
                                    </button>
                                </form>
                            </div>

                            <!-- Logout Card -->
                            <div class="bg-white border border-gray-250/60 shadow-sm rounded-2xl p-4">
                                <button type="button" @click="showLogoutModal = true" class="w-full inline-flex justify-center items-center px-4 py-3 border border-rose-200 text-xs font-bold rounded-xl text-rose-600 bg-rose-50 hover:bg-rose-100/70 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                    </svg>
                                    Log Out dari Sistem
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- Bottom Tab Navigation Bar -->
                    <div class="h-16 bg-white/95 backdrop-blur-md border-t border-gray-200/80 fixed bottom-0 left-0 right-0 w-full flex items-center justify-around px-2 z-40 shadow-[0_-4px_12px_rgba(0,0,0,0.03)]">
                        <!-- Home Tab Button -->
                        <button @click="activeTab = 'home'" class="flex flex-col items-center justify-center flex-1 py-1.5 transition-colors" :class="activeTab === 'home' ? 'text-[#099885]' : 'text-gray-400 hover:text-gray-600'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v4.875h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                            </svg>
                            <span class="text-[9px] font-bold mt-1">Beranda</span>
                        </button>

                        <!-- Form Tab Button -->
                        <button @click="activeTab = 'form'" class="flex flex-col items-center justify-center flex-1 py-1.5 transition-colors relative" :class="activeTab === 'form' ? 'text-[#099885]' : 'text-gray-400 hover:text-gray-600'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                            <span class="text-[9px] font-bold mt-1">Form Magang</span>
                            @if(!$magang)
                                <span class="absolute top-1 right-[30%] w-2 h-2 rounded-full bg-rose-500"></span>
                            @endif
                        </button>

                        <!-- Profile Tab Button -->
                        <button @click="activeTab = 'profile'" class="flex flex-col items-center justify-center flex-1 py-1.5 transition-colors" :class="activeTab === 'profile' ? 'text-[#099885]' : 'text-gray-400 hover:text-gray-600'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-[9px] font-bold mt-1">Akun</span>
                        </button>
                    </div>


                </div>
            @endif
</x-app-layout>
