<x-app-layout>
    <x-slot name="title">Detail Produk - {{ $product->name }}</x-slot>

    {{-- Page Header with Sharp Medicine Flat Lay Background & Contrast Box --}}
    <div class="relative min-h-[220px] md:min-h-[280px] flex items-center justify-center text-center overflow-hidden py-10 md:py-14 bg-[#051F20]">
        {{-- Background Image: 100% Sharp & Unblurred --}}
        <div class="absolute inset-0 z-0 overflow-hidden">
            <img src="{{ asset('images/product-banner.jpg') }}" 
                 alt="Detail Produk" 
                 class="w-full h-full object-cover object-center select-none pointer-events-none"
                 loading="eager"
                 fetchpriority="high">
        </div>

        {{-- Foreground Bening (Transparent) Box --}}
        <div class="relative z-10 max-w-xl mx-auto px-4 sm:px-6 w-full">
            <div class="p-6 sm:p-8 rounded-2xl md:rounded-3xl"
                 style="background: rgba(0, 0, 0, 0.35); border: 1.5px solid rgba(255, 255, 255, 0.45); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), inset 0 0 20px rgba(255, 255, 255, 0.1);">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full mb-3 shadow-sm text-xs font-bold uppercase tracking-widest text-white"
                     style="background: rgba(255, 255, 255, 0.2); border: 1px solid rgba(255, 255, 255, 0.4); text-shadow: 0 1px 4px rgba(0,0,0,0.6);">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#8EB69B] animate-pulse"></span>
                    <span>Apotek Kinanthi</span>
                </div>
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white leading-tight"
                    style="text-shadow: 0 3px 12px rgba(0, 0, 0, 0.9), 0 1px 4px rgba(0, 0, 0, 0.8);">Detail Produk</h1>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="py-12 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Tombol Kembali --}}
            <div class="mb-6">
                <a href="{{ route('produk.index') }}" class="inline-flex items-center text-brand-800 hover:text-brand-900 font-medium gap-2 group transition-colors">
                    <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Katalog
                </a>
            </div>

            {{-- Detail Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="md:flex">
                    {{-- Gambar --}}
                    <div class="md:w-1/2 bg-gray-50 flex items-center justify-center p-8 border-r border-gray-100">
                        <div class="group aspect-square w-full max-w-[320px] rounded-xl overflow-hidden shadow-sm hover:shadow-2xl border border-gray-200 bg-white transition-all duration-300 hover:-translate-y-1 relative">
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            {{-- Subtle overlay glow on hover --}}
                            <div class="absolute inset-0 bg-white/0 group-hover:bg-white/10 transition-colors duration-300 pointer-events-none"></div>
                        </div>
                    </div>

                    {{-- Informasi --}}
                    <div class="md:w-1/2 p-8 flex flex-col justify-start">
                        <span class="text-xs uppercase font-bold text-brand-800 bg-brand-50 px-3 py-1.5 rounded-full w-fit">{{ $product->category->name }}</span>
                        <h2 class="text-2xl font-bold text-gray-900 mt-4 leading-tight">{{ $product->name }}</h2>
                        
                        <div class="mt-4 text-3xl font-black text-brand-800">{{ $product->formattedPrice() }}</div>
                        
                        {{-- Status Stok --}}
                        <div class="mt-4 flex items-center gap-2">
                            <span class="text-sm text-gray-500">Ketersediaan:</span>
                            @if($product->stock > 0)
                                <span class="text-sm font-semibold text-green-600 bg-green-50 px-2 py-0.5 rounded-md">Stok Tersedia ({{ $product->stock }})</span>
                            @else
                                <span class="text-sm font-semibold text-red-600 bg-red-50 px-2 py-0.5 rounded-md">Stok Habis</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Deskripsi Section --}}
                <div class="p-8 border-t border-gray-100 bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                        </svg>
                        Deskripsi Produk
                    </h3>
                    <div class="prose max-w-none text-gray-600 leading-relaxed text-sm">
                        @if($product->description)
                            {!! nl2br(e($product->description)) !!}
                        @else
                            <p class="italic text-gray-400">Deskripsi produk belum tersedia.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
