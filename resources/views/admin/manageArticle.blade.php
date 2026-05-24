<x-app-layout title="Manage Article | UKM Labbaik">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Kelola Artikel') }}
            </h2>
            <a href="{{ route('admin.addArticle') }}" class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-sm text-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                {{ __('Tambah Artikel Baru') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">


            <!-- Main Container -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-lg text-gray-800 dark:text-gray-200">{{ __('Daftar Seluruh Artikel') }}</h3>
                        <p class="text-sm text-gray-400 mt-1">{{ __('Total terdapat ') }} <span class="font-semibold text-teal-600 dark:text-teal-400">{{ $countArticle }}</span> {{ __(' artikel terdaftar') }}</p>
                    </div>
                </div>

                <!-- Table Content (Responsive wrapper) -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-55 dark:bg-gray-700/50 border-b border-gray-100 dark:border-gray-700 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                <th class="p-4 w-16 text-center">{{ __('No') }}</th>
                                <th class="p-4">{{ __('Sampul & Judul') }}</th>
                                <th class="p-4">{{ __('Kategori') }}</th>
                                <th class="p-4 text-center">{{ __('Tayangan') }}</th>
                                <th class="p-4 text-center">{{ __('Status') }}</th>
                                <th class="p-4">{{ __('Tanggal') }}</th>
                                <th class="p-4 text-center w-36">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm text-gray-700 dark:text-gray-300">
                            @forelse($articles as $index => $art)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition-all duration-150">
                                    <td class="p-4 text-center font-medium text-gray-400">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <!-- Image Preview -->
                                            <div class="w-12 h-12 rounded-lg bg-gray-100 dark:bg-gray-700 overflow-hidden flex-shrink-0 flex items-center justify-center border border-gray-200 dark:border-gray-600">
                                                @if($art->image)
                                                    <img src="{{ asset('storage/' . $art->image) }}" alt="Cover" class="w-full h-full object-cover">
                                                @else
                                                    <!-- Icon placeholder -->
                                                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                @endif
                                            </div>
                                            <!-- Title -->
                                            <div>
                                                <h4 class="font-bold text-gray-900 dark:text-gray-100 hover:text-teal-600 transition line-clamp-1">
                                                    <a href="{{ route('article.show', $art->slug) }}" target="_blank">{{ $art->title }}</a>
                                                </h4>
                                                <p class="text-xs text-gray-400 mt-0.5 flex items-center gap-1.5">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                                    {{ $art->user ? $art->user->name : 'Admin' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400">
                                            {{ $art->category->name }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-center font-semibold text-indigo-600 dark:text-indigo-400">
                                        {{ number_format($art->view_count) }}
                                    </td>
                                    <td class="p-4 text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $art->status == 'published' ? 'bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-400' }}">
                                            {{ $art->status == 'published' ? 'Published' : 'Draft' }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-xs text-gray-400">
                                        <div class="font-medium text-gray-600 dark:text-gray-400">{{ $art->created_at->format('d M Y') }}</div>
                                        <div class="mt-0.5 text-[10px]">{{ $art->created_at->format('H:i') }} WIB</div>
                                    </td>
                                    <td class="p-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.editArticle', $art->id) }}" class="p-2 bg-gray-50 hover:bg-teal-50 hover:text-teal-600 dark:bg-gray-700 dark:hover:bg-teal-900/30 dark:hover:text-teal-400 text-gray-500 rounded-lg border border-gray-200 dark:border-gray-600 transition" title="Edit Artikel">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </a>
                                            <!-- Delete Button -->
                                            <form action="{{ route('admin.deleteArticle', $art->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini? Tindakan ini tidak dapat dibatalkan.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 bg-gray-50 hover:bg-red-50 hover:text-red-600 dark:bg-gray-700 dark:hover:bg-red-900/30 dark:hover:text-red-400 text-gray-500 rounded-lg border border-gray-200 dark:border-gray-600 transition" title="Hapus Artikel">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-gray-400">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5a2 2 0 012-2h12a2 2 0 012 2z"></path></svg>
                                            <p>{{ __('Belum ada artikel yang tersedia.') }}</p>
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
