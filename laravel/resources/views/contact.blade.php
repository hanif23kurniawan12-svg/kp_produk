<x-app-layout>
    {{-- Hero Kontak with Sharp Workspace Background & Bening (Transparent) Box --}}
    <section class="relative min-h-[340px] md:min-h-[400px] flex items-center justify-center text-center overflow-hidden py-12 md:py-16 bg-[#051F20]">
        {{-- Background Image: 100% Sharp & Unblurred --}}
        <div class="absolute inset-0 z-0 overflow-hidden">
            <img src="{{ asset('images/contact-banner.jpg') }}" 
                 alt="Hubungi Kami - Apotek Kinanthi" 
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
                    Hubungi <span class="text-[#DAF1DE]">Kami</span>
                </h1>

                {{-- Subtitle --}}
                <p class="text-white text-base sm:text-lg md:text-xl font-medium max-w-xl mx-auto leading-relaxed"
                   style="text-shadow: 0 2px 8px rgba(0, 0, 0, 0.9), 0 1px 3px rgba(0, 0, 0, 0.8);">
                    Ada pertanyaan atau butuh bantuan? Tim kami siap membantu Anda kapan saja.
                </p>
            </div>
        </div>
    </section>

    {{-- Konten Utama --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

                {{-- ============================================================ --}}
                {{-- Form Kontak — Terintegrasi dengan Live Chat                  --}}
                {{-- ============================================================ --}}
                <div class="bg-white rounded-3xl shadow-lg p-8 border border-gray-100"
                     x-data="contactForm">

                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Kirim Pesan</h2>
                    <p class="text-sm text-gray-500 mb-6">
                        Pesan Anda akan langsung masuk ke Live Chat dan dijawab oleh apoteker kami.
                    </p>

                    {{-- ── SUCCESS STATE ──────────────────────────────────────── --}}
                    <div x-show="state === 'success'" style="display:none;" class="text-center py-8">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Pesan Terkirim! 🎉</h3>
                        <p class="text-sm text-gray-500 mb-6">
                            Pesan Anda sudah masuk ke Live Chat kami. Apoteker akan segera membalas.
                        </p>
                        <button @click="openChatWidget()"
                                class="w-full py-3 bg-brand-800 text-white font-bold rounded-xl hover:bg-brand-700 transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                            Buka Live Chat untuk Melihat Balasan
                        </button>
                        <button @click="state = 'idle'; form.message = ''"
                                class="w-full mt-3 py-2.5 border border-gray-300 text-gray-600 font-medium rounded-xl hover:bg-gray-50 transition-all text-sm">
                            Kirim Pesan Lain
                        </button>
                    </div>

                    {{-- ── FORM STATE ──────────────────────────────────────────── --}}
                    <form x-show="state !== 'success'" @submit.prevent="submitForm()" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" x-model="form.name" required
                                   placeholder="Masukkan nama Anda"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                            <input type="email" x-model="form.email"
                                   placeholder="email@contoh.com"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                No. Telepon / WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" x-model="form.phone" required
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Topik</label>
                            <select x-model="form.topic"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition text-sm bg-white">
                                <option value="konsultasi">Konsultasi Obat / Resep</option>
                                <option value="pemesanan">Pemesanan Produk</option>
                                <option value="komplain">Komplain Layanan</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Pesan <span class="text-red-500">*</span>
                            </label>
                            <textarea x-model="form.message" rows="5" required
                                      placeholder="Tuliskan pertanyaan atau pesan Anda..."
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition text-sm resize-none"></textarea>
                        </div>

                        {{-- Error alert --}}
                        <div x-show="errorMsg" style="display:none;"
                             class="flex items-start gap-2 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
                            <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span x-text="errorMsg"></span>
                        </div>

                        <button type="submit" :disabled="state === 'loading'"
                                class="w-full py-3.5 bg-brand-800 text-white font-bold rounded-xl hover:bg-brand-700 hover:-translate-y-0.5 transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed disabled:translate-y-0">
                            <template x-if="state === 'loading'">
                                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </template>
                            <template x-if="state !== 'loading'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                            </template>
                            <span x-text="state === 'loading' ? 'Mengirim...' : 'Kirim Pesan'"></span>
                        </button>
                        <p class="text-center text-xs text-gray-400">
                            Pesan langsung diterima oleh apoteker via Live Chat.
                        </p>
                    </form>
                </div>

                {{-- Info Kontak --}}
                <div class="space-y-6">
                    <div class="group bg-white rounded-2xl p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-brand-100 flex items-center justify-center text-brand-800 shrink-0">
                            <svg class="w-6 h-6 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1">Alamat</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">Jl. Dieng No.24, Wonosobo Timur,<br>Kec. Wonosobo, Kabupaten Wonosobo,<br>Jawa Tengah 56311</p>
                        </div>
                    </div>

                    <div class="group bg-white rounded-2xl p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 shrink-0">
                            <svg class="w-6 h-6 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1">Telepon</h3>
                            <p class="text-gray-600 text-sm">{{ $globalSettings['phone'] ?? '(081238575662)' }}</p>
                            <p class="text-gray-500 text-xs mt-1">Senin – Sabtu, 07:00 – 22:00 WIB</p>
                        </div>
                    </div>

                    <div class="group bg-white rounded-2xl p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-orange-50 flex items-center justify-center text-orange-600 shrink-0">
                            <svg class="w-6 h-6 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-2">Jam Operasional</h3>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li class="flex justify-between w-56"><span>Senin – Jumat</span><span class="font-semibold">07:00 – 22:00</span></li>
                                <li class="flex justify-between w-56"><span>Sabtu</span><span class="font-semibold">07:00 – 22:00</span></li>
                                <li class="flex justify-between w-56"><span>Minggu</span><span class="font-semibold">08:00 – 20:00</span></li>
                            </ul>
                        </div>
                    </div>

                    <a href="https://wa.me/6281238575662" target="_blank"
                        class="group flex items-center gap-3 bg-green-500 hover:bg-green-600 text-white font-bold px-6 py-4 rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <svg class="w-6 h-6 group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.557 4.116 1.532 5.845L.057 23.454a.75.75 0 00.944.866l5.788-1.517A11.945 11.945 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75a9.712 9.712 0 01-5.054-1.413l-.363-.215-3.76.986.998-3.658-.237-.377A9.716 9.716 0 012.25 12C2.25 6.615 6.615 2.25 12 2.25S21.75 6.615 21.75 12 17.385 21.75 12 21.75z"/>
                        </svg>
                        Chat via WhatsApp Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Peta --}}
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Temukan Kami di Peta</h2>
            <div class="rounded-3xl overflow-hidden shadow-xl border border-gray-100 h-80">
                <iframe
                    src="https://maps.google.com/maps?q=Apotek+Kinanthi+Jl+Dieng+No+24+Wonosobo+Jawa+Tengah&t=&z=17&ie=UTF8&iwloc=&output=embed"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
    document.addEventListener('alpine:init', function() {
        Alpine.data('contactForm', function() {
            return {
                state: 'idle',
                errorMsg: '',
                form: {
                    name: '',
                    email: '',
                    phone: '',
                    topic: 'konsultasi',
                    message: ''
                },
                getCsrfToken() {
                    return document.querySelector('meta[name=csrf-token]')
                            ? document.querySelector('meta[name=csrf-token]').content : '';
                },

                /**
                 * init() dipanggil otomatis oleh Alpine saat komponen dimuat.
                 * Pre-fill data dari user yang login atau dari localStorage.
                 */
                init() {
                    @if(auth()->check())
                        {{-- User login → isi otomatis --}}
                        this.form.name  = @json(auth()->user()->name);
                        this.form.email = @json(auth()->user()->email);
                        this.form.phone = @json(auth()->user()->phone ?? '');
                    @else
                        {{-- Tamu → ambil dari localStorage jika pernah isi sebelumnya --}}
                        try {
                            const saved = localStorage.getItem('kinanthi_contact_prefill');
                            if (saved) {
                                const p = JSON.parse(saved);
                                this.form.name  = p.name  || '';
                                this.form.phone = p.phone || '';
                                this.form.email = p.email || '';
                            }
                        } catch(e) {}
                    @endif
                },

                /**
                 * Submit form:
                 * 1. Buat sesi chat baru (atau ambil yang ada jika login)
                 * 2. Kirim pesan pertama ke sesi tersebut
                 * 3. Simpan token + data ke localStorage
                 * 4. Beritahu widget chat via CustomEvent
                 */
                async submitForm() {
                    this.errorMsg = '';

                    if (!this.form.name.trim() || !this.form.phone.trim() || !this.form.message.trim()) {
                        this.errorMsg = 'Nama, No. Telepon, dan Pesan wajib diisi.';
                        return;
                    }

                    this.state = 'loading';

                    try {
                        // ── 1. Buat / ambil sesi chat ─────────────────────────
                        const sessionRes = await fetch('/chat/start', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                guest_name:  this.form.name.trim(),
                                guest_phone: this.form.phone.trim(),
                                topic:       this.form.topic
                            })
                        });

                        if (!sessionRes.ok) {
                            const e = await sessionRes.json().catch(() => ({}));
                            throw new Error(e.message || 'Gagal membuat sesi (HTTP ' + sessionRes.status + ')');
                        }

                        const { success, session } = await sessionRes.json();
                        if (!success || !session) throw new Error('Respons sesi tidak valid.');

                        const token = session.token;

                        // ── 2. Kirim pesan pertama ────────────────────────────
                        let msgText = this.form.message.trim();

                        const msgRes = await fetch('/chat/' + token + '/send', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ message: msgText })
                        });

                        if (!msgRes.ok) {
                            const e = await msgRes.json().catch(() => ({}));
                            throw new Error(e.message || 'Pesan gagal dikirim (HTTP ' + msgRes.status + ')');
                        }

                        // ── 3. Simpan ke localStorage ─────────────────────────
                        localStorage.setItem('kinanthi_chat_token', token);
                        localStorage.setItem('kinanthi_contact_prefill', JSON.stringify({
                            name:  this.form.name.trim(),
                            phone: this.form.phone.trim(),
                            email: this.form.email.trim()
                        }));

                        // ── 4. Notify chat widget ─────────────────────────────
                        window.dispatchEvent(new CustomEvent('chat-session-ready', {
                            detail: {
                                token:       token,
                                displayName: this.form.name.trim().split(' ')[0]
                            }
                        }));

                        this.state = 'success';
                        this.form.message = '';

                    } catch (e) {
                        console.error('[ContactForm]', e);
                        this.errorMsg = e.message || 'Terjadi kesalahan. Silakan coba lagi.';
                        this.state = 'idle';
                    }
                },

                /**
                 * Klik tombol chat widget untuk membukanya.
                 */
                openChatWidget() {
                    const btn = document.getElementById('chat-toggle-btn');
                    if (btn) btn.click();
                    setTimeout(() => {
                        window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
                    }, 300);
                }
            };
        });
    });
    </script>
    @endpush
</x-app-layout>
