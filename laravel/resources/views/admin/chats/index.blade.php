<x-admin-layout>
    <x-slot name="title">Manajemen Live Chat</x-slot>

    <div x-data="liveChatIndex()" x-init="init()" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gray-50/50">
            <div class="flex items-center gap-3">
                <h3 class="font-bold text-gray-900 text-lg">Riwayat Konsultasi &amp; Layanan</h3>
                {{-- Indikator live --}}
                <span class="flex items-center gap-1 text-xs text-green-600 font-medium">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    Live
                </span>
                {{-- Badge jumlah sesi aktif --}}
                <span x-show="openCount > 0"
                      class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700"
                      x-text="openCount + ' aktif'"></span>
            </div>

            <div class="flex bg-white rounded-lg border border-gray-200 p-1">
                <button @click="filterStatus = 'all'; refresh()" 
                        :class="filterStatus === 'all' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700'"
                        class="px-3 py-1.5 text-sm font-medium rounded-md transition-colors">Semua</button>
                <button @click="filterStatus = 'open'; refresh()" 
                        :class="filterStatus === 'open' ? 'bg-brand-50 text-brand-800' : 'text-gray-500 hover:text-gray-700'"
                        class="px-3 py-1.5 text-sm font-medium rounded-md transition-colors">Aktif</button>
                <button @click="filterStatus = 'closed'; refresh()" 
                        :class="filterStatus === 'closed' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700'"
                        class="px-3 py-1.5 text-sm font-medium rounded-md transition-colors">Selesai</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500">
                <thead class="bg-gray-50 text-gray-700 uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-6 py-4">Tamu / Pengguna</th>
                        <th class="px-6 py-4">Topik</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    {{-- Loading row --}}
                    <template x-if="loading && sessions.length === 0">
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                                <svg class="w-5 h-5 animate-spin mx-auto mb-2" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                Memuat data...
                            </td>
                        </tr>
                    </template>

                    {{-- Empty state --}}
                    <template x-if="!loading && sessions.length === 0">
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada riwayat chat.</td>
                        </tr>
                    </template>

                    {{-- Session rows --}}
                    <template x-for="session in sessions" :key="session.id">
                        <tr class="hover:bg-gray-50/50 transition-colors" :class="session.unread_count > 0 ? 'bg-brand-50/30' : ''">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <p class="font-bold text-gray-900" x-text="session.sender_name"></p>
                                    <template x-if="session.unread_count > 0">
                                        <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-500 rounded-full"
                                              x-text="session.unread_count"></span>
                                    </template>
                                </div>
                                <template x-if="session.user_id">
                                    <span class="inline-flex items-center px-2 py-0.5 mt-1 rounded text-[10px] font-medium bg-brand-100 text-brand-800">Member Terdaftar</span>
                                </template>
                                <template x-if="!session.user_id">
                                    <p class="text-xs text-gray-500 mt-0.5" x-text="session.guest_phone || 'Tidak ada HP'"></p>
                                </template>
                            </td>
                            <td class="px-6 py-4 capitalize font-medium text-gray-700" x-text="session.topic"></td>
                            <td class="px-6 py-4 text-center">
                                <template x-if="session.status === 'open'">
                                    <span class="badge-green">Aktif</span>
                                </template>
                                <template x-if="session.status !== 'open'">
                                    <span class="badge-gray">Selesai</span>
                                </template>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-900" x-text="session.created_at"></p>
                                <p class="text-xs text-gray-500" x-text="session.created_at_time"></p>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <template x-if="session.status === 'open'">
                                        <button @click="closeSession(session)" class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" title="Selesaikan Sesi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </button>
                                    </template>
                                    <a :href="session.show_url" class="p-2 text-brand-600 hover:bg-brand-50 rounded-lg transition-colors" title="Lihat & Balas">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <button @click="deleteSession(session)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100 flex items-center justify-between text-sm text-gray-500">
            <span x-text="'Menampilkan ' + sessions.length + ' sesi'"></span>
            <span class="text-xs text-gray-400">Auto-refresh setiap 5 detik</span>
        </div>
    </div>

    @push('scripts')
    <script>
        function liveChatIndex() {
            return {
                sessions: [],
                loading: true,
                filterStatus: 'all',
                openCount: 0,
                pollInterval: null,
                csrfToken: document.querySelector('meta[name=csrf-token]').content,

                init() {
                    this.refresh();
                    this.pollInterval = setInterval(() => this.refresh(), 5000);
                },

                async refresh() {
                    try {
                        var url = '{{ route('admin.chat.list') }}';
                        if (this.filterStatus !== 'all') {
                            url += '?status=' + this.filterStatus;
                        }
                        const res  = await fetch(url);
                        const data = await res.json();
                        if (data.success) {
                            this.sessions   = data.sessions;
                            this.openCount  = data.open_count;
                            this.loading    = false;
                        }
                    } catch (e) {
                        console.warn('Gagal memuat daftar chat:', e);
                        this.loading = false;
                    }
                },

                async deleteSession(session) {
                    if (!confirm('Hapus riwayat chat dengan ' + session.sender_name + ' secara permanen?')) return;
                    try {
                        const res = await fetch(session.destroy_url, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': this.csrfToken,
                                'Accept': 'application/json',
                            }
                        });
                        if (res.ok) {
                            this.sessions = this.sessions.filter(s => s.id !== session.id);
                            this.openCount = this.sessions.filter(s => s.status === 'open').length;
                        } else {
                            alert('Gagal menghapus sesi.');
                        }
                    } catch (e) {
                        console.error('Gagal menghapus sesi:', e);
                    }
                },

                async closeSession(session) {
                    if (!confirm('Selesaikan sesi chat dengan ' + session.sender_name + '?')) return;
                    try {
                        const res = await fetch(session.close_url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': this.csrfToken,
                                'Accept': 'application/json',
                            }
                        });
                        if (res.ok) {
                            this.refresh();
                        } else {
                            alert('Gagal menyelesaikan sesi.');
                        }
                    } catch (e) {
                        console.error('Gagal menyelesaikan sesi:', e);
                    }
                }
            };
        }
    </script>
    @endpush
</x-admin-layout>
