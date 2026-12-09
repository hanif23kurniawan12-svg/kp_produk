<x-admin-layout>
    <x-slot name="title">Dashboard</x-slot>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Card 1 --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Produk</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $stats['total_products'] }}</h3>
            </div>
        </div>

        {{-- Card 2 --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4"
             x-data="{ count: {{ $stats['open_chats'] }} }"
             x-init="setInterval(async () => {
                 const r = await fetch('{{ route('admin.chat.recent') }}');
                 const d = await r.json();
                 if (d.success) count = d.open_count;
             }, 5000)">
            <div class="w-14 h-14 bg-green-50 text-green-600 rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Chat Aktif</p>
                <h3 class="text-2xl font-bold text-gray-900" x-text="count">{{ $stats['open_chats'] }}</h3>
            </div>
        </div>

        {{-- Card 3 --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Artikel</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $stats['total_articles'] }}</h3>
            </div>
        </div>

        {{-- Card 4 --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-14 h-14 bg-yellow-50 text-yellow-600 rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Review Tertunda</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $stats['pending_reviews'] }}</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Sesi Chat Terbaru — Live polling setiap 5 detik --}}
        <div x-data="recentChatsWidget()" x-init="init()" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <div class="flex items-center gap-2">
                    <h3 class="font-bold text-gray-900">Sesi Chat Terbaru</h3>
                    {{-- Indikator live --}}
                    <span class="flex items-center gap-1 text-xs text-green-600 font-medium">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        Live
                    </span>
                </div>
                <a href="{{ route('admin.chat.index') }}" class="text-sm text-brand-700 hover:text-brand-900 font-medium">Lihat Semua</a>
            </div>

            <div class="divide-y divide-gray-100">
                {{-- Loading state --}}
                <template x-if="loading">
                    <div class="p-8 text-center text-gray-400 text-sm">
                        <svg class="w-5 h-5 animate-spin mx-auto mb-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Memuat...
                    </div>
                </template>

                {{-- Session list --}}
                <template x-if="!loading">
                    <template x-if="sessions.length > 0">
                        <div>
                            <template x-for="chat in sessions" :key="chat.id">
                                <a :href="chat.show_url" class="p-4 hover:bg-gray-50 transition-colors flex items-center justify-between block">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-800 flex items-center justify-center font-bold text-sm"
                                             x-text="chat.sender_name ? chat.sender_name.charAt(0).toUpperCase() : '?'">
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900 text-sm" x-text="chat.sender_name"></p>
                                            <p class="text-xs text-gray-500 capitalize" x-text="'Topik: ' + chat.topic"></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <template x-if="chat.status === 'open'">
                                            <div class="flex flex-col items-end gap-1">
                                                <span class="badge-green">Aktif</span>
                                                <template x-if="chat.unread_count > 0">
                                                    <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-500 rounded-full"
                                                          x-text="chat.unread_count"></span>
                                                </template>
                                            </div>
                                        </template>
                                        <template x-if="chat.status !== 'open'">
                                            <span class="badge-gray">Selesai</span>
                                        </template>
                                        <p class="text-[11px] text-gray-400 mt-1" x-text="chat.created_at_human"></p>
                                    </div>
                                </a>
                            </template>
                        </div>
                    </template>
                    <template x-if="sessions.length === 0">
                        <div class="p-8 text-center text-gray-500">
                            Belum ada sesi chat.
                        </div>
                    </template>
                </template>
            </div>
        </div>

        {{-- Produk Terbaru --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900">Produk Ditambahkan</h3>
                <a href="{{ route('admin.produk.index') }}" class="text-sm text-brand-700 hover:text-brand-900 font-medium">Lihat Semua</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentProducts as $product)
                <div class="p-4 hover:bg-gray-50 transition-colors flex items-center gap-4">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover border border-gray-200">
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900 text-sm truncate">{{ $product->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ $product->category->name }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="font-bold text-gray-900 text-sm">{{ $product->formattedPrice() }}</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">Stok: {{ $product->stock }}</p>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-gray-500">
                    Belum ada produk.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function recentChatsWidget() {
            return {
                sessions: {!! $recentChatsJson !!},
                loading: false,
                pollInterval: null,

                init() {
                    // Polling setiap 5 detik untuk sesi chat baru
                    this.pollInterval = setInterval(() => this.refresh(), 5000);
                },

                async refresh() {
                    try {
                        const res  = await fetch('{{ route('admin.chat.recent') }}');
                        const data = await res.json();
                        if (data.success) {
                            this.sessions = data.sessions;
                        }
                    } catch (e) {
                        console.warn('Gagal memuat sesi chat terbaru:', e);
                    }
                }
            };
        }
    </script>
    @endpush
</x-admin-layout>
