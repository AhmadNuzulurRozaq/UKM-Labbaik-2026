<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Website Resmi UKM Labbaik Politeknik Negeri Jember - Menyemai Kebaikan, Menginspirasi Perubahan melalui Artikel, Kajian Islam, dan Kabar Kegiatan.">
    
    <title>Main | UKM Labbaik</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo/Logo.ico') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Dark Mode Checker -->
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }
        .pattern-bg {
            background-color: #064e3b;
            background-image: radial-gradient(rgba(245, 158, 11, 0.15) 1px, transparent 0), radial-gradient(rgba(245, 158, 11, 0.15) 1px, transparent 0);
            background-size: 24px 24px;
            background-position: 0 0, 12px 12px;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-100 min-h-screen flex flex-col transition-colors duration-300">
    
    <!-- Top Navigation Bar -->
    <nav class="sticky top-0 z-50 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200/60 dark:border-slate-800/60 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-3">
                    <!-- Logo / Branding -->
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-800 flex items-center justify-center shadow-md shadow-emerald-900/10 group-hover:scale-105 transition-all duration-300">
                            <img src="{{ asset('logo/Logo.png') }}">
                        </div>
                        <div class="flex flex-col">
                            <span class="text-lg font-black tracking-tight bg-gradient-to-r from-teal-800 to-emerald-600 dark:from-teal-300 dark:to-emerald-450 bg-clip-text text-transparent group-hover:text-teal-700 transition">UKM LABBAIK</span>
                            <span class="text-[9px] text-slate-400 font-semibold tracking-wider -mt-1">POLITEKNIK NEGERI JEMBER</span>
                        </div>
                    </a>
                </div>

                <!-- Right Side Action -->
                <div class="flex items-center gap-4">
                    <!-- Theme Toggle Button -->
                    <button id="theme-toggle" class="p-2.5 rounded-xl text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800 transition focus:outline-none">
                        <!-- Sun Icon (shown in dark mode) -->
                        <svg id="theme-toggle-light-icon" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.46 5.05L5.75 4.343a1 1 0 10-1.41 1.41L5.05 6.46zm2.12 8.486a1 1 0 01-1.414 0l-.707-.707a1 1 0 011.414-1.414l.707.707a1 1 0 010 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                        <!-- Moon Icon (shown in light mode) -->
                        <svg id="theme-toggle-dark-icon" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    </button>

                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-700 to-emerald-800 hover:from-teal-800 hover:to-emerald-900 text-white font-bold py-2.5 px-5 rounded-xl text-sm shadow-md shadow-teal-900/10 transition-all duration-300 hover:shadow-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.6" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                            {{ __('Panel Admin') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-teal-600 dark:text-slate-300 dark:hover:text-teal-400 transition">
                            {{ __('Masuk Admin') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="bg-cover bg-center text-white py-16 sm:py-24 relative overflow-hidden shadow-inner" style="background-image: linear-gradient(to bottom, rgba(6, 78, 59, 0.88), rgba(4, 47, 46, 0.94)), url('{{ asset('images/masjid.png') }}');">
        <!-- Floating shapes -->
        <div class="absolute w-[500px] h-[500px] rounded-full bg-amber-500/10 -top-40 -left-40 blur-3xl"></div>
        <div class="absolute w-[400px] h-[400px] rounded-full bg-teal-500/10 -bottom-20 -right-20 blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-350 border border-amber-500/35 uppercase tracking-widest mb-6">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                Official Article Portal
            </span>
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight max-w-4xl mx-auto leading-tight sm:leading-none">
                Bersama Labbaik,<br class="hidden sm:inline">
                <span class="bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-500 bg-clip-text text-transparent">Ayo Lebih Baik</span>
            </h1>
            <p class="mt-6 text-base sm:text-lg text-emerald-100/90 max-w-2xl mx-auto leading-relaxed font-light">
                Wadah penyaluran tulisan ilmiah, opini sosial, kajian Islam syar'i, dan kabar kegiatan mahasiswa UKM Labbaik Politeknik Negeri Jember.
            </p>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <!-- Left Side: Articles Grid (2/3 width) -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Search & Filters Container -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/60 dark:border-slate-800/60 shadow-sm space-y-5">
                    <!-- Search Bar -->
                    <form action="{{ route('home') }}" method="GET" class="relative">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari artikel kajian, tips, opini..." class="w-full pl-12 pr-24 py-3.5 bg-slate-50 dark:bg-slate-950 border-slate-200/80 dark:border-slate-800 rounded-xl focus:border-teal-500 focus:ring-teal-500 text-sm shadow-inner transition">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <div class="absolute right-2 top-1/2 -translate-y-1/2 flex items-center gap-1.5">
                            @if($search)
                                <a href="{{ route('home', array_filter(['category' => request('category')])) }}" class="text-xs text-slate-400 hover:text-slate-650 bg-slate-200/50 hover:bg-slate-200 px-2 py-1.5 rounded-lg transition">{{ __('Hapus') }}</a>
                            @endif
                            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs py-2 px-4 rounded-lg shadow-md transition">
                                {{ __('Cari') }}
                            </button>
                        </div>
                    </form>

                    <!-- Category Scrollable Badges -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider block">{{ __('Kategori Kajian') }}</label>
                        <div class="flex flex-wrap gap-2">
                            <!-- All Tab -->
                            <a href="{{ route('home', array_filter(['q' => $search])) }}" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold border transition duration-300 {{ !request('category') ? 'bg-teal-50 border-teal-200 text-teal-700 dark:bg-teal-950/45 dark:border-teal-900 dark:text-teal-400' : 'bg-slate-50/50 border-slate-200/80 text-slate-600 hover:bg-slate-100 hover:text-slate-800 dark:bg-slate-900 dark:border-slate-800 dark:text-slate-450 dark:hover:bg-slate-850' }}">
                                {{ __('Semua') }}
                            </a>
                            <!-- Individual Categories -->
                            @foreach($categories as $cat)
                                @if($cat->article_count > 0 || request('category') == $cat->slug)
                                    <a href="{{ route('home', array_filter(['category' => $cat->slug, 'q' => $search])) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold border transition duration-300 {{ request('category') == $cat->slug ? 'bg-teal-50 border-teal-200 text-teal-700 dark:bg-teal-950/45 dark:border-teal-900 dark:text-teal-400' : 'bg-slate-50/50 border-slate-200/80 text-slate-600 hover:bg-slate-100 hover:text-slate-800 dark:bg-slate-900 dark:border-slate-800 dark:text-slate-450 dark:hover:bg-slate-850' }}">
                                        {{ $cat->name }}
                                        <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ request('category') == $cat->slug ? 'bg-teal-200/60 text-teal-800 dark:bg-teal-900 dark:text-teal-350' : 'bg-slate-250 text-slate-500 dark:bg-slate-800 dark:text-slate-500' }}">{{ $cat->article_count }}</span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Active Filter Alert -->
                @if($selectedCategory || $search)
                    <div class="flex items-center justify-between p-4 bg-emerald-50 dark:bg-emerald-950/20 text-emerald-800 dark:text-emerald-450 rounded-xl border border-emerald-100 dark:border-emerald-900/60 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <span>
                                @if($selectedCategory && $search)
                                    Menampilkan hasil untuk kategori <strong class="underline">{{ $selectedCategory->name }}</strong> dan pencarian <strong class="underline">"{{ $search }}"</strong>
                                @elseif($selectedCategory)
                                    Menampilkan artikel dengan kategori <strong class="underline">{{ $selectedCategory->name }}</strong>
                                @else
                                    Menampilkan hasil pencarian untuk <strong class="underline">"{{ $search }}"</strong>
                                @endif
                            </span>
                        </div>
                        <a href="{{ route('home') }}" class="font-bold hover:text-emerald-950 dark:hover:text-white transition">{{ __('Reset Filter ×') }}</a>
                    </div>
                @endif

                <!-- Articles Cards Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @forelse($articles as $art)
                        <article class="bg-white dark:bg-slate-900 rounded-2xl overflow-hidden border border-slate-200/60 dark:border-slate-800/60 hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col group h-full">
                            <!-- Cover Image -->
                            <a href="{{ route('article.show', $art->slug) }}" class="relative aspect-video w-full bg-slate-100 dark:bg-slate-850 overflow-hidden block">
                                @if($art->image)
                                    <img src="{{ asset('storage/' . $art->image) }}" alt="{{ $art->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-all duration-500">
                                @else
                                    <!-- Beautiful CSS abstract geometric placeholder -->
                                    <div class="w-full h-full bg-gradient-to-br from-emerald-800 via-teal-900 to-emerald-950 flex flex-col items-center justify-center p-6 relative">
                                        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#f59e0b_1px,transparent_0)] bg-[size:16px_16px]"></div>
                                        <!-- Emblem L -->
                                        <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/10 flex items-center justify-center text-white/40 font-extrabold text-2xl tracking-wider">L</div>
                                        <span class="text-[9px] text-teal-300/60 font-semibold tracking-widest uppercase mt-3">UKM LABBAIK POLIJE</span>
                                    </div>
                                @endif
                                <!-- Category Badge -->
                                <span class="absolute top-4 left-4 bg-teal-800/90 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-lg border border-teal-500/20 shadow-sm uppercase tracking-wider">
                                    {{ $art->category->name }}
                                </span>
                            </a>

                            <!-- Card Body -->
                            <div class="p-6 flex-grow flex flex-col space-y-3">
                                <!-- Meta Info -->
                                <div class="flex items-center gap-4 text-xs text-slate-400">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ $art->created_at->format('d M Y') }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        {{ $art->view_count }} views
                                    </span>
                                </div>

                                <!-- Title -->
                                <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100 hover:text-teal-600 transition leading-snug line-clamp-2">
                                    <a href="{{ route('article.show', $art->slug) }}">{{ $art->title }}</a>
                                </h3>

                                <!-- Excerpt (stripped of tags and truncated) -->
                                <p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-3 leading-relaxed flex-grow">
                                    {{ Str::limit(strip_tags($art->content), 120) }}
                                </p>

                                <!-- Footer Info -->
                                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-350 flex items-center gap-1.5">
                                        @if($art->user && $art->user->avatar)
                                            <img src="{{ asset('storage/' . $art->user->avatar) }}" alt="{{ $art->user->name }}" class="w-6 h-6 rounded-full object-cover shadow-sm">
                                        @else
                                            <div class="w-6 h-6 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-800 flex items-center justify-center text-white text-[10px] font-black shadow-inner">
                                                {{ substr($art->user ? $art->user->name : 'A', 0, 1) }}
                                            </div>
                                        @endif
                                        {{ $art->user ? $art->user->name : 'Admin' }}
                                    </span>
                                    <a href="{{ route('article.show', $art->slug) }}" class="text-xs font-extrabold text-teal-700 hover:text-teal-850 dark:text-teal-400 dark:hover:text-teal-300 flex items-center gap-0.5 transition">
                                        {{ __('Baca') }}
                                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-1 sm:col-span-2 bg-white dark:bg-slate-900 rounded-2xl p-12 text-center text-slate-450 border border-slate-200/60 dark:border-slate-800/60 shadow-sm flex flex-col items-center gap-3">
                            <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <h4 class="font-bold text-lg text-slate-800 dark:text-slate-200">{{ __('Tidak Ada Artikel') }}</h4>
                            <p class="text-sm max-w-sm mx-auto leading-relaxed">{{ __('Belum ada artikel yang dipublikasikan pada kategori ini atau hasil pencarian Anda tidak ditemukan.') }}</p>
                            <a href="{{ route('home') }}" class="mt-2 inline-flex bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs py-2 px-4 rounded-lg shadow transition">{{ __('Tampilkan Semua') }}</a>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination Section -->
                <div class="pt-4">
                    {{ $articles->links() }}
                </div>

            </div>

            <!-- Right Side: Sidebar (1/3 width) -->
            <div class="space-y-8">
                
                <!-- Real-time Prayer Times & Digital Clock Widget -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/60 dark:border-slate-800/60 shadow-sm space-y-5 transition-colors duration-300">
                    <!-- Header -->
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-400 flex items-center justify-center shadow-inner">
                            <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-sm text-slate-850 dark:text-slate-100 tracking-tight">{{ __('Jadwal Sholat & Waktu') }}</h3>
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">{{ __('Jember & Sekitarnya') }}</p>
                        </div>
                    </div>

                    <!-- Digital Clock -->
                    <div class="bg-gradient-to-r from-teal-50/40 to-emerald-50/20 dark:from-slate-950 dark:to-slate-950 rounded-2xl p-4 border border-teal-500/10 dark:border-slate-800/60 text-center shadow-inner relative overflow-hidden">
                        <div class="absolute -right-8 -bottom-8 w-24 h-24 rounded-full bg-teal-500/5 blur-xl"></div>
                        <div class="absolute -left-8 -top-8 w-24 h-24 rounded-full bg-amber-500/5 blur-xl"></div>
                        
                        <!-- Digital Clock Numbers -->
                        <div id="live-clock" class="text-3xl font-black tracking-widest text-teal-800 dark:text-teal-450 font-mono leading-none">
                            00:00:00
                        </div>
                        
                        <!-- Calendar Dates -->
                        <div id="live-date" class="text-xs text-slate-650 dark:text-slate-400 font-semibold mt-2.5">
                            Loading date...
                        </div>
                        <div id="hijri-date" class="text-[10px] text-teal-750 dark:text-teal-400 font-bold mt-1.5 flex items-center justify-center gap-1">
                            <span class="inline-block w-1.5 h-1.5 rounded-full bg-teal-500 animate-pulse"></span>
                            <span>Loading Hijri...</span>
                        </div>
                    </div>

                    <!-- Prayer Times Grid -->
                    <div class="grid grid-cols-3 gap-2.5" id="prayer-grid">
                        <!-- Imsak -->
                        <div data-prayer="Imsak" class="bg-slate-50/50 dark:bg-slate-950/40 border border-slate-150 dark:border-slate-800/60 rounded-xl p-2 text-center flex flex-col items-center justify-center transition-all duration-300">
                            <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Imsak</span>
                            <span class="text-xs font-black text-slate-700 dark:text-slate-350 mt-1" id="time-Imsak">--:--</span>
                        </div>
                        <!-- Subuh -->
                        <div data-prayer="Fajr" class="bg-slate-50/50 dark:bg-slate-950/40 border border-slate-150 dark:border-slate-800/60 rounded-xl p-2 text-center flex flex-col items-center justify-center transition-all duration-300">
                            <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Subuh</span>
                            <span class="text-xs font-black text-slate-700 dark:text-slate-350 mt-1" id="time-Fajr">--:--</span>
                        </div>
                        <!-- Dzuhur -->
                        <div data-prayer="Dhuhr" class="bg-slate-50/50 dark:bg-slate-950/40 border border-slate-150 dark:border-slate-800/60 rounded-xl p-2 text-center flex flex-col items-center justify-center transition-all duration-300">
                            <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Dzuhur</span>
                            <span class="text-xs font-black text-slate-700 dark:text-slate-350 mt-1" id="time-Dhuhr">--:--</span>
                        </div>
                        <!-- Ashar -->
                        <div data-prayer="Asr" class="bg-slate-50/50 dark:bg-slate-950/40 border border-slate-150 dark:border-slate-800/60 rounded-xl p-2 text-center flex flex-col items-center justify-center transition-all duration-300">
                            <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Ashar</span>
                            <span class="text-xs font-black text-slate-700 dark:text-slate-350 mt-1" id="time-Asr">--:--</span>
                        </div>
                        <!-- Maghrib -->
                        <div data-prayer="Maghrib" class="bg-slate-50/50 dark:bg-slate-950/40 border border-slate-150 dark:border-slate-800/60 rounded-xl p-2 text-center flex flex-col items-center justify-center transition-all duration-300">
                            <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Maghrib</span>
                            <span class="text-xs font-black text-slate-700 dark:text-slate-350 mt-1" id="time-Maghrib">--:--</span>
                        </div>
                        <!-- Isya -->
                        <div data-prayer="Isha" class="bg-slate-50/50 dark:bg-slate-950/40 border border-slate-150 dark:border-slate-800/60 rounded-xl p-2 text-center flex flex-col items-center justify-center transition-all duration-300">
                            <span class="text-[9px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Isya</span>
                            <span class="text-xs font-black text-slate-700 dark:text-slate-350 mt-1" id="time-Isha">--:--</span>
                        </div>
                    </div>
                </div>

                <!-- About UKM Labbaik Polije Widget -->
                <div class="bg-gradient-to-br from-emerald-900 to-teal-950 text-white rounded-2xl p-6 border border-teal-850 shadow-md relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 opacity-5">
                        <svg class="w-36 h-36" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center font-extrabold text-lg text-amber-350"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path d="M0 0h24v24H0z" fill="none" /><path fill="currentColor" d="M11 17h2v-6h-2zm1.713-8.287Q13 8.425 13 8t-.288-.712T12 7t-.712.288T11 8t.288.713T12 9t.713-.288M12 22q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22m0-2q3.35 0 5.675-2.325T20 12t-2.325-5.675T12 4T6.325 6.325T4 12t2.325 5.675T12 20m0-8" /></svg></div>
                        <h3 class="font-extrabold text-lg tracking-tight">{{ __('Tentang UKM Labbaik') }}</h3>
                    </div>
                    <p class="text-sm text-emerald-100/90 leading-relaxed font-light mb-4">
                        Unit Kegiatan Mahasiswa (UKM) Labbaik merupakan organisasi mahasiswa kerohanian/keislaman resmi di Politeknik Negeri Jember yang berfokus pada pembinaan dakwah islamiyah, kepemimpinan Islami, dan pengabdian masyarakat.
                    </p>
                    <p class="text-sm text-emerald-100/90 leading-relaxed font-light mb-4">
                        Untuk informasi tentang kompetisi lomba dari UKM Kami, bisa di cek di akun instagram labbaikcompetition.polije atau klik link akun Instagram nya di bawah.
                    </p>
                    <div class="flex items-center gap-3 pt-2 border-t border-emerald-800/60 mb-3">
                        <span class="text-[10px] text-teal-350 font-bold uppercase tracking-wider">{{ __('Ikuti Kami :') }}</span>
                        <!-- Mock Instagram Icon -->
                        <a href="https://www.instagram.com/ukmlabbaik" target="_blank" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center transition" title="Instagram">
                            <svg class="w-4 h-4 text-emerald-100" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <!-- Mock YouTube Icon -->
                        <a href="https://www.youtube.com/channel/UCuc-KEI5YG17iLa6v6M6Bhw" target="_blank" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center transition" title="YouTube">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" width="1em" height="1em" viewBox="0 0 24 24"><path d="M0 0h24v24H0z" fill="none" /><path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="1.5" d="M22.54 6.42a2.77 2.77 0 0 0-1.945-1.957C18.88 4 12 4 12 4s-6.88 0-8.595.463A2.77 2.77 0 0 0 1.46 6.42C1 8.148 1 11.75 1 11.75s0 3.602.46 5.33a2.77 2.77 0 0 0 1.945 1.958C5.121 19.5 12 19.5 12 19.5s6.88 0 8.595-.462a2.77 2.77 0 0 0 1.945-1.958c.46-1.726.46-5.33.46-5.33s0-3.602-.46-5.33ZM9.75 15.021V8.48l5.75 3.271z" /></svg>
                        </a>
                        <a href="https://facebook.com" target="_blank" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center transition" title="YouTube">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    </div>
                    <div class="flex items-center gap-3 pt-2 border-t border-emerald-800/60">
                        <span class="text-[10px] text-teal-350 font-bold uppercase tracking-wider">{{ __('Labbaik Competition :') }}</span>
                        <!-- Mock Instagram Icon -->
                        <a href="https://www.instagram.com/labbaikcompetition.polije" target="_blank" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center transition" title="Instagram">
                            <svg class="w-4 h-4 text-emerald-100" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Popular Articles Widget -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200/60 dark:border-slate-800/60 shadow-sm space-y-5">
                    <h3 class="font-extrabold text-lg tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-500 animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        {{ __('Artikel Populer') }}
                    </h3>
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($popularArticles as $pop)
                            <div class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-3 group">
                                <span class="text-xs font-bold text-slate-300 group-hover:text-teal-600 transition pt-1">0{{ $loop->iteration }}</span>
                                <div class="space-y-1">
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200 leading-snug line-clamp-2 group-hover:text-teal-600 transition">
                                        <a href="{{ route('article.show', $pop->slug) }}">{{ $pop->title }}</a>
                                    </h4>
                                    <p class="text-[11px] text-slate-400 flex items-center gap-2">
                                        <span class="font-semibold text-teal-700 dark:text-teal-400">{{ $pop->category->name }}</span>
                                        <span>&bull;</span>
                                        <span>{{ $pop->view_count }} views</span>
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Academic Identity Widget -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200/60 dark:border-slate-800/60 shadow-sm text-center space-y-3">
                    <!-- Mosque illustration or design element -->
                    <div class="w-16 h-16 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 mx-auto flex items-center justify-center shadow-inner overflow-hidden p-2.5">
                        <img src="{{ asset('logo/logopolije.png') }}" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h4 class="font-extrabold text-sm text-slate-850 dark:text-slate-200">{{ __('Politeknik Negeri Jember') }}</h4>
                        <p class="text-xs text-slate-400 mt-1">Mengintegrasikan sains vokasi dengan ketaatan spiritual.</p>
                    </div>
                </div>

            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-12 transition">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12 pb-12 border-b border-slate-800/50">
                <!-- Column 1: Info UKM -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-emerald-700 flex items-center justify-center text-white font-extrabold text-base shadow">
                            <img src="{{ asset('logo/Logo.png') }}">
                        </div>
                        <div class="flex flex-col">
                            <span class="text-base font-extrabold text-white tracking-wider">UKM LABBAIK POLIJE</span>
                            <span class="text-[9px] text-slate-500 font-semibold tracking-wide">BERSAMA LABBAIK, AYO LEBIH BAIK</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed font-light">
                        Wadah pembinaan spiritual, keislaman, dan kemahasiswaan di Politeknik Negeri Jember. Menyemai dakwah tulisan untuk menginspirasi moralitas civitas akademika.
                    </p>
                </div>

                <!-- Column 2: Cepat Navigasi -->
                <div class="space-y-4">
                    <h4 class="text-sm font-extrabold text-white tracking-wider uppercase">{{ __('Navigasi Cepat') }}</h4>
                    <ul class="grid grid-cols-2 gap-2 text-xs">
                        <li><a href="{{ route('home') }}" class="hover:text-teal-400 transition">{{ __('Beranda') }}</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-teal-400 transition">{{ __('Login Admin') }}</a></li>
                        <li><a href="https://polije.ac.id" target="_blank" class="hover:text-teal-400 transition">{{ __('Polije Official') }}</a></li>
                    </ul>
                </div>

                <!-- Column 3: Sosmed & Kontak -->
                <div class="space-y-4">
                    <h4 class="text-sm font-extrabold text-white tracking-wider uppercase">{{ __('Media Sosial Kami') }}</h4>
                    <p class="text-xs text-slate-400 leading-relaxed font-light">
                        Ikuti kajian harian, dokumentasi event, dan video dakwah kreatif kami melalui platform berikut:
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/ukmlabbaik" target="_blank" class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-gradient-to-tr hover:from-amber-500 hover:via-pink-500 hover:to-purple-600 hover:text-white text-slate-350 flex items-center justify-center transition-all duration-300 shadow-sm" title="Instagram UKM Labbaik">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <!-- YouTube -->
                        <a href="https://www.youtube.com/channel/UCuc-KEI5YG17iLa6v6M6Bhw" target="_blank" class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-red-600 hover:text-white text-slate-350 flex items-center justify-center transition-all duration-300 shadow-sm" title="YouTube UKM Labbaik">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" width="1em" height="1em" viewBox="0 0 24 24"><path d="M0 0h24v24H0z" fill="none" /><path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="1.5" d="M22.54 6.42a2.77 2.77 0 0 0-1.945-1.957C18.88 4 12 4 12 4s-6.88 0-8.595.463A2.77 2.77 0 0 0 1.46 6.42C1 8.148 1 11.75 1 11.75s0 3.602.46 5.33a2.77 2.77 0 0 0 1.945 1.958C5.121 19.5 12 19.5 12 19.5s6.88 0 8.595-.462a2.77 2.77 0 0 0 1.945-1.958c.46-1.726.46-5.33.46-5.33s0-3.602-.46-5.33ZM9.75 15.021V8.48l5.75 3.271z" /></svg>
                        </a>
                        <!-- TikTok -->
                        <a href="mailto:ukm.labaik@polije.ac.id" target="_blank" class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-black hover:text-white text-slate-350 flex items-center justify-center transition-all duration-300 shadow-sm" title="Email UKM Labbaik">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" width="1em" height="1em" viewBox="0 0 24 24"><path d="M0 0h24v24H0z" fill="none" /><path fill="currentColor" d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2zm-2 0l-8 5l-8-5zm0 12H4V8l8 5l8-5z" /></svg>
                        </a>
                        <!-- Facebook -->
                        <a href="https://facebook.com" target="_blank" class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-blue-600 hover:text-white text-slate-350 flex items-center justify-center transition-all duration-300 shadow-sm" title="Facebook UKM Labbaik">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright Area -->
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
                <p>&copy; {{ date('Y') }} UKM Labbaik Politeknik Negeri Jember. Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-4 text-slate-500">
                    <span>{{ __('Nasi Padang IV | Teknik Informatika') }}</span>
                    <span>&bull;</span>
                    <a href="{{ route('login') }}" class="hover:text-teal-400 transition">{{ __('Admin Area') }}</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Real-time Prayer Times & Digital Clock Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM Elements
            const clockEl = document.getElementById('live-clock');
            const dateEl = document.getElementById('live-date');
            const hijriEl = document.getElementById('hijri-date');

            const fallbackTimings = {
                Imsak: "04:02",
                Fajr: "04:12",
                Dhuhr: "11:27",
                Asr: "14:47",
                Maghrib: "17:21",
                Isha: "18:35"
            };

            const hijriMonthsIndo = {
                "Muharram": "Muharram",
                "Safar": "Safar",
                "Rabīʿ al-awwal": "Rabi'ul Awal",
                "Rabīʿ al-thānī": "Rabi'ul Akhir",
                "Jumādā al-ūlā": "Jumadil Awal",
                "Jumādā al-ākhirah": "Jumadil Akhir",
                "Rajab": "Rajab",
                "Shaʿbān": "Sya'ban",
                "Ramaḍān": "Ramadhan",
                "Shawwāl": "Syawal",
                "Dhū al-Qaʿdah": "Dzulqa'dah",
                "Dhū al-Ḥijjah": "Dzulhijjah",
                "Rabi' al-awwal": "Rabi'ul Awal",
                "Rabi' al-thani": "Rabi'ul Akhir",
                "Jumada al-ula": "Jumadil Awal",
                "Jumada al-akhira": "Jumadil Akhir",
                "Shaban": "Sya'ban",
                "Ramadan": "Ramadhan",
                "Shawwal": "Syawal",
                "Dhu al-Qadah": "Dzulqa'dah",
                "Dhu al-Hijjah": "Dzulhijjah"
            };

            let timingsData = null;

            // Update Clock & Date
            function updateClock() {
                const now = new Date();
                
                // Live Digital Clock
                const hrs = String(now.getHours()).padStart(2, '0');
                const mins = String(now.getMinutes()).padStart(2, '0');
                const secs = String(now.getSeconds()).padStart(2, '0');
                clockEl.textContent = `${hrs}:${mins}:${secs}`;

                // Live Date (Gregorian) in Indonesian
                const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
                dateEl.textContent = new Intl.DateTimeFormat('id-ID', options).format(now);

                // Highlight next prayer time
                if (timingsData) {
                    highlightNextPrayer(now.getHours(), now.getMinutes());
                }
            }

            // Convert "HH:MM" to minutes-since-midnight
            function toMinutes(timeStr) {
                const parts = timeStr.split(':');
                if (parts.length < 2) return 0;
                const h = parseInt(parts[0], 10);
                const m = parseInt(parts[1], 10);
                return h * 60 + m;
            }

            // Highlight the active next prayer
            function highlightNextPrayer(currHour, currMin) {
                const nowMinutes = currHour * 60 + currMin;
                const prayers = [
                    { name: 'Imsak', key: 'Imsak' },
                    { name: 'Fajr', key: 'Fajr' },
                    { name: 'Dhuhr', key: 'Dhuhr' },
                    { name: 'Asr', key: 'Asr' },
                    { name: 'Maghrib', key: 'Maghrib' },
                    { name: 'Isha', key: 'Isha' }
                ];

                const prayerList = prayers.map(p => {
                    const timeStr = timingsData[p.key] || fallbackTimings[p.key];
                    const cleanedTime = timeStr.split(' ')[0]; // clean WIB or timezone
                    return {
                        name: p.name,
                        key: p.key,
                        minutes: toMinutes(cleanedTime)
                    };
                });

                // Find next prayer (chronologically greater than current minutes)
                let nextPrayer = null;
                for (let i = 0; i < prayerList.length; i++) {
                    if (prayerList[i].minutes > nowMinutes) {
                        nextPrayer = prayerList[i];
                        break;
                    }
                }

                // If past Isha, the next prayer is Imsak of the next day
                if (!nextPrayer) {
                    nextPrayer = prayerList[0]; // Imsak
                }

                // Apply CSS Highlight Classes
                prayers.forEach(p => {
                    const card = document.querySelector(`[data-prayer="${p.key}"]`);
                    const timeSpan = document.getElementById(`time-${p.key}`);
                    if (!card) return;

                    if (p.key === nextPrayer.key) {
                        card.className = "bg-amber-500/10 dark:bg-amber-500/10 border-amber-500/70 dark:border-amber-500/60 rounded-xl p-2 text-center flex flex-col items-center justify-center scale-[1.04] shadow-sm ring-1 ring-amber-500/35 transition-all duration-300";
                        timeSpan.className = "text-xs font-black text-amber-600 dark:text-amber-450 mt-1";
                    } else {
                        card.className = "bg-slate-50/50 dark:bg-slate-950/40 border border-slate-150 dark:border-slate-800/60 rounded-xl p-2 text-center flex flex-col items-center justify-center transition-all duration-300";
                        timeSpan.className = "text-xs font-black text-slate-700 dark:text-slate-350 mt-1";
                    }
                });
            }

            // Render Prayer Timings into DOM
            function renderTimings(timings) {
                Object.keys(timings).forEach(key => {
                    const el = document.getElementById(`time-${key}`);
                    if (el) {
                        el.textContent = timings[key].split(' ')[0];
                    }
                });
            }

            // Map Hijri Month English to Indonesian
            function formatHijriDate(hijriData) {
                const day = hijriData.day;
                const year = hijriData.year;
                const enMonth = hijriData.month.en;
                const idMonth = hijriMonthsIndo[enMonth] || enMonth.replace(/[^\w\s]/g, '');
                return `${day} ${idMonth} ${year} H`;
            }

            // Fetch timings from API or Local Storage
            function loadPrayerTimes() {
                const todayStr = new Date().toISOString().split('T')[0];
                const cachedData = localStorage.getItem('jember_prayer_times');
                const cachedDate = localStorage.getItem('jember_prayer_times_date');

                if (cachedData && cachedDate === todayStr) {
                    try {
                        const parsed = JSON.parse(cachedData);
                        timingsData = parsed.timings;
                        renderTimings(timingsData);
                        if (parsed.hijri) {
                            hijriEl.innerHTML = `<span class="inline-block w-1.5 h-1.5 rounded-full bg-teal-500"></span> <span>${parsed.hijri}</span>`;
                        }
                        updateClock();
                        return;
                    } catch (e) {
                        console.error("Failed to parse cached prayer times, refetching...", e);
                    }
                }

                // Aladhan API for Jember, method 20 is Kemenag RI
                const apiUrl = `https://api.aladhan.com/v1/timingsByCity?city=Jember&country=Indonesia&method=20`;

                fetch(apiUrl)
                    .then(response => response.json())
                    .then(result => {
                        if (result.code === 200 && result.data) {
                            const timings = result.data.timings;
                            const hijriObj = result.data.date.hijri;
                            const hijriString = formatHijriDate(hijriObj);

                            timingsData = timings;
                            renderTimings(timings);
                            hijriEl.innerHTML = `<span class="inline-block w-1.5 h-1.5 rounded-full bg-teal-500"></span> <span>${hijriString}</span>`;

                            // Save to local cache
                            localStorage.setItem('jember_prayer_times', JSON.stringify({ timings, hijri: hijriString }));
                            localStorage.setItem('jember_prayer_times_date', todayStr);
                            
                            updateClock();
                        } else {
                            throw new Error("Invalid API response status");
                        }
                    })
                    .catch(error => {
                        console.warn("Using fallback prayer times due to error:", error);
                        // Offline fallback
                        timingsData = fallbackTimings;
                        renderTimings(fallbackTimings);
                        hijriEl.innerHTML = `<span class="inline-block w-1.5 h-1.5 rounded-full bg-teal-500 animate-pulse"></span> <span>Zona Waktu Jember</span>`;
                        updateClock();
                    });
            }

            // Initialize clock tick and load data
            setInterval(updateClock, 1000);
            loadPrayerTimes();
        });
    </script>
    <!-- Theme Toggle Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var themeToggleDarkIcons = document.querySelectorAll('#theme-toggle-dark-icon, #theme-toggle-dark-icon-mobile');
            var themeToggleLightIcons = document.querySelectorAll('#theme-toggle-light-icon, #theme-toggle-light-icon-mobile');

            if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                themeToggleLightIcons.forEach(function(el) { el.classList.remove('hidden'); });
            } else {
                themeToggleDarkIcons.forEach(function(el) { el.classList.remove('hidden'); });
            }

            var themeToggleButtons = document.querySelectorAll('#theme-toggle, #theme-toggle-mobile');
            themeToggleButtons.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    themeToggleDarkIcons.forEach(function(el) { el.classList.toggle('hidden'); });
                    themeToggleLightIcons.forEach(function(el) { el.classList.toggle('hidden'); });

                    if (localStorage.getItem('color-theme')) {
                        if (localStorage.getItem('color-theme') === 'light') {
                            document.documentElement.classList.add('dark');
                            localStorage.setItem('color-theme', 'dark');
                        } else {
                            document.documentElement.classList.remove('dark');
                            localStorage.setItem('color-theme', 'light');
                        }
                    } else {
                        if (document.documentElement.classList.contains('dark')) {
                            document.documentElement.classList.remove('dark');
                            localStorage.setItem('color-theme', 'light');
                        } else {
                            document.documentElement.classList.add('dark');
                            localStorage.setItem('color-theme', 'dark');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
