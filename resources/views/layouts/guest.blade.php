<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $attributes->get('title') ?? config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('logo/Logo.ico') }}">

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            h1, h2, h3, h4, h5, h6 {
                font-family: 'Outfit', sans-serif;
            }
        </style>
    </head>
    <body class="text-slate-800 dark:text-slate-100 antialiased min-h-screen flex flex-col">
        
        <!-- Premium Cover Masjid Background with Overlays (overflow-hidden prevents white scrollbar gaps) -->
        <div class="min-h-screen w-full flex flex-col sm:justify-center items-center py-12 px-4 relative bg-cover bg-center bg-no-repeat shadow-inner overflow-hidden" style="background-image: linear-gradient(to bottom, rgba(6, 78, 59, 0.88), rgba(4, 47, 46, 0.94)), url('{{ asset('images/masjid.png') }}');">
            <!-- Floating light bubbles -->
            <div class="absolute w-96 h-96 rounded-full bg-amber-500/10 -top-12 -left-12 blur-3xl"></div>
            <div class="absolute w-80 h-80 rounded-full bg-teal-500/10 -bottom-12 -right-12 blur-3xl"></div>

            <!-- Back Button to Home (Smaller & Compact) -->
            <div class="absolute top-4 left-4 z-20">
                <a href="/" class="inline-flex items-center gap-1.5 text-emerald-100 hover:text-white font-bold text-[10px] bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-lg backdrop-blur-sm border border-white/10 transition shadow-sm uppercase tracking-wider">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    {{ __('Beranda') }}
                </a>
            </div>

            <!-- Logo & Brand Info -->
            <div class="flex flex-col items-center gap-3 relative z-10 text-center">
                <a href="/" class="group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-800 flex items-center justify-center shadow-lg shadow-emerald-950/20 border border-teal-500/35 ring-4 ring-white/10 hover:scale-105 hover:rotate-3 transition-all duration-300">
                        <img src="{{ asset('logo/Logo.png') }}" class="w-10 h-10 object-contain">
                    </div>
                </a>
                <div class="flex flex-col mt-1">
                    <span class="text-xl font-black tracking-wider text-white">UKM LABBAIK</span>
                    <span class="text-[9px] text-teal-300 font-extrabold tracking-widest uppercase -mt-0.5">POLITEKNIK NEGERI JEMBER</span>
                </div>
            </div>

            <!-- Form Card Slot -->
            <div class="w-full sm:max-w-md mt-6 px-8 py-8 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border border-teal-500/20 dark:border-slate-800/80 shadow-2xl rounded-3xl relative z-10 transition duration-300">
                {{ $slot }}
            </div>
        </div>

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                @if (session('status'))
                    Swal.fire({
                        title: 'Berhasil!',
                        text: "{{ session('status') }}",
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'rounded-3xl border border-gray-100 dark:border-gray-800 shadow-xl'
                        }
                    });
                @endif

                @if (session('verified_status'))
                    Swal.fire({
                        title: 'Diverifikasi!',
                        text: "{{ session('verified_status') }}",
                        icon: 'success',
                        timer: 3000,
                        showConfirmButton: false,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'rounded-3xl border border-emerald-500/20 dark:border-slate-800 shadow-xl'
                        }
                    });
                @endif
            });
        </script>
    </body>
</html>
