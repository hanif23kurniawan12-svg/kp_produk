<x-account-layout title="Riwayat Chat" activeTab="chat" :totalChats="$totalChats" :totalConsultations="$totalConsultations">
    <div x-data="userChatHistory()" class="space-y-6">

        {{-- Top Info & Action Bar --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Riwayat Percakapan CS</h2>
                <p class="text-xs text-gray-500">Daftar sesi konsultasi langsung dan interaksi chat Anda bersama apoteker & CS</p>
            </div>
            <button @click="openGlobalChatWidget()" class="btn-brand py-2.5 px-5 rounded-2xl text-xs font-semibold shrink-0 shadow-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                Mulai Chat Baru
            </button>
        </div>

        {{-- Sessions List --}}
        @if($sessions->count() > 0)
            <div class="grid grid-cols-1 gap-4">
                @foreach($sessions as $session)
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 sm:p-6 hover:shadow-md transition-all">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl {{ $session->status === 'open' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }} flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                            </div>

                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-gray-900 text-base">Topik: {{ ucfirst($session->topic) }}</span>
                                    @if($session->status === 'open')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                            Sesi Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                            Selesai
                                        </span>
                                    @endif
                                </div>

                                <p class="text-xs text-gray-500">
                                    Dimulai: {{ $session->created_at->translatedFormat('d F Y, H:i') }} • {{ $session->messages->count() }} pesan
                                </p>

                                @if($session->lastMessage)
                                    <p class="text-sm text-gray-700 italic bg-gray-50/80 px-3 py-1.5 rounded-xl border border-gray-100 mt-2 max-w-xl line-clamp-1">
                                        <span class="font-semibold text-gray-900">{{ $session->lastMessage->sender_type === 'admin' ? 'Apoteker/CS' : 'Anda' }}:</span>
                                        "{{ $session->lastMessage->message }}"
                                    </p>
                                @endif
                            </div>
                        </div>

                        {{-- Action Buttons & Rating --}}
                        <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-gray-100">
                            @if($session->rating)
                                <div class="flex items-center gap-1 text-yellow-400">
                                    @for($i = 0; $i < $session->rating; $i++)
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                            @endif

                            <div class="flex items-center gap-2">
                                @if($session->status === 'open')
                                    <button @click="openGlobalChatWidget()"
                                            class="btn-brand text-xs py-2 px-3.5 rounded-xl shadow-sm">
                                        Buka Chat
                                    </button>
                                @else
                                    <button @click="viewTranscript('{{ $session->token }}', '{{ ucfirst($session->topic) }}', '{{ $session->created_at->translatedFormat('d M Y H:i') }}', '{{ $session->status }}')"
                                            class="btn-brand-outline text-xs py-2 px-3.5 rounded-xl inline-flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Lihat Pesan
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $sessions->links() }}
            </div>
        @else
            {{-- Empty State --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-16 h-16 bg-brand-50 text-brand-700 rounded-3xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Riwayat Chat</h3>
                <p class="text-sm text-gray-500 max-w-md mx-auto mb-6">Anda belum memiliki riwayat percakapan konsultasi dengan tim apoteker atau customer service kami.</p>
                <button @click="openGlobalChatWidget()" class="btn-brand py-2.5 px-6 rounded-2xl text-sm font-semibold shadow-md">
                    Konsultasi Sekarang
                </button>
            </div>
        @endif

        {{-- Modal Transcript Viewer --}}
        <div x-show="modalOpen" style="display:none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <div x-show="modalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="modalOpen = false" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>

                <div x-show="modalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl w-full flex flex-col" style="max-height: 85vh;">
                    
                    {{-- Modal Header --}}
                    <div class="bg-brand-800 text-white px-6 py-4 flex justify-between items-center shrink-0">
                        <div>
                            <h3 class="text-base font-bold" x-text="'Topik: ' + activeTranscript.topic"></h3>
                            <p class="text-xs text-brand-100" x-text="activeTranscript.date + ' • Sesi ' + (activeTranscript.status === 'open' ? 'Aktif' : 'Selesai')"></p>
                        </div>
                        <button @click="modalOpen = false" class="text-brand-200 hover:text-white p-1 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    {{-- Modal Message List --}}
                    <div class="p-6 overflow-y-auto space-y-4 flex-1 bg-gray-50/60 min-h-[300px] max-h-[500px]">
                        <div x-show="isLoading" class="text-center py-12 text-gray-400">
                            <svg class="w-8 h-8 animate-spin mx-auto text-brand-600 mb-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            Memuat pesan...
                        </div>

                        <template x-if="!isLoading && messages.length === 0">
                            <div class="text-center py-12 text-gray-400 text-sm">
                                Tidak ada pesan dalam sesi ini.
                            </div>
                        </template>

                        <template x-for="msg in messages" :key="msg.id">
                            <div :class="msg.sender_type === 'admin' ? 'flex items-start gap-2.5' : 'flex items-start gap-2.5 justify-end'">
                                <template x-if="msg.sender_type === 'admin'">
                                    <div class="w-8 h-8 rounded-full bg-brand-800 text-white flex items-center justify-center text-xs font-bold shrink-0 shadow-sm">
                                        CS
                                    </div>
                                </template>

                                <!-- Pesan dengan Gambar (WhatsApp-style card) -->
                                <template x-if="msg.attachment_url">
                                    <div class="max-w-[80%] rounded-2xl shadow-sm border p-1"
                                         :class="msg.sender_type === 'admin'
                                             ? 'bg-white text-gray-800 border-gray-100 rounded-tl-sm'
                                             : 'bg-[#d9fdd3] text-gray-900 border-[#c6eabb]/70 rounded-tr-sm'">
                                        <img :src="msg.attachment_url" alt="Gambar"
                                             class="w-full max-h-56 object-cover rounded-xl cursor-pointer block"
                                             @click="window.open(msg.attachment_url, '_blank')">

                                        <!-- Ada caption -->
                                        <template x-if="msg.message && msg.message.trim()">
                                            <div class="px-3 pt-2 pb-1.5 flex items-end justify-between gap-3">
                                                <p class="m-0 text-xs font-normal text-gray-900 leading-normal break-words flex-1"
                                                   x-text="msg.message"></p>
                                                <span class="text-[10px] whitespace-nowrap shrink-0 ml-auto self-end pb-0.5"
                                                      :class="msg.sender_type === 'admin' ? 'text-gray-400' : 'text-gray-500'"
                                                      x-text="formatTime(msg.created_at)"></span>
                                            </div>
                                        </template>

                                        <!-- Tanpa caption -->
                                        <template x-if="!msg.message || !msg.message.trim()">
                                            <div class="px-2.5 pt-1 pb-1 flex items-center justify-end gap-1 text-[10px] whitespace-nowrap"
                                                  :class="msg.sender_type === 'admin' ? 'text-gray-400' : 'text-gray-500'">
                                                <span x-text="formatTime(msg.created_at)"></span>
                                            </div>
                                        </template>
                                    </div>
                                </template>

                                <!-- Pesan Teks Saja -->
                                <template x-if="!msg.attachment_url">
                                    <div class="max-w-[80%] px-3.5 py-2 rounded-2xl text-xs shadow-sm border"
                                         :class="msg.sender_type === 'admin'
                                             ? 'bg-white border-gray-100 text-gray-800 rounded-tl-sm'
                                             : 'bg-[#d9fdd3] text-gray-900 border-[#c6eabb]/70 rounded-tr-sm'">
                                        <p class="leading-relaxed break-words" x-text="msg.message"></p>
                                        <span class="text-[10px] mt-1 block text-right"
                                              :class="msg.sender_type === 'admin' ? 'text-gray-400' : 'text-gray-500'"
                                              x-text="formatTime(msg.created_at)"></span>
                                    </div>
                                </template>

                                <template x-if="msg.sender_type !== 'admin'">
                                    <img src="{{ $user->avatarUrl() }}" alt="Anda" class="w-8 h-8 rounded-full object-cover shrink-0 shadow-sm">
                                </template>
                            </div>
                        </template>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="bg-gray-50 px-6 py-3.5 border-t border-gray-100 flex justify-between items-center shrink-0">
                        <span class="text-xs text-gray-500">Transkrip Percakapan Resmi</span>
                        <button @click="modalOpen = false" class="btn-brand-outline text-xs py-2 px-4 rounded-xl">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function userChatHistory() {
            return {
                modalOpen: false,
                isLoading: false,
                activeTranscript: {
                    topic: '',
                    date: '',
                    status: ''
                },
                messages: [],
                openGlobalChatWidget() {
                    const chatBtn = document.getElementById('chat-toggle-btn');
                    if (chatBtn) {
                        chatBtn.click();
                    }
                },
                viewTranscript(token, topic, date, status) {
                    this.activeTranscript = { topic, date, status };
                    this.messages = [];
                    this.isLoading = true;
                    this.modalOpen = true;

                    fetch(`/chat/${token}/messages`)
                        .then(res => res.json())
                        .then(data => {
                            this.isLoading = false;
                            if (data.success && data.messages) {
                                this.messages = data.messages;
                            }
                        })
                        .catch(err => {
                            this.isLoading = false;
                            console.error(err);
                        });
                },
                formatTime(isoString) {
                    if (!isoString) return '';
                    const d = new Date(isoString);
                    const h = ('0' + d.getHours()).slice(-2);
                    const m = ('0' + d.getMinutes()).slice(-2);
                    return h + '.' + m;
                }
            };
        }
    </script>
    @endpush
</x-account-layout>
