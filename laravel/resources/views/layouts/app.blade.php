<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta Tags --}}
    <title>{{ $title ?? 'Apotek Kinanthi' }} - Kesehatan Anda, Prioritas Kami</title>
    <meta name="description" content="{{ $description ?? 'Apotek Kinanthi menyediakan obat-obatan berkualitas, konsultasi online, dan layanan kesehatan terpercaya di Wonosobo.' }}">
    <meta name="keywords" content="apotek, kinanthi, obat, kesehatan, yogyakarta, konsultasi, resep">
    <meta name="author" content="Apotek Kinanthi">

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $title ?? 'Apotek Kinanthi' }}">
    <meta property="og:description" content="{{ $description ?? 'Apotek Kinanthi - Kesehatan Anda, Prioritas Kami' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans">

    {{-- ===== NAVBAR ===== --}}
    <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                {{-- Logo --}}
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 bg-brand-800 rounded-lg flex items-center justify-center group-hover:bg-brand-700 transition-colors">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <span class="font-bold text-lg text-gray-900 group-hover:text-brand-800 transition-colors">
                        Apotek <span class="text-brand-800">Kinanthi</span>
                    </span>
                </a>

                {{-- Desktop Menu --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="/" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->is('/') ? 'text-brand-800 bg-brand-50' : 'text-gray-600 hover:text-brand-800 hover:bg-gray-50' }} transition-all">Beranda</a>
                    <a href="/produk" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->is('produk*') ? 'text-brand-800 bg-brand-50' : 'text-gray-600 hover:text-brand-800 hover:bg-gray-50' }} transition-all">Produk</a>
                    <a href="/artikel" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->is('artikel*') ? 'text-brand-800 bg-brand-50' : 'text-gray-600 hover:text-brand-800 hover:bg-gray-50' }} transition-all">Artikel</a>
                    <a href="/tentang-kami" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->is('tentang-kami') ? 'text-brand-800 bg-brand-50' : 'text-gray-600 hover:text-brand-800 hover:bg-gray-50' }} transition-all">Tentang Kami</a>
                    <a href="/kontak" class="px-3 py-2 text-sm font-medium rounded-lg {{ request()->is('kontak') ? 'text-brand-800 bg-brand-50' : 'text-gray-600 hover:text-brand-800 hover:bg-gray-50' }} transition-all">Kontak</a>
                </div>

                {{-- Auth buttons --}}
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('admin.dashboard') }}" class="btn-brand text-sm py-2 px-4">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                Dashboard
                            </a>
                        @else
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-brand-800 transition-colors">
                                    <img src="{{ auth()->user()->avatarUrl() }}" alt="Avatar" class="w-8 h-8 rounded-full object-cover border-2 border-brand-100">
                                    <span>{{ auth()->user()->name }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div x-show="open" @click.outside="open = false" x-transition
                                     class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                                    <a href="{{ route('account.profile') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-800">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        Profil Saya
                                    </a>
                                    <a href="{{ route('account.chat-history') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-800">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                        Riwayat Chat
                                    </a>
                                    <hr class="my-1 border-gray-100">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="flex items-center gap-2 w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-brand-800 transition-colors px-3 py-2">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-brand text-sm py-2 px-4">Daftar</a>
                    @endauth
                </div>

                {{-- Mobile hamburger --}}
                <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileOpen" x-transition class="md:hidden border-t border-gray-100 bg-white">
            <div class="px-4 py-3 space-y-1">
                <a href="/" class="block px-3 py-2 text-sm font-medium rounded-lg text-gray-700 hover:bg-brand-50 hover:text-brand-800">Beranda</a>
                <a href="/produk" class="block px-3 py-2 text-sm font-medium rounded-lg text-gray-700 hover:bg-brand-50 hover:text-brand-800">Produk</a>
                <a href="/artikel" class="block px-3 py-2 text-sm font-medium rounded-lg text-gray-700 hover:bg-brand-50 hover:text-brand-800">Artikel</a>
                <a href="/tentang-kami" class="block px-3 py-2 text-sm font-medium rounded-lg text-gray-700 hover:bg-brand-50 hover:text-brand-800">Tentang Kami</a>
                <a href="/kontak" class="block px-3 py-2 text-sm font-medium rounded-lg text-gray-700 hover:bg-brand-50 hover:text-brand-800">Kontak</a>
                <hr class="border-gray-100">
                @auth
                    <a href="{{ route('account.profile') }}" class="block px-3 py-2 text-sm font-medium rounded-lg text-gray-700 hover:bg-brand-50">Profil Saya</a>
                    <a href="{{ route('account.chat-history') }}" class="block px-3 py-2 text-sm font-medium rounded-lg text-gray-700 hover:bg-brand-50">Riwayat Chat</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="block w-full text-left px-3 py-2 text-sm font-medium rounded-lg text-red-600 hover:bg-red-50">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 text-sm font-medium rounded-lg text-gray-700 hover:bg-brand-50">Masuk</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 text-sm font-medium rounded-lg bg-brand-800 text-white text-center mt-2">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- ===== FLASH MESSAGES ===== --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="fixed top-20 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2 animate-slide-up">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="fixed top-20 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2 animate-slide-up">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- ===== KONTEN UTAMA ===== --}}
    <main>
        {{ $slot }}
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-[#0B2B26] text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

                {{-- Brand & Deskripsi --}}
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 bg-brand-800 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <span class="font-bold text-white text-lg">Apotek Kinanthi</span>
                    </div>
                    <p class="text-sm leading-relaxed text-gray-400 mb-4">
                        Dapatkan pelayanan kesehatan terbaik, konsultasi apoteker gratis, dan produk obat terjamin keasliannya hanya di Apotek Kinanthi.
                    </p>
                    <div class="flex gap-3">
                        <a href="#" class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-brand-800 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.56v14.91A4.54 4.54 0 0119.46 24H4.54A4.54 4.54 0 010 19.47V4.54A4.54 4.54 0 014.54 0h14.92A4.54 4.54 0 0124 4.54v.02zM9.19 18.36V9.89H6.69v8.47h2.5zm-1.25-9.63a1.45 1.45 0 100-2.9 1.45 1.45 0 000 2.9zm10.44 9.63v-4.6c0-2.46-.53-4.35-3.4-4.35-1.38 0-2.31.76-2.69 1.48h-.04V9.89H9.82v8.47h2.5v-4.19c0-1.19.22-2.34 1.7-2.34 1.46 0 1.48 1.37 1.48 2.42v4.11h2.88z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-green-600 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.557 4.116 1.532 5.845L.057 23.454a.75.75 0 00.944.866l5.788-1.517A11.945 11.945 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75a9.712 9.712 0 01-5.054-1.413l-.363-.215-3.76.986.998-3.658-.237-.377A9.716 9.716 0 012.25 12C2.25 6.615 6.615 2.25 12 2.25S21.75 6.615 21.75 12 17.385 21.75 12 21.75z"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Navigasi --}}
                <div>
                    <h4 class="font-semibold text-white mb-4">Navigasi</h4>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-sm hover:text-brand-400 transition-colors">Beranda</a></li>
                        <li><a href="/produk" class="text-sm hover:text-brand-400 transition-colors">Produk</a></li>
                        <li><a href="/artikel" class="text-sm hover:text-brand-400 transition-colors">Artikel Kesehatan</a></li>
                        <li><a href="/tentang-kami" class="text-sm hover:text-brand-400 transition-colors">Tentang Kami</a></li>
                        <li><a href="/kontak" class="text-sm hover:text-brand-400 transition-colors">Kontak</a></li>
                    </ul>
                </div>

                {{-- Kontak --}}
                <div>
                    <h4 class="font-semibold text-white mb-4">Hubungi Kami</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-4 h-4 text-brand-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Jl. Dieng No.24, Wonosobo Timur, Wonosobo Tim., Kec. Wonosobo, Kabupaten Wonosobo, Jawa Tengah 56311</span>
                        </li>
                        <li class="flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-brand-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>(081238575662)</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-4 h-4 text-brand-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div>
                                <div>Senin : 07:00 - 22:00</div>
                                <div>Selasa : 07:00 - 22:00</div>
                                <div>Rabu : 07:00 - 22:00</div>
                                <div>Kamis : 07:00 - 22:00</div>
                                <div>Jumat : 07:00 - 22:00</div>
                                <div>Sabtu : 07:00 - 22:00</div>
                                <div>Minggu : 07:00 - 22:00</div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-10 pt-6 flex flex-col md:flex-row justify-between items-center gap-2">
                <p class="text-xs text-gray-500">© {{ date('Y') }} Apotek Kinanthi. Seluruh hak cipta dilindungi.</p>
                <p class="text-xs text-gray-500">Dibuat dengan ❤ untuk kesehatan masyarakat Wonosobo</p>
            </div>
        </div>
    </footer>

    {{-- ===== CHAT WIDGET ===== --}}
    @if(!auth()->check() || !auth()->user()->hasRole('admin'))
        @include('partials.chat-widget')
    @endif

    @stack('scripts')
</body>
</html>
