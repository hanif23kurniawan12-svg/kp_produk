<x-app-layout>
    {{-- Hero with Sharp Consultation Room Background & Bening (Transparent) Box --}}
    <section class="relative min-h-[340px] md:min-h-[400px] flex items-center justify-center text-center overflow-hidden py-12 md:py-16 bg-[#051F20]">
        {{-- Background Image: 100% Sharp & Unblurred --}}
        <div class="absolute inset-0 z-0 overflow-hidden">
            <img src="{{ asset('images/about-banner.jpg') }}" 
                 alt="Tentang Kami - Apotek Kinanthi" 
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
                    Tentang <span class="text-[#DAF1DE]">Kami</span>
                </h1>

                {{-- Subtitle --}}
                <p class="text-white text-base sm:text-lg md:text-xl font-medium max-w-xl mx-auto leading-relaxed"
                   style="text-shadow: 0 2px 8px rgba(0, 0, 0, 0.9), 0 1px 3px rgba(0, 0, 0, 0.8);">
                    Dapatkan pelayanan kesehatan terbaik, konsultasi apoteker gratis, dan produk obat terjamin keasliannya hanya di Apotek Kinanthi.
                </p>
            </div>
        </div>
    </section>

    {{-- Profil & Statistik --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="inline-block px-3.5 py-1.5 bg-[#DAF1DE] text-[#051F20] text-xs font-extrabold uppercase tracking-widest rounded-full mb-4 border border-[#8EB69B]">Siapa Kami</span>
                    <h2 class="text-3xl font-extrabold text-[#051F20] mb-5">Apotek Terpercaya di Wonosobo</h2>
                    <p class="text-[#163832] leading-relaxed mb-4">
                        Apotek Kinanthi hadir sebagai mitra kesehatan tepercaya bagi masyarakat Wonosobo. Kami berkomitmen untuk menyediakan obat-obatan berkualitas tinggi, suplemen kesehatan, alat medis, serta produk perawatan pribadi yang lengkap dan terjamin keasliannya.
                    </p>
                    <p class="text-[#163832] leading-relaxed">
                        Didorong oleh ketulusan untuk meningkatkan kualitas hidup sesama, kami tidak hanya sekadar menyediakan produk farmasi, tetapi juga menghadirkan pelayanan penuh kasih lewat bimbingan informasi obat yang aman dan edukatif oleh apoteker kami. Di bawah sejuknya kota Wonosobo, Apotek Kinanthi siap menjadi garda terdepan yang menjaga kesehatan Anda dan keluarga tercinta setiap hari.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="group bg-[#DAF1DE]/50 border border-[#8EB69B]/40 rounded-2xl p-6 hover:bg-[#DAF1DE] hover:-translate-y-1 transition-all duration-300">
                        <div class="text-3xl font-extrabold text-[#235347] mb-1">15+</div>
                        <div class="text-sm font-semibold text-[#163832]">Tahun Pengalaman</div>
                    </div>
                    <div class="group bg-blue-50 rounded-2xl p-6 hover:bg-blue-100 hover:-translate-y-1 transition-all duration-300">
                        <div class="text-3xl font-extrabold text-blue-700 mb-1">5K+</div>
                        <div class="text-sm font-semibold text-gray-600">Pelanggan Setia</div>
                    </div>
                    <div class="group bg-orange-50 rounded-2xl p-6 hover:bg-orange-100 hover:-translate-y-1 transition-all duration-300">
                        <div class="text-3xl font-extrabold text-orange-600 mb-1">1K+</div>
                        <div class="text-sm font-semibold text-gray-600">Produk Tersedia</div>
                    </div>
                    <div class="group bg-green-50 rounded-2xl p-6 hover:bg-green-100 hover:-translate-y-1 transition-all duration-300">
                        <div class="text-3xl font-extrabold text-green-700 mb-1">24/7</div>
                        <div class="text-sm font-semibold text-gray-600">Layanan Darurat</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Visi & Misi Kami</h2>
                <p class="text-gray-600 mt-2">Landasan kami dalam melayani kesehatan masyarakat</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="group bg-white rounded-2xl p-8 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 bg-brand-100 text-brand-800 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Visi</h3>
                    <p class="text-gray-600 leading-relaxed">Menjadi apotek pilihan utama masyarakat Wonosobo yang terpercaya, profesional, dan berkontribusi nyata bagi peningkatan derajat kesehatan masyarakat.</p>
                </div>
                <div class="group bg-white rounded-2xl p-8 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 bg-brand-100 text-brand-800 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Misi</h3>
                    <ul class="text-gray-600 space-y-2 text-sm leading-relaxed">
                        <li class="flex items-start gap-2"><span class="text-brand-600 font-bold mt-0.5">✓</span> Menyediakan obat dan produk kesehatan berkualitas tinggi</li>
                        <li class="flex items-start gap-2"><span class="text-brand-600 font-bold mt-0.5">✓</span> Memberikan pelayanan konsultasi apoteker yang profesional</li>
                        <li class="flex items-start gap-2"><span class="text-brand-600 font-bold mt-0.5">✓</span> Memastikan keaslian dan keamanan setiap produk yang dijual</li>
                        <li class="flex items-start gap-2"><span class="text-brand-600 font-bold mt-0.5">✓</span> Membangun hubungan jangka panjang berbasis kepercayaan</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-16 bg-brand-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Siap Melayani Kesehatan Anda</h2>
            <p class="text-white/80 mb-8">Kunjungi kami atau hubungi tim apoteker kami sekarang.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/produk" class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-brand-800 font-bold rounded-2xl hover:bg-brand-50 hover:-translate-y-1 transition-all duration-300 shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    Lihat Produk
                </a>
                <a href="/kontak" class="inline-flex items-center gap-2 px-8 py-3.5 bg-brand-700 border-2 border-brand-500 text-white font-bold rounded-2xl hover:bg-brand-600 hover:-translate-y-1 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>
</x-app-layout>
