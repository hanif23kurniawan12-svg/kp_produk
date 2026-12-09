<div x-data="chatWidget()" x-init="initChat()" class="fixed bottom-6 right-6 z-50">

    {{-- Chat Bubble / Toggle Button --}}
    <button @click="toggleChat()"
            id="chat-toggle-btn"
            class="w-14 h-14 bg-brand-800 text-white rounded-full shadow-lg hover:bg-brand-700 hover:shadow-xl transition-all duration-300 flex items-center justify-center relative focus:outline-none focus:ring-4 focus:ring-brand-500/50">
        <svg x-show="!chatOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
        </svg>
        <svg x-show="chatOpen" style="display:none;" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        {{-- Badge Unread --}}
        <span x-show="unreadCount > 0" style="display:none;"
              class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center"
              x-text="unreadCount"></span>
    </button>

    {{-- Chat Box Window --}}
    <div x-show="chatOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="absolute bottom-20 right-0 w-80 sm:w-96 h-[520px] max-h-[calc(100vh-120px)] bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden flex flex-col"
         style="display:none; height: 520px; max-height: calc(100vh - 120px);">

        {{-- Header --}}
        <div class="bg-brand-800 px-4 py-3 flex items-center justify-between text-white shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-sm">CS Apotek Kinanthi</h3>
                    <p class="text-xs text-brand-100 mt-0.5">Live Support</p>
                </div>
            </div>
            <button @click="chatOpen = false" class="text-brand-100 hover:text-white transition-colors p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- STATE: LOADING --}}
        <div x-show="chatState === 'loading'" class="flex-1 flex items-center justify-center text-gray-400 text-sm">
            <div class="text-center">
                <svg class="w-6 h-6 animate-spin mx-auto mb-2 text-brand-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                Menghubungkan...
            </div>
        </div>

        {{-- STATE: FORM PRE-CHAT (hanya untuk tamu / belum login) --}}
        <div x-show="chatState === 'form'" style="display:none;" class="flex-1 overflow-y-auto p-5 bg-gray-50">
            <div class="text-center mb-6">
                <h4 class="text-gray-800 font-semibold mb-1">Selamat Datang! 👋</h4>
                <p class="text-sm text-gray-500">Isi data berikut untuk mulai berkonsultasi dengan apoteker kami.</p>
            </div>
            <form @submit.prevent="startGuestSession()" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" x-model="guestData.guest_name" required
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition-all"
                           placeholder="">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nomor WhatsApp / HP <span class="text-red-500">*</span></label>
                    <input type="text" x-model="guestData.guest_phone" required
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition-all"
                           placeholder="">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Topik Bantuan</label>
                    <select x-model="guestData.topic"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition-all">
                        <option value="konsultasi">Konsultasi Obat / Resep</option>
                        <option value="pemesanan">Pemesanan Produk</option>
                        <option value="komplain">Komplain Layanan</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <button type="submit" :disabled="isSubmitting"
                        class="w-full bg-brand-800 hover:bg-brand-700 disabled:opacity-60 disabled:cursor-not-allowed text-white font-semibold py-2.5 px-4 rounded-lg transition-all text-sm">
                    <span x-show="!isSubmitting">Mulai Chat</span>
                    <span x-show="isSubmitting" style="display:none;">Memulai sesi...</span>
                </button>
            </form>
            <p class="text-center text-xs text-gray-500 mt-4">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-brand-700 font-semibold hover:underline">Masuk di sini</a>
            </p>
        </div>

        {{-- STATE: CHAT UI --}}
        <div x-show="chatState === 'chat'" style="display:none;" class="flex-1 flex flex-col overflow-hidden">
            <!-- Messages Area -->
            <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50/50 overscroll-contain" id="cw-messages" style="overflow-y: auto;">
                <!-- Pesan selamat datang -->
                <div class="flex items-start gap-2">
                    <div class="w-7 h-7 rounded-full bg-brand-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="bg-white border border-gray-100 shadow-sm rounded-2xl rounded-tl-none px-3 py-2 text-sm text-gray-700 max-w-[85%]">
                        <p>Halo <strong x-text="displayName"></strong>! Selamat datang di Apotek Kinanthi. Ada yang bisa kami bantu?</p>
                    </div>
                </div>

                <!-- Daftar pesan -->
                <template x-for="msg in messages" :key="msg.id">
                    <div class="flex" :class="(msg.sender_type !== 'admin') ? 'justify-end' : 'justify-start'">
                        <!-- Pesan dengan Gambar (WhatsApp-style card) -->
                        <template x-if="msg.attachment_url">
                            <div class="max-w-[85%] rounded-2xl shadow-sm border p-1"
                                 :class="(msg.sender_type !== 'admin')
                                     ? 'bg-[#d9fdd3] text-gray-900 border-[#c6eabb]/70 rounded-tr-sm'
                                     : 'bg-white text-gray-800 border-gray-200 rounded-tl-sm'">
                                <img :src="msg.attachment_url" alt="Gambar"
                                     class="w-full max-h-52 object-cover rounded-xl cursor-pointer block"
                                     @click="window.open(msg.attachment_url, '_blank')">

                                <!-- Jika ada keterangan / caption -->
                                <template x-if="msg.message && msg.message.trim()">
                                    <div class="px-3 pt-2 pb-1.5 flex items-end justify-between gap-3">
                                        <p class="m-0 text-xs font-normal text-gray-900 leading-normal break-words flex-1"
                                           x-text="msg.message"></p>
                                        <div class="flex items-center gap-1 shrink-0 ml-auto self-end text-[10px] pb-0.5 whitespace-nowrap"
                                             :class="(msg.sender_type !== 'admin') ? 'text-gray-500' : 'text-gray-400'">
                                            <span x-text="formatTime(msg.created_at)"></span>
                                            <template x-if="msg.sender_type !== 'admin'">
                                                <span x-html="doubleTick(msg.is_read)"></span>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <!-- Jika gambar tanpa keterangan -->
                                <template x-if="!msg.message || !msg.message.trim()">
                                    <div class="px-2.5 pt-1 pb-1 flex items-center justify-end gap-1 text-[10px] whitespace-nowrap"
                                         :class="(msg.sender_type !== 'admin') ? 'text-gray-500' : 'text-gray-400'">
                                        <span x-text="formatTime(msg.created_at)"></span>
                                        <template x-if="msg.sender_type !== 'admin'">
                                            <span x-html="doubleTick(msg.is_read)"></span>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- Pesan Teks Saja (WhatsApp-style bubble) -->
                        <template x-if="!msg.attachment_url">
                            <div class="max-w-[85%] px-3.5 py-2 rounded-2xl text-xs shadow-sm border"
                                 :class="(msg.sender_type !== 'admin')
                                     ? 'bg-[#d9fdd3] text-gray-900 border-[#c6eabb]/70 rounded-tr-sm'
                                     : 'bg-white text-gray-800 border-gray-100 rounded-tl-sm'">
                                <p class="leading-relaxed break-words" x-text="msg.message"></p>
                                <div class="flex items-center justify-end gap-1 mt-1 text-[10px]"
                                     :class="(msg.sender_type !== 'admin') ? 'text-gray-500' : 'text-gray-400'">
                                    <span x-text="formatTime(msg.created_at)"></span>
                                    <template x-if="msg.sender_type !== 'admin'">
                                        <span x-html="doubleTick(msg.is_read)"></span>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Empty state -->
                <div x-show="messages.length === 0" class="text-center text-xs text-gray-400 py-4">
                    Belum ada pesan. Silakan ketik pesan pertama Anda.
                </div>

                <!-- Typing indicator -->
                <div x-show="isTyping" style="display:none;" class="flex items-start gap-2">
                    <div class="w-7 h-7 rounded-full bg-brand-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="bg-white border border-gray-100 shadow-sm rounded-2xl rounded-tl-none px-4 py-3">
                        <div class="flex gap-1">
                            <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:0ms"></span>
                            <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:150ms"></span>
                            <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:300ms"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Input -->
            <div class="shrink-0 p-3 bg-white border-t border-gray-100">
                {{-- Preview Gambar yang dipilih pengunjung --}}
                <div x-show="imagePreviewUrl" style="display:none;" class="mb-2">
                    <div class="relative inline-block">
                        <img :src="imagePreviewUrl" alt="preview" class="max-h-24 rounded-xl border border-gray-200 object-cover block">
                        <button type="button" @click="clearImagePreview()"
                                class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full text-xs flex items-center justify-center hover:bg-red-600 transition-colors shadow-sm">&times;</button>
                    </div>
                </div>

                <form @submit.prevent="sendMessage()" class="flex items-center gap-2">
                    {{-- Tombol + untuk kirim gambar pengunjung --}}
                    <label for="cw-img-input"
                           class="w-10 h-10 rounded-full bg-gray-100 hover:bg-brand-50 text-gray-600 hover:text-brand-800 flex items-center justify-center shrink-0 cursor-pointer transition-colors shadow-sm"
                           title="Kirim Foto / Gambar">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                        </svg>
                    </label>
                    <input type="file" id="cw-img-input"
                           accept="image/jpeg,image/png,image/gif,image/webp"
                           class="hidden"
                           @change="handleImageSelect($event)">

                    <input type="text" x-model="inputMsg" id="cw-input"
                           :placeholder="selectedImageFile ? 'Keterangan gambar (opsional)...' : 'Ketik pesan...'"
                           class="flex-1 bg-gray-50 border border-gray-200 rounded-full px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500/20 focus:bg-white transition-all">

                    <button type="submit" :disabled="(!inputMsg.trim() && !selectedImageFile) || isSending"
                            class="w-10 h-10 bg-brand-800 text-white rounded-full flex items-center justify-center shrink-0 hover:bg-brand-700 disabled:opacity-40 disabled:cursor-not-allowed transition-all shadow-sm">
                        <svg class="w-4 h-4 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        {{-- STATE: ERROR --}}
        <div x-show="chatState === 'error'" style="display:none;" class="flex-1 flex items-center justify-center p-6 text-center">
            <div>
                <svg class="w-10 h-10 text-red-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm text-gray-600 mb-1 font-semibold">Gagal terhubung</p>
                <p class="text-xs text-gray-400 mb-4" x-text="errorMsg"></p>
                <button @click="resetAndRetry()"
                        class="bg-brand-800 text-white text-sm py-2 px-5 rounded-lg hover:bg-brand-700 transition-all">
                    Coba Lagi
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function chatWidget() {
    return {
        chatOpen: false,

        // State: 'loading' | 'form' | 'chat' | 'error'
        // Selalu mulai dari 'loading', baru ditentukan oleh initChat()
        chatState: 'loading',

        sessionToken: null,
        messages: [],
        inputMsg: '',
        selectedImageFile: null,
        imagePreviewUrl: null,
        isSubmitting: false,
        isSending: false,
        isTyping: false,
        pollInterval: null,
        unreadCount: 0,
        displayName: '',
        errorMsg: '',
        guestData: { guest_name: '', guest_phone: '', topic: 'konsultasi' },
        getCsrfToken() {
            return document.querySelector('meta[name=csrf-token]') ? document.querySelector('meta[name=csrf-token]').content : '';
        },

        // ─── Inisialisasi ─────────────────────────────────────────────────
        async initChat() {
            // Dengarkan event dari form kontak (di halaman yang sama)
            window.addEventListener('chat-session-ready', async (e) => {
                const { token, displayName } = e.detail;
                this.stopPolling();
                this.sessionToken = token;
                this.displayName  = displayName || '';
                this.chatState    = 'chat';
                await this.fetchMessages();
                this.startPolling();
            });

            // Cek apakah ada sesi tersimpan di localStorage
            const savedToken = localStorage.getItem('kinanthi_chat_token');

            if (savedToken) {
                // Verifikasi token masih valid di server
                const valid = await this.verifyToken(savedToken);
                if (valid) {
                    this.sessionToken = savedToken;
                    // Ambil displayName dari prefill jika ada
                    const prefill = localStorage.getItem('kinanthi_contact_prefill');
                    if (prefill) {
                        try {
                            const p = JSON.parse(prefill);
                            if (p.name) this.displayName = p.name.split(' ')[0];
                        } catch(e) {}
                    }
                    this.chatState = 'chat';
                    await this.fetchMessages(true);
                    this.startPolling();
                    return;
                } else {
                    // Token sudah tidak valid (sesi dihapus/ditutup) — hapus dari storage
                    localStorage.removeItem('kinanthi_chat_token');
                    localStorage.removeItem('kinanthi_contact_prefill');
                }
            }

            @if(auth()->check())
                // User sudah login → cari sesi aktif atau buat baru
                await this.startAuthSession();
            @else
                // Tamu tanpa sesi → tampilkan form
                // Pre-fill dari localStorage jika ada data kontak sebelumnya
                const prefill = localStorage.getItem('kinanthi_contact_prefill');
                if (prefill) {
                    try {
                        const p = JSON.parse(prefill);
                        this.guestData.guest_name  = p.name  || '';
                        this.guestData.guest_phone = p.phone || '';
                    } catch(e) {}
                }
                this.chatState = 'form';
            @endif
        },

        // ─── Verifikasi token ke server ───────────────────────────────────
        async verifyToken(token) {
            try {
                const res = await fetch('/chat/' + token + '/messages', {
                    headers: { 'Accept': 'application/json' }
                });
                return res.ok; // 200 = valid, 404 = tidak ditemukan
            } catch (e) {
                return false;
            }
        },

        // ─── User login: buat/ambil sesi otomatis ────────────────────────
        async startAuthSession() {
            this.chatState = 'loading';
            try {
                const res = await fetch('/chat/start', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.getCsrfToken(),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ topic: 'konsultasi' })
                });

                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    throw new Error(err.message || 'Server error: ' + res.status);
                }

                const data = await res.json();
                if (data.success && data.session) {
                    this.sessionToken = data.session.token;
                    this.displayName = '{{ auth()->check() ? explode(" ", auth()->user()->name)[0] : "" }}';
                    localStorage.setItem('kinanthi_chat_token', this.sessionToken);
                    this.chatState = 'chat';
                    await this.fetchMessages(true);
                    this.startPolling();
                } else {
                    throw new Error('Respons server tidak valid');
                }
            } catch (e) {
                console.error('[Chat] startAuthSession error:', e);
                this.errorMsg = e.message || 'Tidak dapat terhubung ke server.';
                this.chatState = 'error';
            }
        },

        // ─── Tamu: mulai sesi dari form ───────────────────────────────────
        async startGuestSession() {
            if (!this.guestData.guest_name.trim() || !this.guestData.guest_phone.trim()) return;

            this.isSubmitting = true;
            try {
                const res = await fetch('/chat/start', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.getCsrfToken(),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(this.guestData)
                });

                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    throw new Error(err.message || 'Server error: ' + res.status);
                }

                const data = await res.json();
                if (data.success && data.session) {
                    this.sessionToken = data.session.token;
                    this.displayName  = this.guestData.guest_name;
                    localStorage.setItem('kinanthi_chat_token', this.sessionToken);
                    this.chatState = 'chat';
                    await this.fetchMessages(true);
                    this.startPolling();
                } else {
                    throw new Error('Respons server tidak valid');
                }
            } catch (e) {
                console.error('[Chat] startGuestSession error:', e);
                this.errorMsg  = e.message || 'Gagal memulai sesi. Coba lagi.';
                this.chatState = 'error';
            } finally {
                this.isSubmitting = false;
            }
        },

        // ─── Ambil pesan dari server ──────────────────────────────────────
        async fetchMessages(forceScroll = false) {
            if (!this.sessionToken) return;
            try {
                const res  = await fetch('/chat/' + this.sessionToken + '/messages', {
                    headers: { 'Accept': 'application/json' }
                });

                if (res.status === 404) {
                    // Sesi tidak ditemukan — reset
                    console.warn('[Chat] Sesi tidak ditemukan, mereset widget.');
                    this.resetSession();
                    return;
                }

                if (!res.ok) return;

                const data = await res.json();
                if (data.success) {
                    // ── Deteksi sesi ditutup oleh admin ──────────────────
                    if (data.session_status === 'closed') {
                        this.stopPolling();
                        this.chatState = 'session_ended';
                        // Hapus data sesi dari localStorage
                        localStorage.removeItem('kinanthi_chat_token');
                        localStorage.removeItem('kinanthi_contact_prefill');
                        // Kembalikan ke welcome screen setelah 3 detik
                        setTimeout(() => {
                            this.sessionToken = null;
                            this.messages     = [];
                            @if(auth()->check())
                                this.startAuthSession();
                            @else
                                this.guestData = { guest_name: '', guest_phone: '', topic: 'konsultasi' };
                                this.chatState = 'form';
                            @endif
                        }, 3000);
                        return;
                    }

                    const prevLen = this.messages.length;
                    this.messages = data.messages || [];
                    const newLen  = this.messages.length;

                    if (forceScroll || newLen > prevLen) {
                        this.scrollToBottom(forceScroll);
                        // Hitung pesan admin yang belum dibaca
                        if (!this.chatOpen) {
                            this.unreadCount = this.messages.filter(
                                m => m.sender_type === 'admin' && !m.is_read
                            ).length;
                        }
                    }
                }
            } catch (e) {
                console.error('[Chat] fetchMessages error:', e);
            }
        },

        // ─── Tangani pemilihan gambar oleh pengunjung ───────────────────
        handleImageSelect(event) {
            const file = event.target.files ? event.target.files[0] : null;
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('File yang dipilih harus berupa gambar.');
                event.target.value = '';
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran gambar maksimal adalah 5MB.');
                event.target.value = '';
                return;
            }

            this.selectedImageFile = file;
            this.imagePreviewUrl   = URL.createObjectURL(file);

            this.$nextTick(() => {
                const input = document.getElementById('cw-input');
                if (input) input.focus();
            });
        },

        // ─── Batalkan gambar yang dipilih ─────────────────────────────────
        clearImagePreview() {
            if (this.imagePreviewUrl) {
                URL.revokeObjectURL(this.imagePreviewUrl);
            }
            this.selectedImageFile = null;
            this.imagePreviewUrl   = null;
            const fileEl = document.getElementById('cw-img-input');
            if (fileEl) fileEl.value = '';
        },

        // ─── Kirim pesan (Teks atau Gambar + Keterangan) ──────────────────
        async sendMessage() {
            const text     = this.inputMsg.trim();
            const hasImage = !!this.selectedImageFile;

            if ((!text && !hasImage) || !this.sessionToken || this.isSending) return;

            this.isSending = true;

            const fileToSend   = this.selectedImageFile;
            const localPreview = this.imagePreviewUrl;
            const caption      = text;

            const optimisticMsg = {
                id: 'temp-' + Date.now(),
                sender_type: '{{ auth()->check() ? "user" : "guest" }}',
                message: caption,
                attachment_url: localPreview || null,
                created_at: new Date().toISOString(),
                is_read: false
            };
            this.messages.push(optimisticMsg);
            this.inputMsg = '';
            this.clearImagePreview();
            this.scrollToBottom(true);

            try {
                let res;
                if (hasImage) {
                    const fd = new FormData();
                    fd.append('image', fileToSend);
                    if (caption) fd.append('caption', caption);

                    res = await fetch('/chat/' + this.sessionToken + '/send', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': this.getCsrfToken(),
                            'Accept': 'application/json'
                        },
                        body: fd
                    });
                } else {
                    res = await fetch('/chat/' + this.sessionToken + '/send', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.getCsrfToken(),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ message: text })
                    });
                }

                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    throw new Error(err.message || 'Gagal mengirim. Status: ' + res.status);
                }

                // Refresh dari server untuk dapat data pesan yang sesungguhnya
                await this.fetchMessages(true);
            } catch (e) {
                console.error('[Chat] sendMessage error:', e);
                // Hapus pesan optimistic jika gagal
                this.messages = this.messages.filter(m => m.id !== optimisticMsg.id);
                alert('Gagal mengirim pesan: ' + e.message);
            } finally {
                this.isSending = false;
            }
        },

        // ─── Polling ─────────────────────────────────────────────────────
        startPolling() {
            if (this.pollInterval) clearInterval(this.pollInterval);
            this.pollInterval = setInterval(() => this.fetchMessages(), 3000);
        },

        stopPolling() {
            if (this.pollInterval) {
                clearInterval(this.pollInterval);
                this.pollInterval = null;
            }
        },

        // ─── Toggle chat + reset unread ───────────────────────────────────
        toggleChat() {
            this.chatOpen = !this.chatOpen;
            if (this.chatOpen) {
                this.unreadCount = 0;
                this.$nextTick(() => this.scrollToBottom(true));
            }
        },

        // ─── Reset sesi (sesi tidak ditemukan / expired) ──────────────────
        resetSession() {
            this.stopPolling();
            this.sessionToken = null;
            this.messages = [];
            localStorage.removeItem('kinanthi_chat_token');
            @if(auth()->check())
                this.startAuthSession();
            @else
                this.chatState = 'form';
            @endif
        },

        // ─── Reset dan coba lagi dari error state ─────────────────────────
        resetAndRetry() {
            localStorage.removeItem('kinanthi_chat_token');
            this.sessionToken = null;
            this.messages = [];
            this.errorMsg = '';
            this.chatState = 'loading';
            this.initChat();
        },

        // ─── Utility ─────────────────────────────────────────────────────
        scrollToBottom(force = false) {
            this.$nextTick(() => {
                const el = document.getElementById('cw-messages');
                if (!el) return;
                const isNearBottom = (el.scrollHeight - el.scrollTop - el.clientHeight < 120);
                if (force || isNearBottom) {
                    el.scrollTop = el.scrollHeight;
                }
            });
        },

        formatTime(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            const h = ('0' + d.getHours()).slice(-2);
            const m = ('0' + d.getMinutes()).slice(-2);
            return h + '.' + m;
        },

        doubleTick(isRead) {
            const color = isRead ? '#53bdeb' : '#8e9297';
            return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 15" width="13" height="13" style="display:inline-block;vertical-align:middle;margin-left:2px;flex-shrink:0;">'
                + '<path d="M15.01 3.316l-.478-.372a.365.365 0 0 0-.51.063L8.666 9.879a.32.32 0 0 1-.484.033l-.358-.325a.319.319 0 0 0-.484.032l-.378.483a.418.418 0 0 0 .036.541l1.32 1.266c.143.14.361.125.484-.033l6.272-8.048a.366.366 0 0 0-.064-.512zm-4.1 0l-.478-.372a.365.365 0 0 0-.51.063L4.566 9.879a.32.32 0 0 1-.484.033L1.891 7.769a.366.366 0 0 0-.515.006l-.423.433a.364.364 0 0 0 .006.514l3.258 3.185c.143.14.361.125.484-.033l6.272-8.048a.365.365 0 0 0-.063-.51z" fill="' + color + '"/>'
                + '</svg>';
        }
    };
}
</script>

<style>
    #cw-messages {
        scrollbar-width: thin;
        scrollbar-color: rgba(156, 163, 175, 0.6) transparent;
    }
    #cw-messages::-webkit-scrollbar {
        width: 6px;
    }
    #cw-messages::-webkit-scrollbar-track {
        background: transparent;
    }
    #cw-messages::-webkit-scrollbar-thumb {
        background-color: rgba(156, 163, 175, 0.6);
        border-radius: 9999px;
    }
    #cw-messages::-webkit-scrollbar-thumb:hover {
        background-color: rgba(107, 114, 128, 0.9);
    }
</style>
