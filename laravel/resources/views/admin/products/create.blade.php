<x-admin-layout>
    <x-slot name="title">Tambah Produk</x-slot>

    <div class="max-w-4xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex items-center gap-3">
                <a href="{{ route('admin.produk.index') }}" class="p-2 text-gray-500 hover:bg-gray-200 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h3 class="font-bold text-gray-900 text-lg">Buat Produk Baru</h3>
            </div>

            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="form-label">Nama Produk <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="form-input @error('name') border-red-500 @enderror @error('slug') border-red-500 @enderror">
                        @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        @error('slug') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category_id" class="form-label">Kategori <span class="text-red-500">*</span></label>
                        <select id="category_id" name="category_id" required class="form-input @error('category_id') border-red-500 @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="price" class="form-label">Harga (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" id="price" name="price" value="{{ old('price', 0) }}" min="0" required class="form-input @error('price') border-red-500 @enderror">
                        @error('price') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="stock" class="form-label">Stok Awal <span class="text-red-500">*</span></label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}" min="0" required class="form-input @error('stock') border-red-500 @enderror">
                        @error('stock') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="form-label">Deskripsi Produk</label>
                    <textarea id="description" name="description" rows="4" class="form-input @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                    <div>
                        <label for="image" class="form-label">Foto Produk (Opsional)</label>
                        <input type="file" id="image" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-brand-50 file:text-brand-800 hover:file:bg-brand-100">
                        @error('image') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-2 mt-4 md:mt-0">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 text-brand-800 focus:ring-brand-800 rounded border-gray-300">
                        <label for="is_active" class="font-medium text-gray-700">Aktifkan Produk (Tampil di web)</label>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-gray-100">
                    <button type="submit" class="btn-brand">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
