<x-app-layout title="Edit Article | UKM Labbaik">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Artikel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="font-bold text-lg text-gray-800 dark:text-gray-200">{{ __('Edit Artikel') }}</h3>
                    <p class="text-sm text-gray-400 mt-1">{{ __('Silakan sesuaikan isi artikel di bawah ini, kemudian simpan perubahan.') }}</p>
                </div>

                <form action="{{ route('admin.updateArticle', $article->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Title Input -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('Judul Artikel') }} <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}" required placeholder="Contoh: Kajian Rutin UKM Labbaik..." class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm">
                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Category Input -->
                        <div>
                            <label for="category_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('Kategori') }} <span class="text-red-500">*</span></label>
                            <select name="category_id" id="category_id" required class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm">
                                <option value="" disabled>{{ __('Pilih Kategori') }}</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status Input -->
                        <div>
                            <label for="status" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('Status Publikasi') }} <span class="text-red-500">*</span></label>
                            <select name="status" id="status" required class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm">
                                <option value="draft" {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>{{ __('Draft (Simpan Sementara)') }}</option>
                                <option value="published" {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>{{ __('Published (Terbitkan Sekarang)') }}</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Cover Image Input with preview -->
                    <div x-data="imageViewer('{{ $article->image ? asset('storage/' . $article->image) : '' }}')">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('Gambar Sampul') }}</label>
                        <div class="mt-2 flex flex-col md:flex-row items-center gap-4">
                            <!-- Preview Box -->
                            <div class="w-full md:w-48 h-32 rounded-xl bg-gray-55 dark:bg-gray-700 border border-dashed border-gray-300 dark:border-gray-600 overflow-hidden flex items-center justify-center relative">
                                <template x-if="imageUrl">
                                    <img :src="imageUrl" alt="Preview Image" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!imageUrl">
                                    <div class="text-center p-4">
                                        <svg class="mx-auto h-8 w-8 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p class="text-xs text-gray-400 mt-1">{{ __('Belum ada gambar') }}</p>
                                    </div>
                                </template>
                            </div>
                            
                            <!-- File Input Button -->
                            <div class="flex-1 w-full">
                                <input type="file" name="image" id="image" accept="image/*" @change="fileChosen" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 dark:file:bg-teal-900/30 dark:file:text-teal-400">
                                <p class="text-xs text-gray-400 mt-2">{{ __('Unggah gambar baru jika ingin mengganti gambar sampul saat ini. Maksimal 2MB (PNG, JPG, JPEG, WEBP).') }}</p>
                            </div>
                        </div>
                        @error('image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Content Textarea -->
                    <div>
                        <label for="content" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">{{ __('Konten Artikel') }} <span class="text-red-500">*</span></label>
                        <textarea name="content" id="content" rows="12" required placeholder="Tulis isi artikel lengkap di sini..." class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm leading-relaxed">{{ old('content', $article->content) }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('admin.manageArticle') }}" class="px-5 py-2.5 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-bold rounded-xl border border-gray-200 dark:border-gray-600 text-sm transition">
                            {{ __('Batal') }}
                        </a>
                        <button type="submit" class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl text-sm shadow-sm transition">
                            {{ __('Simpan Perubahan') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- AlpineJS Image Preview Utility -->
    <script>
        function imageViewer(initialUrl = '') {
            return {
                imageUrl: initialUrl,
                fileChosen(event) {
                    this.fileToDataUrl(event, src => this.imageUrl = src);
                },
                fileToDataUrl(event, callback) {
                    if (!event.target.files.length) return;
                    let file = event.target.files[0],
                        reader = new FileReader();
                    reader.readAsDataURL(file);
                    reader.onload = e => callback(e.target.result);
                }
            }
        }
    </script>
</x-app-layout>
