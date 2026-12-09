<x-app-layout>
    <x-slot name="title">Artikel Kesehatan</x-slot>

    {{-- Page Header with Sharp Pharmacology Book Background & Bening (Transparent) Box --}}
    <div class="relative min-h-[340px] md:min-h-[400px] flex items-center justify-center text-center overflow-hidden py-12 md:py-16 bg-[#051F20]">
        {{-- Background Image: 100% Sharp & Unblurred --}}
        <div class="absolute inset-0 z-0 overflow-hidden">
            <img src="{{ asset('images/article-banner.jpg') }}" 
                 alt="Info & Edukasi Kesehatan Apotek Kinanthi" 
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
                    Info & Edukasi <br class="hidden sm:block"><span class="text-[#DAF1DE]">Kesehatan</span>
                </h1>

                {{-- Subtitle --}}
                <p class="text-white text-base sm:text-lg md:text-xl font-medium max-w-xl mx-auto leading-relaxed"
                   style="text-shadow: 0 2px 8px rgba(0, 0, 0, 0.9), 0 1px 3px rgba(0, 0, 0, 0.8);">
                    Kumpulan artikel, tips, dan informasi kesehatan terkini dari Apoteker kami.
                </p>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Search Bar --}}
            <div class="max-w-2xl mx-auto mb-12">
                <form action="{{ route('artikel.index') }}" method="GET" class="flex gap-2">
                    <div class="relative flex-1">
                        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari topik kesehatan..." class="form-input py-3 pl-12 shadow-sm rounded-xl border-gray-200 w-full">
                        <svg class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <button type="submit" class="btn-brand rounded-xl px-6">Cari</button>
                </form>
            </div>

            {{-- Info Pencarian --}}
            @if(request('cari'))
            <div class="mb-8 text-center text-gray-600">
                Menampilkan hasil pencarian untuk: <span class="font-bold text-gray-900">"{{ request('cari') }}"</span>
                <a href="{{ route('artikel.index') }}" class="text-brand-800 ml-2 hover:underline text-sm">Hapus pencarian</a>
            </div>
            @endif

            {{-- Articles Grid --}}
            @if($articles->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($articles as $article)
                    <a href="{{ route('artikel.show', $article->slug) }}" class="card group hover:shadow-xl transition-all duration-300 flex flex-col border-gray-200">
                        <div class="h-52 overflow-hidden relative">
                            <img src="{{ $article->thumbnailUrl() }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-out">
                            <div class="absolute top-4 right-4 px-3 py-1.5 bg-white/90 backdrop-blur-sm rounded-full text-xs font-bold text-brand-800 shadow-sm flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $article->published_at->translatedFormat('d M Y') }}
                            </div>
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-800 transition-colors leading-tight">{{ $article->title }}</h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6 line-clamp-3">{{ $article->excerpt }}</p>
                            <div class="mt-auto pt-4 border-t border-gray-100 text-brand-800 font-semibold text-sm flex items-center">
                                Baca Artikel
                                <svg class="w-4 h-4 ml-1.5 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-12">
                    {{ $articles->links() }}
                </div>
            @else
                <div class="bg-white p-12 text-center rounded-2xl border border-gray-200 max-w-2xl mx-auto">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Artikel Tidak Ditemukan</h3>
                    <p class="text-gray-500 mb-6">Maaf, kami tidak menemukan artikel kesehatan dengan kata kunci tersebut.</p>
                    <a href="{{ route('artikel.index') }}" class="btn-brand">Kembali ke Daftar Artikel</a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
