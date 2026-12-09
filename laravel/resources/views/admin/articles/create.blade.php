<x-admin-layout>
    <x-slot name="title">Tulis Artikel Baru</x-slot>

    <div class="max-w-5xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex items-center gap-3">
                <a href="{{ route('admin.artikel.index') }}" class="p-2 text-gray-500 hover:bg-gray-200 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h3 class="font-bold text-gray-900 text-lg">Buat Artikel Baru</h3>
            </div>

            <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf
                
                <div>
                    <label for="title" class="form-label">Judul Artikel <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required class="form-input @error('title') border-red-500 @enderror" placeholder="Contoh: Manfaat Daun Kelor untuk Kesehatan">
                    @error('title') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="excerpt" class="form-label">Kutipan Singkat (Excerpt)</label>
                    <textarea id="excerpt" name="excerpt" rows="2" class="form-input @error('excerpt') border-red-500 @enderror" placeholder="Tuliskan ringkasan singkat artikel... (Opsional)">{{ old('excerpt') }}</textarea>
                    @error('excerpt') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="content" class="form-label">Isi Artikel <span class="text-red-500">*</span></label>
                    <textarea id="content" name="content" rows="12" required class="form-input font-mono text-sm @error('content') border-red-500 @enderror" placeholder="Tuliskan isi lengkap artikel di sini. Anda dapat menggunakan format HTML dasar seperti <b>, <i>, <br>, <p>.">{{ old('content') }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Gunakan tag HTML dasar untuk format teks.</p>
                    @error('content') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                    <div>
                        <label for="thumbnail" class="form-label">Thumbnail Artikel (Opsional)</label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-brand-50 file:text-brand-800 hover:file:bg-brand-100">
                        @error('thumbnail') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-2 mt-4 md:mt-0">
                        <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }} class="w-4 h-4 text-brand-800 focus:ring-brand-800 rounded border-gray-300">
                        <label for="is_published" class="font-medium text-gray-700">Publikasikan Sekarang</label>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-gray-100">
                    <button type="submit" class="btn-brand">Simpan Artikel</button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
