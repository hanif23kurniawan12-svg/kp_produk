<x-app-layout>
    {{-- Modern Split Hero Section (Inspired by Target Mockup) --}}
    <section class="relative bg-[#DAF1DE] py-12 md:py-24 overflow-hidden min-h-[500px] md:min-h-[580px] lg:min-h-[640px] flex items-center">
        {{-- Background Image (16:9 Uncropped / Contain Center Right) --}}
        <div class="absolute inset-0 z-0 overflow-hidden flex justify-end items-center">
            <img src="{{ asset('images/hero_background.png') }}" 
                 alt="Apotek Kinanthi Banner 16:9 HD" 
                 class="w-full h-full object-cover lg:object-contain select-none pointer-events-none transform-gpu"
                 style="image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges; object-position: center right;"
                 loading="eager"
                 fetchpriority="high">
            {{-- Responsive contrast gradient overlay on left for spacious typography --}}
            <div class="absolute inset-0 bg-gradient-to-r from-[#DAF1DE] via-[#DAF1DE]/80 to-transparent lg:w-[60%] xl:w-[50%] pointer-events-none"></div>
            {{-- Subtle mobile-only bottom overlay --}}
            <div class="absolute inset-0 bg-gradient-to-t from-[#DAF1DE]/80 via-transparent to-transparent md:hidden pointer-events-none"></div>
        </div>

        <div class="w-full max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 relative z-10 py-10 md:py-16">
            <div class="max-w-xl lg:max-w-2xl text-left items-start flex flex-col">
                
                {{-- Top Badge --}}
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/90 backdrop-blur-md border border-[#8EB69B]/60 text-[#051F20] text-xs md:text-sm font-extrabold uppercase tracking-widest shadow-md mb-6 self-start">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#235347] animate-pulse"></span>
                    APOTEK TERPERCAYA.
                </div>

                {{-- Main Heading & Gooey Text --}}
                <div class="space-y-2 w-full flex flex-col items-start text-left mb-6">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-extrabold tracking-tight text-[#051F20] leading-tight drop-shadow-sm text-left">
                        Apotek <span class="text-[#0B2B26]">Kinanthi</span>
                    </h1>
                    <div class="h-12 sm:h-16 md:h-20 relative w-full overflow-hidden flex items-center justify-start">
                        <x-gooey-text 
                            :texts="['Obat Terjamin Asli', 'Kesehatan Anda', 'Prioritas Kami', 'Layanan Terpercaya']" 
                            :morphTime="1.2" 
                            :cooldownTime="1.0" 
                            className="w-full h-full flex items-center justify-start" 
                            textClassName="text-[#051F20] text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold text-left whitespace-nowrap"
                        />
                    </div>
                </div>

                {{-- Paragraph --}}
                <p class="text-base sm:text-lg md:text-xl font-medium text-[#0B2B26] max-w-xl leading-relaxed mb-8 drop-shadow-sm text-left">
                    Dapatkan pelayanan kesehatan terbaik, konsultasi apoteker gratis, dan produk obat terjamin keasliannya hanya di Apotek Kinanthi.
                </p>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-start gap-4 w-full sm:w-auto">
                    {{-- Primary Button --}}
                    <a href="/produk" class="w-full sm:w-auto px-8 py-4 bg-[#235347] hover:bg-[#163832] text-white font-extrabold rounded-full transition-all duration-300 shadow-xl shadow-[#235347]/30 hover:shadow-2xl hover:shadow-[#163832]/50 hover:-translate-y-0.5 flex items-center justify-center gap-3 group text-base md:text-lg">
                        <svg class="w-6 h-6 transform group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>Produk Apotek</span>
                    </a>
                    {{-- Secondary Button --}}
                    <a href="{{ route('contact') }}" class="w-full sm:w-auto px-8 py-4 bg-white/95 border-2 border-[#235347] text-[#051F20] font-extrabold rounded-full hover:bg-[#DAF1DE] transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-3 group text-base md:text-lg backdrop-blur-sm">
                        <svg class="w-6 h-6 text-[#235347] transform group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        <span>Tanya Apoteker</span>
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- Info Bar --}}
    <section class="relative z-20 -mt-8 px-4">
        <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
            <div class="group flex items-center gap-4 p-6 rounded-2xl bg-white border border-brand-100 shadow-lg hover:shadow-2xl hover:-translate-y-1 hover:border-brand-300 transition-all duration-300 cursor-default">
                <div class="w-12 h-12 rounded-2xl bg-brand-100 flex items-center justify-center text-brand-800">
                    <svg class="w-6 h-6 transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Lokasi Kami</p>
                    <p class="text-sm font-bold text-gray-800">Jl. Dieng No.24, Wonosobo Timur, Wonosobo Tim., Kec. Wonosobo, Kabupaten Wonosobo, Jawa Tengah 56311</p>
                </div>
            </div>
            <div class="group flex items-center gap-4 p-6 rounded-2xl bg-white border border-blue-100 shadow-lg hover:shadow-2xl hover:-translate-y-1 hover:border-blue-300 transition-all duration-300 cursor-default">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6 transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Hubungi Kami</p>
                    <p class="text-sm font-bold text-gray-800">{{ $globalSettings['phone'] ?? '(081238575662)' }}</p>
                </div>
            </div>
            <div class="group flex items-center gap-4 p-6 rounded-2xl bg-white border border-orange-100 shadow-lg hover:shadow-2xl hover:-translate-y-1 hover:border-orange-300 transition-all duration-300 cursor-default">
                <div class="w-12 h-12 rounded-2xl bg-orange-50 flex items-center justify-center text-orange-600">
                    <svg class="w-6 h-6 transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Jam Layanan</p>
                    <p class="text-sm font-bold text-gray-800">07:00 - 22:00 WIB</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur Unggulan --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="group card p-6 border-brand-100 hover:border-brand-300 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 bg-brand-100 text-brand-800 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-brand-800 transition-colors">Konsultasi Online</h3>
                    <p class="text-gray-600 text-sm">Tanya apoteker kami secara langsung melalui fitur live chat untuk mendapatkan rekomendasi yang tepat.</p>
                </div>
                <div class="group card p-6 border-brand-100 hover:border-brand-300 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 bg-brand-100 text-brand-800 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-brand-800 transition-colors">Produk Terjamin</h3>
                    <p class="text-gray-600 text-sm">Semua obat dan produk kesehatan di Apotek Kinanthi dijamin keasliannya dan berasal dari distributor resmi.</p>
                </div>
                <div class="group card p-6 border-brand-100 hover:border-brand-300 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 bg-brand-100 text-brand-800 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-brand-800 transition-colors">Resep Digital</h3>
                    <p class="text-gray-600 text-sm">Unggah resep dokter Anda dan biarkan kami menyiapkan obatnya. Proses cepat tanpa perlu antre lama.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Produk Unggulan --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Produk Pilihan</h2>
                    <p class="text-gray-600 mt-2">Dapatkan obat dan suplemen terbaik untuk keluarga Anda.</p>
                </div>
                <a href="/produk" class="hidden md:flex items-center text-brand-800 font-medium hover:underline">
                    Lihat Semua <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 md:gap-6">
                @foreach($featuredProducts as $product)
                <div class="card group hover:-translate-y-1 transition duration-300">
                    <div class="aspect-square bg-gray-100 overflow-hidden relative">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @if($product->stock <= 10 && $product->stock > 0)
                        <div class="absolute top-2 right-2 px-2 py-1 bg-red-500 text-white text-[10px] font-bold rounded">
                            Sisa {{ $product->stock }}
                        </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <a href="/produk?cari={{ $product->name }}">
                            <h3 class="font-semibold text-gray-900 text-sm truncate hover:text-brand-800">{{ $product->name }}</h3>
                        </a>
                        <p class="text-brand-800 font-bold mt-1">{{ $product->formattedPrice() }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-8 text-center md:hidden">
                <a href="/produk" class="btn-brand-outline w-full justify-center">Lihat Semua Produk</a>
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Apa Kata Mereka?</h2>
            <p class="text-gray-600 mb-10">Pengalaman pelanggan yang telah mempercayakan kesehatannya pada kami.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                @foreach($testimonials->take(3) as $testimonial)
                <div class="card p-6 text-left border-gray-100">
                    <div class="flex text-yellow-400 mb-3">
                        @for($i = 0; $i < 5; $i++)
                            @if($i < $testimonial->rating)
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @else
                            <svg class="w-5 h-5 text-gray-300 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endif
                        @endfor
                    </div>
                    <p class="text-gray-600 text-sm italic mb-4">"{{ $testimonial->content }}"</p>
                    <div class="flex items-center gap-3">
                        <img src="{{ $testimonial->user ? $testimonial->user->avatarUrl() : 'https://ui-avatars.com/api/?name=Pelanggan&background=2E7D32&color=fff' }}" alt="{{ $testimonial->user->name ?? 'Pelanggan' }}" class="w-10 h-10 rounded-full border border-gray-200">
                        <div>
                            <p class="text-sm font-bold text-gray-900">{{ $testimonial->user->name ?? 'Pelanggan' }}</p>
                            <p class="text-xs text-gray-500">Pelanggan</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Artikel Terbaru --}}
    <section class="py-16 bg-brand-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Info Kesehatan</h2>
                    <p class="text-gray-600 mt-2">Tips dan artikel terbaru seputar gaya hidup sehat.</p>
                </div>
                <a href="/artikel" class="hidden md:flex items-center text-brand-800 font-medium hover:underline">
                    Baca Lainnya <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($latestArticles as $article)
                <a href="/artikel/{{ $article->slug }}" class="card group hover:shadow-lg transition duration-300 flex flex-col">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ $article->thumbnailUrl() }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="text-xs text-brand-800 font-medium mb-2">{{ $article->published_at->format('d M Y') }}</div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-brand-800 line-clamp-2">{{ $article->title }}</h3>
                        <p class="text-gray-600 text-sm line-clamp-3 mb-4">{{ $article->excerpt }}</p>
                        <div class="mt-auto text-brand-800 font-medium text-sm flex items-center">
                            Baca selengkapnya <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Map & Jam Operasional --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-brand-900 rounded-3xl overflow-hidden shadow-xl flex flex-col md:flex-row">
                <div class="p-8 md:p-12 md:w-1/2 text-white flex flex-col justify-center">
                    <h2 class="text-3xl font-bold mb-6">Kunjungi Kami</h2>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-brand-800 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-brand-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-brand-100">Alamat</h4>
                                <p class="text-white">Jl. Dieng No.24, Wonosobo Timur, Wonosobo Tim., Kec. Wonosobo, Kabupaten Wonosobo, Jawa Tengah 56311</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-brand-800 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-brand-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-brand-100">Jam Operasional</h4>
                                <ul class="text-white space-y-1">
                                    <li class="flex justify-between w-48"><span>Senin:</span> <span>07:00 - 22:00</span></li>
                                    <li class="flex justify-between w-48"><span>Selasa:</span> <span>07:00 - 22:00</span></li>
                                    <li class="flex justify-between w-48"><span>Rabu:</span> <span>07:00 - 22:00</span></li>
                                    <li class="flex justify-between w-48"><span>Kamis:</span> <span>07:00 - 22:00</span></li>
                                    <li class="flex justify-between w-48"><span>Jumat:</span> <span>07:00 - 22:00</span></li>
                                    <li class="flex justify-between w-48"><span>Sabtu:</span> <span>07:00 - 22:00</span></li>
                                    <li class="flex justify-between w-48"><span>Minggu:</span> <span>07:00 - 22:00</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <a href="/kontak" class="inline-flex items-center gap-2 text-brand-100 hover:text-white font-medium group w-fit">
                        Lihat Kontak Lengkap
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
                
                <div class="md:w-1/2 h-64 md:h-auto min-h-[300px]">
                    <iframe
                        src="https://maps.google.com/maps?q=Apotek+Kinanthi+Jl+Dieng+No+24+Wonosobo+Jawa+Tengah&t=&z=17&ie=UTF8&iwloc=&output=embed"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
