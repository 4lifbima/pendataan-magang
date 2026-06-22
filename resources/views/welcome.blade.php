<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendataan Magang 2026</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,500&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .text-serif {
            font-family: 'Playfair Display', serif;
        }
        .glass-header {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        .dark .glass-header {
            background: rgba(17, 24, 39, 0.75);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .gradient-text {
            background: linear-gradient(135deg, #099885 0%, #10b981 50%, #099885 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-gradient {
            background: linear-gradient(135deg, #099885 0%, #077a6b 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(9, 152, 133, 0.5);
        }
        .feature-card {
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 dark:bg-gray-900 dark:text-gray-100 antialiased overflow-x-hidden selection:bg-[#099885] selection:text-white">

    <!-- Header / Navbar -->
    <header class="fixed top-0 inset-x-0 z-50 glass-header transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <img src="/ung.png" class="h-10 w-auto object-contain" alt="Logo UNG">
                <div>
                    <span class="block text-sm font-extrabold tracking-tight text-gray-900 dark:text-white leading-none">MAGANG <span class="text-[#099885]">2026</span></span>
                    <span class="block text-[9px] text-gray-500 font-bold uppercase mt-1">Teknik Informatika UNG</span>
                </div>
            </div>

            <nav class="hidden md:flex items-center space-x-8 text-sm font-semibold">
                <a href="#home" class="text-gray-600 dark:text-gray-300 hover:text-[#099885] transition-colors">Beranda</a>
                <a href="#features" class="text-gray-600 dark:text-gray-300 hover:text-[#099885] transition-colors">Fitur</a>
                <a href="#timeline" class="text-gray-600 dark:text-gray-300 hover:text-[#099885] transition-colors">Alur</a>
                <a href="#info" class="text-gray-600 dark:text-gray-300 hover:text-[#099885] transition-colors">Informasi</a>
            </nav>

            <div class="flex items-center space-x-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-gradient px-5 py-2.5 text-sm font-semibold text-white rounded-xl shadow-lg">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-200 hover:text-[#099885] transition-colors">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-gradient px-5 py-2.5 text-sm font-semibold text-white rounded-xl shadow-lg">
                                Daftar
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="relative pt-36 pb-20 md:pt-48 md:pb-32 overflow-hidden bg-white dark:bg-gray-950">
        <!-- Background decorative blobs -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-teal-200/40 dark:bg-teal-900/10 rounded-full blur-3xl -z-10 -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-200/30 dark:bg-indigo-900/10 rounded-full blur-3xl -z-10 -ml-20 -mb-20"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Text Content -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-teal-50 dark:bg-teal-950/40 text-teal-800 dark:text-teal-300 text-xs font-semibold tracking-wide">
                        <span class="w-2 h-2 rounded-full bg-[#099885] animate-pulse"></span>
                        <span>Portal Resmi Pendataan Magang 2026</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight text-gray-900 dark:text-white leading-[1.1]">
                        Kelola Data Magang dengan <span class="gradient-text">Mudah & Terstruktur</span>
                    </h1>

                    <p class="text-base sm:text-lg text-gray-500 dark:text-gray-400 max-w-xl mx-auto lg:mx-0">
                        Platform integrasi pendaftaran, penentuan instansi, dan validasi lokasi magang mahasiswa secara transparan, aman, dan efisien.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-4">
                        <a href="{{ route('register') }}" class="btn-gradient w-full sm:w-auto px-8 py-3.5 text-base font-semibold text-white rounded-xl shadow-xl flex items-center justify-center space-x-2">
                            <span>Mulai Mendaftar</span>
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="#timeline" class="w-full sm:w-auto px-8 py-3.5 text-base font-semibold text-gray-700 dark:text-gray-200 bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-700 flex items-center justify-center transition-colors">
                            Pelajari Alur
                        </a>
                    </div>
                </div>

                <!-- Graphic/Visual Mockup -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto w-full max-w-md lg:max-w-xl">

                        <!-- Image from public/img/mhs.png -->
                        <div class="relative bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700/60 rounded-3xl overflow-hidden shadow-lg transition-transform duration-300 hover:scale-[1.02]">
                            <img src="/img/mhs.png" class="w-full h-auto object-cover rounded-lg" alt="Mahasiswa Teknik Informatika UNG">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-gray-50 dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                <span class="text-xs font-bold uppercase tracking-wider text-[#099885]">Unggul & Efisien</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Fitur Utama Platform</h2>
                <p class="text-gray-500 dark:text-gray-400 text-sm sm:text-base">
                    Sistem dirancang untuk mendukung operasional pendataan yang mudah digunakan baik bagi mahasiswa maupun tim admin.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="feature-card bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-8 space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-teal-50 dark:bg-teal-950/40 text-[#099885] flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Role-Based Access</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
                        Pembagian hak akses yang ketat antara Mahasiswa (pengisian mandiri) dan Admin (pengelolaan penuh & verifikasi).
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="feature-card bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-8 space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-950/40 text-indigo-500 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Validasi Lokasi</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
                        Sistem pelacakan status lokasi (Fix vs Belum Fix) dengan fitur penguncian otomatis setelah 1 Juli 2026.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="feature-card bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl p-8 space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-500 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Ekspor Laporan Cepat</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
                        Memudahkan ekspor seluruh rekap pendaftaran kelompok magang mahasiswa ke format Excel/CSV dengan sekali klik.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline / Alur Section -->
    <section id="timeline" class="py-20 bg-white dark:bg-gray-950 border-t border-gray-100 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                <span class="text-xs font-bold uppercase tracking-wider text-[#099885]">Langkah Demi Langkah</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white">Alur Pendaftaran Magang</h2>
                <p class="text-gray-500 dark:text-gray-400 text-sm sm:text-base">
                    Ikuti 4 langkah mudah untuk memastikan kelompok Anda terdata dengan benar dalam sistem.
                </p>
            </div>

            <div class="relative border-l-2 border-teal-100 dark:border-teal-900 max-w-3xl mx-auto pl-6 sm:pl-8 space-y-12">
                <!-- Step 1 -->
                <div class="relative">
                    <div class="absolute -left-[35px] sm:-left-[43px] w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-[#099885] border-4 border-white dark:border-gray-950 flex items-center justify-center text-[10px] sm:text-xs font-bold text-white shadow-sm">
                        1
                    </div>
                    <div class="space-y-1">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">Registrasi Akun Mahasiswa</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                            Daftarkan akun kelompok Anda menggunakan email institusi aktif.
                        </p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative">
                    <div class="absolute -left-[35px] sm:-left-[43px] w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-[#099885] border-4 border-white dark:border-gray-950 flex items-center justify-center text-[10px] sm:text-xs font-bold text-white shadow-sm">
                        2
                    </div>
                    <div class="space-y-1">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">Pengisian Detail Magang</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                            Isi NIM dan nama anggota, nama instansi tujuan, detail kecamatan/kota, rencana aplikasi, dan durasi magang (1.5 Bulan / 4 Bulan).
                        </p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative">
                    <div class="absolute -left-[35px] sm:-left-[43px] w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-amber-500 border-4 border-white dark:border-gray-950 flex items-center justify-center text-[10px] sm:text-xs font-bold text-white shadow-sm">
                        3
                    </div>
                    <div class="space-y-1">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white flex items-center space-x-2">
                            <span>Kunci Lokasi Sebelum 1 Juli 2026</span>
                            <span class="px-2 py-0.5 bg-amber-100 text-amber-800 text-[10px] font-bold rounded">Penting</span>
                        </h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                            Pastikan lokasi magang sudah "Fix". Batas waktu pengubahan lokasi mandiri oleh mahasiswa dibatasi hingga minggu pertama Juli.
                        </p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="relative">
                    <div class="absolute -left-[35px] sm:-left-[43px] w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-[#099885] border-4 border-white dark:border-gray-950 flex items-center justify-center text-[10px] sm:text-xs font-bold text-white shadow-sm">
                        4
                    </div>
                    <div class="space-y-1">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">Verifikasi Admin</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                            Tim admin memverifikasi rencana aplikasi dan kecocokan instansi untuk menyetujui pendaftaran Anda secara sah.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info / Deadline Section -->
    <section id="info" class="py-20 bg-gray-50 dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-teal-800 to-emerald-900 rounded-3xl p-8 sm:p-12 text-white shadow-2xl relative overflow-hidden">
                <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-teal-600/20 rounded-full blur-2xl"></div>
                
                <div class="relative z-10 max-w-2xl space-y-6">
                    <h3 class="text-3xl font-extrabold tracking-tight">Sudah Punya Tempat Magang Pilihan?</h3>
                    <p class="text-teal-100 text-sm sm:text-base leading-relaxed">
                        Segera daftarkan kelompok Anda agar tidak tertinggal jadwal verifikasi instansi. Batas akhir verifikasi dan penyesuaian lokasi magang ditutup pada 1 Juli 2026.
                    </p>
                    <div class="flex flex-wrap gap-4 pt-2">
                        <a href="{{ route('register') }}" class="px-6 py-3 bg-white text-[#099885] hover:bg-gray-50 font-bold rounded-xl shadow-lg transition-transform hover:-translate-y-0.5 flex items-center space-x-2 text-sm sm:text-base">
                            <span>Daftar Akun Sekarang</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ route('login') }}" class="px-6 py-3 bg-teal-700/50 hover:bg-teal-700 text-white font-bold rounded-xl border border-teal-600 transition-colors text-sm sm:text-base">
                            Masuk Akun
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center space-x-3">
                <img src="/ung.png" class="h-10 w-auto object-contain" alt="Logo UNG">
                <div>
                    <span class="block text-sm font-extrabold tracking-tight text-white dark:text-white leading-none">MAGANG <span class="text-[#099885]">2026</span></span>
                    <span class="block text-[9px] text-gray-500 font-bold uppercase mt-1">Teknik Informatika UNG</span>
                </div>
            </div>

            <p class="text-xs text-gray-500">
                &copy; 2026 Sistem Pendataan Magang. Hak Cipta Dilindungi Undang-Undang.
            </p>

            <div class="flex space-x-6 text-sm">
                <a href="#home" class="hover:text-white transition-colors">Beranda</a>
                <a href="#features" class="hover:text-white transition-colors">Fitur</a>
                <a href="#timeline" class="hover:text-white transition-colors">Alur</a>
            </div>
        </div>
    </footer>

</body>
</html>
