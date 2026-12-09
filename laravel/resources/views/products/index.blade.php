<x-app-layout>
    <x-slot name="title">Katalog Produk</x-slot>

    {{-- Page Header with Sharp Medicine Flat Lay Background & Bening (Transparent) Box --}}
    <div class="relative min-h-[340px] md:min-h-[400px] flex items-center justify-center text-center overflow-hidden py-12 md:py-16 bg-[#051F20]">
        {{-- Background Image: 100% Sharp & Unblurred --}}
        <div class="absolute inset-0 z-0 overflow-hidden">
            <img src="{{ asset('images/product-banner.jpg') }}" 
                 alt="Katalog Produk Apotek Kinanthi" 
                 class="w-full h-full object-cover object-center select-none pointer-events-none"
                 loading="eager"
                 fetchpriority="high">
        </div>

        {{-- Foreground Bening (Transparent) Box --}}
        <div class="relative z-10 max-w-3xl mx-auto px-4 sm:px-6 w-full">
            <div class="p-8 sm:p-10 md:p-12 rounded-2xl sm:rounded-3xl transition-all duration-300"
                 style="background: rgba(0, 0, 0, 0.35); border: 1.5px solid rgba(255, 255, 255, 0.45); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), inset 0 0 20px rgba(255, 255, 255, 0.1);">
                
                {{-- Badge --}}
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full mb-5 shadow-sm text-xs font-extrabold uppercase tracking-widest text-white"
                     style="background: rgba(255, 255, 255, 0.2); border: 1px solid rgba(255, 255, 255, 0.4); text-shadow: 0 1px 4px rgba(0,0,0,0.6);">
                    <span class="w-2 h-2 rounded-full bg-[#8EB69B] animate-pulse"></span>
                    <span>Apotek Kinanthi</span>
                </div>

                {{-- Title --}}
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black mb-4 leading-tight text-white tracking-tight"
                    style="text-shadow: 0 3px 12px rgba(0, 0, 0, 0.9), 0 1px 4px rgba(0, 0, 0, 0.8);">
                    Katalog Produk <br class="hidden sm:block"><span class="text-[#DAF1DE]">Kinanthi</span>
                </h1>

                {{-- Subtitle --}}
                <p class="text-white text-base sm:text-lg md:text-xl font-medium max-w-xl mx-auto leading-relaxed"
                   style="text-shadow: 0 2px 8px rgba(0, 0, 0, 0.9), 0 1px 3px rgba(0, 0, 0, 0.8);">
                    Temukan berbagai obat, suplemen, dan alat kesehatan berkualitas untuk Anda dan keluarga.
                </p>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8">
                
                {{-- Sidebar Filters --}}
                <div class="lg:w-1/4">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
                        <h3 class="font-bold text-gray-900 text-lg mb-4 pb-4 border-b border-gray-100 flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            Filter & Cari
                        </h3>
                        
                        <form action="{{ route('produk.index') }}" method="GET" class="space-y-6">
                            {{-- Search --}}
                            <div>
                                <label for="cari" class="form-label text-sm">Pencarian</label>
                                <div class="relative">
                                    <input type="text" id="cari" name="cari" value="{{ request('cari') }}" class="form-input pl-10 text-sm" placeholder="Nama produk...">
                                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                            </div>
                            
                            {{-- Categories --}}
                            <div>
                                <label class="form-label text-sm mb-3">Kategori</label>
                                <div class="space-y-2">
                                    <div class="flex items-center">
                                        <input type="radio" id="cat_all" name="kategori" value="" {{ request('kategori') == '' ? 'checked' : '' }} class="w-4 h-4 text-brand-800 focus:ring-brand-800 border-gray-300">
                                        <label for="cat_all" class="ml-2 text-sm text-gray-700">Semua Kategori</label>
                                    </div>
                                    @foreach($categories as $category)
                                    <div class="flex items-center">
                                        <input type="radio" id="cat_{{ $category->id }}" name="kategori" value="{{ $category->slug }}" {{ request('kategori') == $category->slug ? 'checked' : '' }} class="w-4 h-4 text-brand-800 focus:ring-brand-800 border-gray-300">
                                        <label for="cat_{{ $category->id }}" class="ml-2 text-sm text-gray-700">{{ $category->name }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="pt-4 border-t border-gray-100 flex gap-2">
                                <button type="submit" class="btn-brand w-full justify-center py-2 text-sm">Terapkan</button>
                                @if(request()->hasAny(['cari', 'kategori']))
                                <a href="{{ route('produk.index') }}" class="btn-brand-outline px-3 py-2 text-sm flex-shrink-0" title="Reset Filter">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Products Grid --}}
                <div class="lg:w-3/4">
                    {{-- Active Filters Info --}}
                    @if(request()->hasAny(['cari', 'kategori']))
                    <div class="bg-white px-4 py-3 rounded-xl border border-gray-200 mb-6 flex flex-wrap gap-2 items-center text-sm text-gray-600">
                        <span>Menampilkan hasil untuk:</span>
                        @if(request('cari'))
                            <span class="badge-blue px-3 py-1">Pencarian: "{{ request('cari') }}"</span>
                        @endif
                        @if(request('kategori'))
                            @php $catName = $categories->where('slug', request('kategori'))->first()->name ?? request('kategori'); @endphp
                            <span class="badge-green px-3 py-1">Kategori: {{ $catName }}</span>
                        @endif
                    </div>
                    @endif

                    @if($products->count() > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                            @foreach($products as $product)
                            <div class="card group hover:-translate-y-1 transition duration-300 flex flex-col h-full border-gray-200">
                                <div class="aspect-square bg-gray-100 overflow-hidden relative">
                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    
                                    @if($product->stock <= 0)
                                    <div class="absolute inset-0 bg-white/60 backdrop-blur-sm flex items-center justify-center">
                                        <span class="bg-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">Stok Habis</span>
                                    </div>
                                    @elseif($product->stock <= 10)
                                    <div class="absolute top-2 right-2 px-2 py-1 bg-red-500 text-white text-[10px] font-bold rounded shadow-sm">
                                        Sisa {{ $product->stock }}
                                    </div>
                                    @endif
                                </div>
                                <div class="p-4 flex flex-col flex-grow">
                                    <span class="text-[10px] uppercase font-bold text-gray-400 mb-1 tracking-wider">{{ $product->category->name }}</span>
                                    <h3 class="font-bold text-gray-900 text-sm mb-2 group-hover:text-brand-800 line-clamp-2 leading-tight flex-grow">{{ $product->name }}</h3>
                                    
                                    <div class="mt-auto">
                                        <div class="text-brand-800 font-extrabold">{{ $product->formattedPrice() }}</div>
                                        {{-- BEFORE --}}
                                        {{-- @if($product->stock > 0)
                                        <button onclick="alert('Fitur keranjang akan segera hadir! Untuk saat ini, silakan hubungi CS kami melalui Chat untuk pemesanan.')" class="mt-3 w-full py-2 bg-brand-50 text-brand-800 text-sm font-medium rounded-lg hover:bg-brand-800 hover:text-white transition-colors flex items-center justify-center gap-1.5 border border-brand-200 hover:border-brand-800">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                            Pesan
                                        </button>
                                        @else
                                        <button disabled class="mt-3 w-full py-2 bg-gray-100 text-gray-400 text-sm font-medium rounded-lg cursor-not-allowed">Habis</button>
                                        @endif --}}
                                        
                                        {{-- AFTER --}}
                                        <a href="{{ route('products.show', $product->id) }}" class="mt-3 w-full py-2 bg-brand-50 text-brand-800 text-sm font-medium rounded-lg hover:bg-brand-800 hover:text-white transition-colors flex items-center justify-center gap-1.5 border border-brand-200 hover:border-brand-800">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Detail Produk
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-10">
                            {{ $products->links() }}
                        </div>
                    @else
                        <div class="bg-white p-12 text-center rounded-2xl border border-gray-200">
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Produk Tidak Ditemukan</h3>
                            <p class="text-gray-500 mb-6">Maaf, kami tidak menemukan produk yang sesuai dengan kriteria pencarian Anda.</p>
                            <a href="{{ route('produk.index') }}" class="btn-brand">Reset Filter Pencarian</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
