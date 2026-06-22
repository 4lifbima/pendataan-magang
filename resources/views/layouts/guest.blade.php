<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Autentikasi - Pendataan Magang 2026</title>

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
    <body class="text-gray-900 dark:text-gray-100 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-100 relative overflow-hidden">
            <!-- Decorative blur objects -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl -z-10 -mr-20 -mt-20"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl -z-10 -ml-20 -mb-20"></div>

            <div class="mb-8 flex flex-col items-center">
                <a href="/" class="flex items-center space-x-3 group">
                    <img src="/ung.png" class="h-12 w-auto object-contain transition-transform group-hover:scale-105" alt="Logo UNG">
                    <div class="text-left">
                        <span class="block text-lg font-extrabold tracking-tight text-black leading-none">MAGANG <span class="text-teal-400">2026</span></span>
                        <span class="block text-[9px] text-gray-400 font-bold uppercase mt-1 tracking-wider">Teknik Informatika UNG</span>
                    </div>
                </a>
            </div>

            <div class="w-[92%] sm:w-full sm:max-w-md px-6 sm:px-8 py-8 sm:py-10 bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl border border-gray-100 dark:border-gray-700/50 shadow-2xl rounded-2xl mx-auto">
                {{ $slot }}
            </div>

            <!-- Footer info -->
            <div class="mt-8 text-center text-xs text-gray-500">
                <p>&copy; 2026 Sistem Pendataan Magang. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </body>
</html>
