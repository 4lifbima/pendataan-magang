<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50 dark:bg-gray-900">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Pendataan Magang 2026') }}</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body, .font-sans, input, select, textarea, button {
                font-family: 'Plus Jakarta Sans', sans-serif !important;
            }
        </style>
    </head>
    <body class="h-full font-sans antialiased text-gray-900 dark:text-gray-100" x-data="{ sidebarOpen: false, showLogoutModal: false }">
        @if(Auth::user()->isAdmin())
            <div class="min-h-full">
                
                <!-- Mobile Off-Canvas Sidebar (Drawer) -->
                <div x-show="sidebarOpen" class="relative z-50 lg:hidden" role="dialog" aria-modal="true" style="display: none;">
                    <!-- Backdrop -->
                    <div x-show="sidebarOpen" 
                         x-transition:enter="transition-opacity ease-linear duration-300"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition-opacity ease-linear duration-300"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm" 
                         @click="sidebarOpen = false"></div>

                    <div class="fixed inset-0 flex">
                        <!-- Drawer Content -->
                        <div x-show="sidebarOpen"
                             x-transition:enter="transition ease-in-out duration-300 transform"
                             x-transition:enter-start="-translate-x-full"
                             x-transition:enter-end="translate-x-0"
                             x-transition:leave="transition ease-in-out duration-300 transform"
                             x-transition:leave-start="translate-x-0"
                             x-transition:leave-end="-translate-x-full"
                             class="relative mr-16 flex w-full max-w-xs flex-1 flex-col bg-gray-900 pt-5 pb-4">
                            
                            <!-- Close button -->
                            <div class="absolute top-0 right-0 -mr-12 pt-2">
                                <button type="button" @click="sidebarOpen = false" class="ml-1 flex h-10 w-10 items-center justify-center rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                                    <span class="sr-only">Close sidebar</span>
                                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Brand Logo (Mobile Sidebar) -->
                            <div class="flex shrink-0 items-center px-6">
                                <img src="/ung.png" class="h-8 w-auto object-contain" alt="Logo UNG">
                                <div class="ml-3">
                                    <span class="block text-sm font-bold tracking-tight text-white leading-none">Magang <span class="text-teal-400">2026</span></span>
                                    <span class="block text-[9px] text-teal-400/70 font-semibold uppercase mt-0.5">Teknik Informatika</span>
                                </div>
                            </div>

                            <!-- Links (Mobile Sidebar) -->
                            <div class="mt-8 h-0 flex-1 overflow-y-auto px-4">
                                <nav class="space-y-1">
                                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-colors">
                                        <svg class="mr-3 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v4.875h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                        </svg>
                                        Dashboard
                                    </a>

                                    <a href="{{ route('magang.index') }}" class="{{ request()->routeIs('magang.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-colors">
                                        <svg class="mr-3 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0110.089 21m-2.112-2.3a9.96 9.96 0 002.112 2.3m0 0a11.386 11.386 0 01-4.914-1.764m4.914 1.764v-.109c0-1.113-.285-2.16-.786-3.07m-2.016-1.677a9.96 9.96 0 00-2.112 2.3m-.016-2.3A9.321 9.321 0 002.25 18a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M4.5 16.25v-.003c0-1.113.288-2.16.786-3.07M15 7.875a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM19.5 9.75a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zM6.75 9.75a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                                        </svg>
                                        Data Magang
                                    </a>

                                    @if (Auth::user()->isAdmin())
                                        <a href="{{ route('magang.export') }}" class="text-gray-300 hover:bg-gray-800 hover:text-white group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-colors">
                                            <svg class="mr-3 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                            </svg>
                                            Ekspor Data CSV
                                        </a>
                                    @endif

                                    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.edit') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-colors">
                                        <svg class="mr-3 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        Profil
                                    </a>

                                    <button type="button" @click="showLogoutModal = true" class="w-full text-gray-300 hover:bg-gray-800 hover:text-rose-455 group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-colors mt-2 text-left">
                                        <svg class="mr-3 h-5 w-5 shrink-0 text-gray-400 group-hover:text-rose-455" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                        </svg>
                                        Keluar
                                    </button>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Static Sidebar (Desktop Layout) -->
                <div class="hidden lg:fixed lg:inset-y-0 lg:z-40 lg:flex lg:w-72 lg:flex-col">
                    <div class="flex flex-1 flex-col min-h-0 bg-gray-900 border-r border-gray-800">
                        
                        <!-- Brand Header -->
                        <div class="flex items-center h-20 px-6 bg-gray-950 shrink-0 border-b border-gray-800">
                            <img src="/ung.png" class="h-11 w-auto object-contain" alt="Logo UNG">
                            <div class="ml-3">
                                <span class="block text-sm font-extrabold tracking-tight text-white leading-none">MAGANG <span class="text-teal-400">2026</span></span>
                                <span class="block text-[9px] text-gray-500 font-bold tracking-wider uppercase mt-1">TEKNIK INFORMATIKA</span>
                            </div>
                        </div>

                        <!-- Sidebar Navigation Items -->
                        <div class="flex-1 flex flex-col overflow-y-auto px-4 py-6">
                            <nav class="flex-1 space-y-1">
                                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-colors">
                                    <svg class="mr-3 h-5 w-5 shrink-0 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v4.875h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                    </svg>
                                    Dashboard
                                </a>

                                <a href="{{ route('magang.index') }}" class="{{ request()->routeIs('magang.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-colors">
                                    <svg class="mr-3 h-5 w-5 shrink-0 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0110.089 21m-2.112-2.3a9.96 9.96 0 002.112 2.3m0 0a11.386 11.386 0 01-4.914-1.764m4.914 1.764v-.109c0-1.113-.285-2.16-.786-3.07m-2.016-1.677a9.96 9.96 0 00-2.112 2.3m-.016-2.3A9.321 9.321 0 002.25 18a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M4.5 16.25v-.003c0-1.113.288-2.16.786-3.07M15 7.875a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM19.5 9.75a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zM6.75 9.75a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                                    </svg>
                                    Data Magang
                                </a>

                                @if (Auth::user()->isAdmin())
                                    <a href="{{ route('magang.export') }}" class="text-gray-300 hover:bg-gray-800 hover:text-white group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-colors">
                                        <svg class="mr-3 h-5 w-5 shrink-0 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                        </svg>
                                        Ekspor Data CSV
                                    </a>
                                @endif

                                <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.edit') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} group flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-colors">
                                    <svg class="mr-3 h-5 w-5 shrink-0 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Profil
                                </a>
                            </nav>
                        </div>

                        <!-- Bottom Profile / Logout Info -->
                        <div class="p-6 bg-gray-950/50 border-t border-gray-800 flex items-center justify-between">
                            <div class="truncate max-w-[150px]">
                                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">{{ Auth::user()->role }}</p>
                                <p class="text-sm font-bold text-white truncate mt-0.5" title="{{ Auth::user()->name }}">{{ Auth::user()->name }}</p>
                            </div>
                            <button type="button" @click="showLogoutModal = true" class="p-2 rounded-lg text-gray-400 hover:bg-gray-850 hover:text-rose-500 transition-colors" title="Log Out">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Page Content Wrapper -->
                <div class="flex flex-col lg:pl-72 min-h-screen">
                    
                    <!-- Main Header / Top Navbar (Mobile toggle & profile settings) -->
                    <header class="flex items-center justify-between h-20 px-6 bg-white dark:bg-gray-850 border-b border-gray-100 dark:border-gray-800 shrink-0 sticky top-0 z-30 shadow-sm">
                        <!-- Mobile Hamburger -->
                        <button type="button" @click="sidebarOpen = true" class="p-2 text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none">
                            <span class="sr-only">Open sidebar</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>

                        <!-- Breadcrumbs or page title -->
                        <div class="hidden sm:block">
                            @isset($header)
                                {{ $header }}
                            @else
                                <h2 class="font-bold text-lg text-gray-800 dark:text-white">Portal Magang 2026</h2>
                            @endisset
                        </div>

                        <!-- Right Corner Dropdown -->
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center">
                                <span class="text-sm font-semibold text-gray-500 mr-2 hidden md:inline">Halo,</span>
                                <span class="text-sm font-bold text-gray-800 dark:text-white">{{ Auth::user()->name }}</span>
                            </div>
                            
                            <div class="w-10 h-10 rounded-full bg-teal-50 dark:bg-teal-950 flex items-center justify-center text-[#099885] font-bold border border-teal-100 dark:border-teal-900">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        </div>
                    </header>

                    <!-- Page Content Slot -->
                    <main class="flex-1 bg-gray-50 dark:bg-gray-900">
                        {{ $slot }}
                    </main>
                    
                </div>
            </div>
        @else
            <!-- Mahasiswa Full-Screen Mobile-first Layout -->
            <div class="min-h-screen bg-gray-50 flex flex-col relative overflow-hidden">
                <div class="flex-1 flex flex-col overflow-hidden">
                    {{ $slot }}
                </div>
            </div>
        @endif

        <!-- Global Logout Confirmation Modal -->
        <div x-show="showLogoutModal" 
             class="fixed inset-0 z-[100] overflow-y-auto flex items-center justify-center p-4"
             style="display: none;">
            <!-- Backdrop -->
            <div x-show="showLogoutModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-205"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-500/40 dark:bg-gray-900/60 backdrop-blur-sm transition-opacity" 
                 @click="showLogoutModal = false"></div>

            <!-- Modal Box -->
            <div x-show="showLogoutModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-205"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-gray-800 px-6 py-6 text-left shadow-xl transition-all w-full max-w-sm border border-gray-105 dark:border-gray-700/50 space-y-4 z-50">
                
                <div class="flex items-center space-x-3.5">
                    <div class="w-10 h-10 rounded-full bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-gray-850 dark:text-white">Konfirmasi Keluar</h4>
                        <p class="text-[11px] text-gray-400 dark:text-gray-400">Apakah Anda yakin ingin keluar dari sistem?</p>
                    </div>
                </div>

                <div class="flex space-x-3 pt-2">
                    <button type="button" @click="showLogoutModal = false" class="flex-1 px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 text-xs font-bold text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-center">
                        Batal
                    </button>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1 flex">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-xs font-bold text-white transition-colors text-center shadow-md shadow-rose-500/10">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
