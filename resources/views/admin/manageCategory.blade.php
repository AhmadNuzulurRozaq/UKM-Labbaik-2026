<x-app-layout title="Manage Category | UKM Labbaik">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Kelola Kategori') }}
        </h2>
    </x-slot>

    <div class="py-12">


            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Side: Table of Categories (2/3 width on desktop) -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700">
                    <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                        <h3 class="font-bold text-lg text-gray-800 dark:text-gray-200">{{ __('Daftar Kategori') }}</h3>
                        <p class="text-sm text-gray-400 mt-1">{{ __('Kategori yang digunakan untuk mengelompokkan artikel UKM Labbaik Polije.') }}</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-55 dark:bg-gray-700/50 border-b border-gray-100 dark:border-gray-700 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    <th class="p-4 w-16 text-center">{{ __('No') }}</th>
                                    <th class="p-4">{{ __('Nama Kategori') }}</th>
                                    <th class="p-4">{{ __('Deskripsi') }}</th>
                                    <th class="p-4 text-center w-28">{{ __('Artikel') }}</th>
                                    <th class="p-4 text-center w-28">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm text-gray-700 dark:text-gray-300">
                                @forelse($categories as $index => $cat)
                                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition-all duration-150">
                                        <td class="p-4 text-center font-medium text-gray-400">
                                            {{ $index + 1 }}
                                        </td>
                                        <td class="p-4 font-bold text-gray-900 dark:text-gray-100">
                                            <div>{{ $cat->name }}</div>
                                            <div class="text-[10px] text-gray-400 font-normal mt-0.5">slug: <code class="bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">{{ $cat->slug }}</code></div>
                                        </td>
                                        <td class="p-4 text-xs text-gray-550 dark:text-gray-400 max-w-xs truncate" title="{{ $cat->description }}">
                                            {{ $cat->description ?: '-' }}
                                        </td>
                                        <td class="p-4 text-center">
                                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-xs font-bold bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400">
                                                {{ $cat->article_count }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <!-- Edit Button -->
                                                <a href="{{ route('admin.editCategory', $cat->id) }}" class="p-2 bg-gray-50 hover:bg-amber-50 hover:text-amber-600 dark:bg-gray-700 dark:hover:bg-amber-900/30 dark:hover:text-amber-400 text-gray-500 rounded-lg border border-gray-200 dark:border-gray-600 transition" title="Edit Kategori">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </a>
                                                <!-- Delete Button -->
                                                <form action="{{ route('admin.deleteCategory', $cat->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Seluruh artikel di dalam kategori ini akan ikut TERHAPUS secara permanen!');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-2 bg-gray-50 hover:bg-red-50 hover:text-red-600 dark:bg-gray-700 dark:hover:bg-red-900/30 dark:hover:text-red-400 text-gray-500 rounded-lg border border-gray-200 dark:border-gray-600 transition" title="Hapus Kategori">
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
                                        <td colspan="5" class="p-8 text-center text-gray-400">
                                            {{ __('Belum ada kategori.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Side: Add Category Form (1/3 width on desktop) -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700 h-fit">
                    <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                        <h3 class="font-bold text-lg text-gray-800 dark:text-gray-200">{{ __('Tambah Kategori Baru') }}</h3>
                        <p class="text-sm text-gray-400 mt-1">{{ __('Buat kategori pengelompokkan baru.') }}</p>
                    </div>

                    <form action="{{ route('admin.storeCategory') }}" method="POST" class="p-6 space-y-4">
                        @csrf

                        <!-- Category Name -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('Nama Kategori') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" required placeholder="Contoh: Fiqih Kontemporer" class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category Description -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('Deskripsi') }}</label>
                            <textarea name="description" id="description" rows="4" placeholder="Tulis deskripsi singkat kategori ini..." class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm"></textarea>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button type="submit" class="w-full py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl text-sm shadow-sm transition">
                                {{ __('Simpan Kategori') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
