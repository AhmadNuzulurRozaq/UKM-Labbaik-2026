<x-app-layout title="Dashboard | UKM Labbaik">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Admin UKM Labbaik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">


            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Card Total Artikel -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all duration-300">
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Total Artikel') }}</p>
                            <h3 class="text-3xl font-bold text-teal-600 dark:text-teal-400 mt-2">{{ $articleCount }}</h3>
                            <p class="text-xs text-gray-400 mt-1">{{ __('Artikel terdaftar') }}</p>
                        </div>
                        <div class="p-3 bg-teal-50 dark:bg-teal-900/30 rounded-xl text-teal-600 dark:text-teal-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 012 2v8a2 2 0 01-2 2h-3m-1 0H9m-3 0h.01"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h6M7 12h8M7 16h8"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Card Total Kategori -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all duration-300">
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Total Kategori') }}</p>
                            <h3 class="text-3xl font-bold text-amber-500 dark:text-amber-400 mt-2">{{ $categoryCount }}</h3>
                            <p class="text-xs text-gray-400 mt-1">{{ __('Kategori artikel') }}</p>
                        </div>
                        <div class="p-3 bg-amber-50 dark:bg-amber-900/30 rounded-xl text-amber-500 dark:text-amber-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 6h11M9 12h11M9 18h11"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h2v2H4V6zm0 6h2v2H4v-2zm0 6h2v2H4v-2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Card Total Views -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all duration-300">
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Total Tayangan') }}</p>
                            <h3 class="text-3xl font-bold text-indigo-600 dark:text-indigo-400 mt-2">{{ number_format($totalViews) }}</h3>
                            <p class="text-xs text-gray-400 mt-1">{{ __('Total kali artikel dibaca') }}</p>
                        </div>
                        <div class="p-3 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl text-indigo-600 dark:text-indigo-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Recent Articles List (Left Column) -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700">
                    <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                        <h3 class="font-bold text-lg text-gray-800 dark:text-gray-200">{{ __('Artikel Terbaru') }}</h3>
                        <a href="{{ route('admin.manageArticle') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300 flex items-center gap-1 transition">
                            {{ __('Semua Artikel') }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($recentArticles as $art)
                            <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition duration-150">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-teal-50 dark:bg-teal-900/30 text-teal-600 dark:text-teal-400">
                                            {{ $art->category->name }}
                                        </span>
                                        <span class="text-xs font-medium px-2 py-0.5 rounded-full {{ $art->status == 'published' ? 'bg-green-50 text-green-600 dark:bg-green-900/20 dark:text-green-400' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400' }}">
                                            {{ $art->status == 'published' ? 'Published' : 'Draft' }}
                                        </span>
                                    </div>
                                    <h4 class="font-bold text-gray-900 dark:text-gray-100 line-clamp-1 hover:text-teal-600 transition">
                                        <a href="{{ route('article.show', $art->slug) }}" target="_blank">{{ $art->title }}</a>
                                    </h4>
                                    <p class="text-xs text-gray-400 flex items-center gap-4">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            {{ $art->created_at->diffForHumans() }}
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            {{ $art->view_count }} views
                                        </span>
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 self-end sm:self-center">
                                    <a href="{{ route('admin.editArticle', $art->id) }}" class="text-xs bg-gray-50 hover:bg-gray-100 text-gray-700 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-gray-300 font-bold px-3 py-1.5 rounded-lg border border-gray-200 dark:border-gray-600 flex items-center gap-1 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Edit
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                                {{ __('Belum ada artikel yang dibuat.') }}
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Quick Actions Dashboard (Right Column) -->
                <div class="space-y-6">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="font-bold text-lg text-gray-800 dark:text-gray-200 mb-4">{{ __('Tindakan Cepat') }}</h3>
                        <div class="flex flex-col gap-3">
                            <a href="{{ route('admin.addArticle') }}" class="w-full bg-teal-600 hover:bg-teal-700 text-white text-center font-bold py-3 px-4 rounded-xl flex items-center justify-center gap-2 shadow-sm transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                {{ __('Tulis Artikel Baru') }}
                            </a>
                            <a href="{{ route('admin.manageCategory') }}" class="w-full bg-amber-500 hover:bg-amber-600 text-white text-center font-bold py-3 px-4 rounded-xl flex items-center justify-center gap-2 shadow-sm transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 6h11M9 12h11M9 18h11"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h2v2H4V6zm0 6h2v2H4v-2zm0 6h2v2H4v-2z"></path></svg>
                                {{ __('Kelola Kategori') }}
                            </a>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-teal-800 to-emerald-950 text-white overflow-hidden shadow-sm sm:rounded-xl p-6 relative">
                        <div class="absolute -right-10 -bottom-10 opacity-10">
                            <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        </div>
                        <h4 class="font-bold text-lg mb-2">UKM Labbaik Polije</h4>
                        <p class="text-sm text-teal-100/90 leading-relaxed mb-4">
                            Sistem Informasi Artikel untuk Unit Kegiatan Mahasiswa Kerohanian Politeknik Negeri Jember. Jaga agar dakwah tulisan terus aktif dan memberi manfaat bagi civitas akademika!
                        </p>
                        <div class="text-xs text-teal-200">
                            v1.0.0 &bull; Laravel 12
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
