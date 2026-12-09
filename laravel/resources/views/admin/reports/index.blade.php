<x-admin-layout>
    <x-slot name="title">Laporan & Analitik</x-slot>

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Ringkasan Sistem</h2>
        <p class="text-gray-500 text-sm mt-1">Data statistik performa dan interaksi Apotek Kinanthi.</p>
    </div>

    {{-- Interaksi Konsultasi (Chat) --}}
    <div class="mb-8">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            Statistik Konsultasi & Chat
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-sm font-medium text-gray-500">Total Sesi Chat</p>
                <h4 class="text-2xl font-bold text-gray-900 mt-1">{{ $chatStats['total'] }}</h4>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-sm font-medium text-gray-500">Sesi Aktif (Perlu Dibalas)</p>
                <h4 class="text-2xl font-bold text-yellow-600 mt-1">{{ $chatStats['open'] }}</h4>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-sm font-medium text-gray-500">Sesi Selesai</p>
                <h4 class="text-2xl font-bold text-green-600 mt-1">{{ $chatStats['closed'] }}</h4>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-sm font-medium text-gray-500">Rating Rata-rata CS</p>
                <div class="flex items-center gap-2 mt-1">
                    <h4 class="text-2xl font-bold text-gray-900">{{ number_format($chatStats['avg_rating'], 1) }}</h4>
                    <svg class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Laporan Inventaris Produk --}}
    <div class="mb-8">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            Laporan Inventaris Produk
        </h3>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Summary Cards --}}
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Varian Produk</p>
                        <h4 class="text-xl font-bold text-gray-900 mt-1">{{ $productStats['total'] }}</h4>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-red-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Stok Habis</p>
                        <h4 class="text-xl font-bold text-red-600 mt-1">{{ $productStats['out_of_stock'] }} Produk</h4>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-red-50 text-red-500 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-yellow-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Stok Menipis (<= 10)</p>
                        <h4 class="text-xl font-bold text-yellow-600 mt-1">{{ $productStats['low_stock'] }} Produk</h4>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-yellow-50 text-yellow-500 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            {{-- Categories Table --}}
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                    <h4 class="font-bold text-gray-900">Distribusi per Kategori</h4>
                </div>
                <div class="p-0 overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="bg-gray-50 text-gray-700 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-3">Kategori</th>
                                <th class="px-6 py-3 text-right">Jumlah Varian</th>
                                <th class="px-6 py-3 w-1/3">Persentase</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($categoriesReport as $cat)
                            @php $percent = $productStats['total'] > 0 ? ($cat->products_count / $productStats['total']) * 100 : 0; @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 font-medium text-gray-900">{{ $cat->name }}</td>
                                <td class="px-6 py-3 text-right">{{ $cat->products_count }}</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-brand-600 h-2 rounded-full" style="width: {{ $percent }}%"></div>
                                        </div>
                                        <span class="text-xs w-10 text-right">{{ number_format($percent, 0) }}%</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Laporan Pengguna & Konten --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Pengguna --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2 border-b border-gray-100 pb-3">
                <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Statistik Pengguna Terdaftar
            </h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Total Akun Terdaftar</span>
                    <span class="font-bold text-xl">{{ $userStats['total'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Akun Aktif</span>
                    <span class="font-bold text-green-600">{{ $userStats['active'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Akun Dibanned/Nonaktif</span>
                    <span class="font-bold text-red-600">{{ $userStats['banned'] }}</span>
                </div>
            </div>
        </div>

        {{-- Konten (Artikel & Testimoni) --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2 border-b border-gray-100 pb-3">
                <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                Publikasi Konten
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <p class="text-xs font-semibold text-gray-500 uppercase">Artikel Publik</p>
                    <p class="text-2xl font-bold text-brand-800 mt-1">{{ $contentStats['articles_published'] }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <p class="text-xs font-semibold text-gray-500 uppercase">Artikel Draft</p>
                    <p class="text-2xl font-bold text-gray-600 mt-1">{{ $contentStats['articles_draft'] }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <p class="text-xs font-semibold text-gray-500 uppercase">Testimoni ACC</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">{{ $contentStats['testimonials_approved'] }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <p class="text-xs font-semibold text-gray-500 uppercase">Testimoni Menunggu</p>
                    <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $contentStats['testimonials_pending'] }}</p>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
