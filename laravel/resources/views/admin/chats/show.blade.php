<x-admin-layout>
    <x-slot name="title">Chat: {{ $chat->senderName() }}</x-slot>

    <div class="mb-4">
        <a href="{{ route('admin.chat.index') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Chat
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Chat History --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col" style="height:600px;">

                {{-- Header --}}
                <div class="p-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center rounded-t-2xl shrink-0">
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
                        </svg>
                        Percakapan
                    </h3>
                    <div class="flex items-center gap-3">
                        <span class="flex items-center gap-1 text-xs text-green-600">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                            Live
                        </span>
                        @if($chat->status === 'open')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Aktif</span>
                            <button id="admin-close-session-btn" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-lg transition-colors shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Selesaikan Sesi
                            </button>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Selesai</span>
                        @endif
                    </div>
                </div>

                {{-- Messages --}}
                <div id="admin-chat-messages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50/30">
                    {{-- Dirender oleh JavaScript --}}
                </div>

                {{-- Reply form --}}
                @if($chat->status === 'open')
                <div class="shrink-0 p-4 border-t border-gray-100 bg-white rounded-b-2xl">
                    {{-- Image preview + caption --}}
                    <div id="admin-img-preview-wrap" class="hidden mb-3">
                        <div class="relative inline-block">
                            <img id="admin-img-preview" src="" alt="preview" class="max-h-36 rounded-xl border border-gray-200 object-cover block">
                            <button type="button" id="admin-img-cancel" class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full text-xs flex items-center justify-center hover:bg-red-600 transition-colors">&times;</button>
                        </div>
                        <div class="mt-2">
                            <input type="text" id="admin-caption-input"
                                   placeholder="Tambahkan keterangan gambar (opsional)..."
                                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-200 outline-none transition-all bg-gray-50">
                        </div>
                    </div>
                    <form id="admin-reply-form" class="flex gap-2 items-center">
                        {{-- Tombol Gambar (+) --}}
                        <label for="admin-img-input" class="w-9 h-9 shrink-0 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-brand-50 hover:text-brand-800 transition-colors cursor-pointer" title="Kirim Gambar">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                        </label>
                        <input type="file" id="admin-img-input" accept="image/jpeg,image/png,image/gif,image/webp" class="hidden">

                        <input type="text" id="admin-reply-input"
                               placeholder="Ketik balasan untuk {{ $chat->senderName() }}..."
                               class="flex-1 rounded-full border border-gray-300 px-4 py-2 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-200 outline-none transition-all">
                        <button type="submit"
                                id="admin-reply-btn"
                                class="w-10 h-10 rounded-full bg-brand-800 text-white flex items-center justify-center hover:bg-brand-900 transition-colors shrink-0 disabled:opacity-50">
                            <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>

        {{-- Sidebar Info --}}
        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h4 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Informasi Sesi</h4>
                <div class="space-y-4 text-sm">
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Nama Pengirim</p>
                        <p class="font-medium text-gray-900">{{ $chat->senderName() }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Kontak</p>
                        <p class="font-medium text-gray-900">
                            {{ $chat->user_id ? ($chat->user->phone ?? 'Tidak tersedia') : ($chat->guest_phone ?? 'Tidak tersedia') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Topik</p>
                        <p class="font-medium text-gray-900 capitalize">{{ $chat->topic }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Waktu Mulai</p>
                        <p class="font-medium text-gray-900">{{ $chat->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Token Sesi</p>
                        <p class="font-mono text-xs text-gray-500 break-all">{{ $chat->token }}</p>
                    </div>
                    @if($chat->status === 'closed' && $chat->rating)
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold mb-1">Rating</p>
                        <div class="flex text-yellow-400">
                            @for($i = 0; $i < $chat->rating; $i++)
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            @endfor
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="bg-brand-50 rounded-2xl border border-brand-100 p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-brand-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-xs text-brand-700 leading-relaxed">
                        Pesan baru dari customer otomatis muncul setiap <strong>3 detik</strong>. Balasan admin langsung terkirim ke widget customer.
                    </p>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    (function() {
        var TOKEN     = '{{ $chat->token }}';
        var REPLY_URL = '{{ route("admin.chat.reply", $chat->id, false) }}';
        var CLOSE_URL = '{{ route("admin.chat.close", $chat->id, false) }}';
        var INDEX_URL = '{{ route("admin.chat.index", [], false) }}';
        var STATUS    = '{{ $chat->status }}';

        var messages  = [];
        var isSending = false;
        var container = null;
        var form      = null;
        var input     = null;
        var submitBtn = null;
        var selectedImageFile = null;

        function getCsrfToken() {
            var meta = document.querySelector('meta[name=csrf-token]');
            return meta ? meta.content : '';
        }

        // ── Tanda centang dua (WhatsApp-style) ───────────────────────────
        function doubleTick(isRead) {
            var color = isRead ? '#53bdeb' : '#8e9297';
            return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 15" width="14" height="14" style="display:inline-block;vertical-align:middle;margin-left:3px;flex-shrink:0;">'
                + '<path d="M15.01 3.316l-.478-.372a.365.365 0 0 0-.51.063L8.666 9.879a.32.32 0 0 1-.484.033l-.358-.325a.319.319 0 0 0-.484.032l-.378.483a.418.418 0 0 0 .036.541l1.32 1.266c.143.14.361.125.484-.033l6.272-8.048a.366.366 0 0 0-.064-.512zm-4.1 0l-.478-.372a.365.365 0 0 0-.51.063L4.566 9.879a.32.32 0 0 1-.484.033L1.891 7.769a.366.366 0 0 0-.515.006l-.423.433a.364.364 0 0 0 .006.514l3.258 3.185c.143.14.361.125.484-.033l6.272-8.048a.365.365 0 0 0-.063-.51z" fill="' + color + '"/>'
                + '</svg>';
        }

        // ── Render pesan ─────────────────────────────────────────────────
        function renderMessages(msgs, force) {
            if (!container) return;
            container.innerHTML = '';

            if (msgs.length === 0) {
                container.innerHTML = '<div class="text-center text-gray-400 text-sm py-8">Belum ada pesan dalam sesi ini.</div>';
                return;
            }

            msgs.forEach(function(msg) {
                var isAdmin = msg.sender_type === 'admin';
                var wrapper = document.createElement('div');
                wrapper.className = 'flex ' + (isAdmin ? 'justify-end' : 'justify-start');

                var bubble = document.createElement('div');

                if (msg.attachment_url) {
                    // ── Pesan gambar (WhatsApp-style card) ───────────────
                    bubble.className = 'max-w-[75%] rounded-2xl shadow-sm border p-1 '
                        + (isAdmin
                            ? 'bg-[#d9fdd3] text-gray-900 border-[#c6eabb]/70 rounded-tr-sm'
                            : 'bg-white text-gray-800 border-gray-200 rounded-tl-sm');

                    var imgEl = document.createElement('img');
                    imgEl.src = msg.attachment_url;
                    imgEl.alt = 'Gambar';
                    imgEl.className = 'w-full max-h-72 object-cover rounded-xl cursor-pointer block';
                    imgEl.onclick = function() { window.open(msg.attachment_url, '_blank'); };
                    bubble.appendChild(imgEl);

                    var footer = document.createElement('div');

                    if (msg.message && msg.message.trim()) {
                        footer.className = 'px-3 pt-2 pb-1.5 flex items-end justify-between gap-3';

                        var captionEl = document.createElement('p');
                        captionEl.textContent = msg.message;
                        captionEl.className = 'm-0 text-sm font-normal leading-normal break-words flex-1 '
                            + (isAdmin ? 'text-gray-900' : 'text-gray-800');
                        footer.appendChild(captionEl);

                        var metaRow = document.createElement('div');
                        metaRow.className = 'flex items-center gap-1 shrink-0 ml-auto self-end text-[11px] pb-0.5 '
                            + (isAdmin ? 'text-gray-500' : 'text-gray-400');

                        var tsEl = document.createElement('span');
                        tsEl.textContent = formatTime(msg.created_at);
                        metaRow.appendChild(tsEl);

                        if (isAdmin) {
                            var tickSpan = document.createElement('span');
                            tickSpan.innerHTML = doubleTick(msg.is_read);
                            metaRow.appendChild(tickSpan);
                        }

                        footer.appendChild(metaRow);
                    } else {
                        footer.className = 'px-2.5 pt-1 pb-1 flex items-center justify-end gap-1 text-[11px] '
                            + (isAdmin ? 'text-gray-500' : 'text-gray-400');

                        var tsEl = document.createElement('span');
                        tsEl.textContent = formatTime(msg.created_at);
                        footer.appendChild(tsEl);

                        if (isAdmin) {
                            var tickSpan = document.createElement('span');
                            tickSpan.innerHTML = doubleTick(msg.is_read);
                            footer.appendChild(tickSpan);
                        }
                    }

                    bubble.appendChild(footer);

                } else {
                    // ── Pesan teks (WhatsApp-style bubble) ───────────────
                    bubble.className = 'max-w-[75%] rounded-2xl px-3.5 py-2 shadow-sm border text-sm '
                        + (isAdmin
                            ? 'bg-[#d9fdd3] text-gray-900 border-[#c6eabb]/70 rounded-tr-sm'
                            : 'bg-white text-gray-800 border-gray-200 rounded-tl-sm');

                    if (msg.message) {
                        var p = document.createElement('p');
                        p.className = 'leading-relaxed break-words';
                        p.textContent = msg.message;
                        bubble.appendChild(p);
                    }

                    var metaRow = document.createElement('div');
                    metaRow.className = 'flex items-center justify-end gap-1 mt-1 text-[11px] '
                        + (isAdmin ? 'text-gray-500' : 'text-gray-400');

                    var ts = document.createElement('span');
                    ts.textContent = formatTime(msg.created_at);
                    metaRow.appendChild(ts);

                    if (isAdmin) {
                        var tickSpan = document.createElement('span');
                        tickSpan.innerHTML = doubleTick(msg.is_read);
                        metaRow.appendChild(tickSpan);
                    }

                    bubble.appendChild(metaRow);
                }

                wrapper.appendChild(bubble);
                container.appendChild(wrapper);
            });

            scrollToBottom(force);
        }

        // ── Fetch pesan ───────────────────────────────────────────────────
        function fetchMessages(forceScroll) {
            fetch('/chat/' + TOKEN + '/messages', {
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getCsrfToken() }
            })
            .then(function(res) {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .then(function(data) {
                if (data.success && Array.isArray(data.messages)) {
                    var prevLen = messages.length;
                    var hasNew = (data.messages.length !== prevLen);
                    var readChanged = false;
                    if (!hasNew) {
                        for (var i = 0; i < data.messages.length; i++) {
                            if (messages[i] && data.messages[i].is_read !== messages[i].is_read) {
                                readChanged = true;
                                break;
                            }
                        }
                    }
                    if (hasNew || readChanged || forceScroll) {
                        messages = data.messages;
                        renderMessages(messages, forceScroll || false);
                    }
                }
            })
            .catch(function(e) {
                console.error('[AdminChat] fetchMessages error:', e.message);
            });
        }

        // ── Kirim teks ────────────────────────────────────────────────────
        function sendReply(text) {
            if (!text || !text.trim() || isSending) return;
            isSending = true;
            if (input) input.disabled = true;
            if (submitBtn) submitBtn.disabled = true;

            fetch(REPLY_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: text.trim() })
            })
            .then(function(res) {
                return res.json().then(function(data) {
                    if (!res.ok) {
                        var err = data.message || ('HTTP ' + res.status);
                        if (data.errors) {
                            var details = Object.values(data.errors).flat().join(', ');
                            if (details) err += ' (' + details + ')';
                        }
                        throw new Error(err);
                    }
                    return data;
                });
            })
            .then(function(data) {
                if (data.success) {
                    fetchMessages(true);
                } else {
                    alert('Gagal mengirim balasan: ' + (data.message || 'Terjadi kesalahan'));
                }
            })
            .catch(function(e) {
                console.error('[AdminChat] sendReply error:', e);
                alert('Gagal mengirim balasan: ' + e.message);
            })
            .finally(function() {
                isSending = false;
                if (input) { input.disabled = false; input.focus(); }
                if (submitBtn) submitBtn.disabled = false;
            });
        }

        // ── Kirim gambar + caption ────────────────────────────────────────
        function sendImageWithCaption(file, caption) {
            if (!file || isSending) return;
            isSending = true;
            if (input) input.disabled = true;
            if (submitBtn) submitBtn.disabled = true;

            var fd = new FormData();
            fd.append('image', file);
            var capText = (caption || '').trim();
            if (capText) {
                fd.append('caption', capText);
                fd.append('message', capText);
            }

            fetch(REPLY_URL, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json'
                },
                body: fd
            })
            .then(function(res) {
                return res.json().then(function(data) {
                    if (!res.ok) {
                        var err = data.message || ('HTTP ' + res.status);
                        if (data.errors) {
                            var details = Object.values(data.errors).flat().join(', ');
                            if (details) err += ' (' + details + ')';
                        }
                        throw new Error(err);
                    }
                    return data;
                });
            })
            .then(function(data) {
                if (data.success) {
                    clearImagePreview();
                    fetchMessages(true);
                } else {
                    alert('Gagal mengirim gambar: ' + (data.message || 'Terjadi kesalahan'));
                }
            })
            .catch(function(e) {
                console.error('[AdminChat] sendImage error:', e);
                alert('Gagal mengirim gambar: ' + e.message);
            })
            .finally(function() {
                isSending = false;
                if (input) { input.disabled = false; input.focus(); }
                if (submitBtn) submitBtn.disabled = false;
            });
        }

        function clearImagePreview() {
            selectedImageFile = null;
            var wrap  = document.getElementById('admin-img-preview-wrap');
            var prev  = document.getElementById('admin-img-preview');
            var fi    = document.getElementById('admin-img-input');
            var cap   = document.getElementById('admin-caption-input');
            if (wrap) wrap.classList.add('hidden');
            if (prev) prev.src = '';
            if (fi)   fi.value = '';
            if (cap)  cap.value = '';
        }

        function scrollToBottom(force) {
            if (container) {
                setTimeout(function() {
                    var isNearBottom = (container.scrollHeight - container.scrollTop - container.clientHeight < 120);
                    if (force || isNearBottom) {
                        container.scrollTop = container.scrollHeight;
                    }
                }, 80);
            }
        }

        function formatTime(dateStr) {
            if (!dateStr) return '';
            var d = new Date(dateStr);
            var h = ('0' + d.getHours()).slice(-2);
            var m = ('0' + d.getMinutes()).slice(-2);
            return h + '.' + m;
        }

        function submitChat() {
            if (selectedImageFile) {
                var capInput = document.getElementById('admin-caption-input');
                var cap = (capInput && capInput.value.trim()) ? capInput.value.trim() : (input ? input.value.trim() : '');
                sendImageWithCaption(selectedImageFile, cap);
                return;
            }
            var text = input ? input.value.trim() : '';
            if (!text) return;
            input.value = '';
            sendReply(text);
        }

        // ── Init Admin Chat ────────────────────────────────────────────────
        function initAdminChat() {
            container = document.getElementById('admin-chat-messages');
            form      = document.getElementById('admin-reply-form');
            input     = document.getElementById('admin-reply-input');
            submitBtn = document.getElementById('admin-reply-btn');

            var initialMessages = @json($chat->messages->sortBy('created_at')->values());
            var storageBase     = '{{ asset("storage") }}';
            initialMessages = initialMessages.map(function(m) {
                m.attachment_url = m.attachment_path ? (storageBase + '/' + m.attachment_path) : null;
                return m;
            });
            messages = initialMessages;
            renderMessages(messages, true);

            var imgInput  = document.getElementById('admin-img-input');
            var imgWrap   = document.getElementById('admin-img-preview-wrap');
            var imgPrev   = document.getElementById('admin-img-preview');
            var imgCancel = document.getElementById('admin-img-cancel');

            if (imgInput) {
                imgInput.addEventListener('change', function() {
                    var file = imgInput.files[0];
                    if (!file) return;
                    selectedImageFile = file;
                    imgPrev.src = URL.createObjectURL(file);
                    imgWrap.classList.remove('hidden');
                    var cap = document.getElementById('admin-caption-input');
                    if (cap) cap.focus();
                });
            }
            if (imgCancel) {
                imgCancel.addEventListener('click', clearImagePreview);
            }

            if (form && STATUS === 'open') {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    submitChat();
                });

                var capInput = document.getElementById('admin-caption-input');
                if (capInput) {
                    capInput.addEventListener('keydown', function(e) {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            submitChat();
                        }
                    });
                }
            }

            var closeBtn = document.getElementById('admin-close-session-btn');
            if (closeBtn && STATUS === 'open') {
                closeBtn.addEventListener('click', function() {
                    if (!confirm('Selesaikan sesi chat ini?')) return;
                    closeBtn.disabled = true;
                    fetch(CLOSE_URL, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': getCsrfToken(), 'Accept': 'application/json' }
                    })
                    .then(function(res) {
                        if (res.ok) window.location.href = INDEX_URL;
                        else { alert('Gagal menyelesaikan sesi.'); closeBtn.disabled = false; }
                    })
                    .catch(function() { alert('Terjadi kesalahan jaringan.'); closeBtn.disabled = false; });
                });
            }

            setInterval(fetchMessages, 3000);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAdminChat);
        } else {
            initAdminChat();
        }
    })();
    </script>
    <style>
        #admin-chat-messages {
            scrollbar-width: thin;
            scrollbar-color: rgba(156, 163, 175, 0.6) transparent;
        }
        #admin-chat-messages::-webkit-scrollbar {
            width: 6px;
        }
        #admin-chat-messages::-webkit-scrollbar-track {
            background: transparent;
        }
        #admin-chat-messages::-webkit-scrollbar-thumb {
            background-color: rgba(156, 163, 175, 0.6);
            border-radius: 9999px;
        }
        #admin-chat-messages::-webkit-scrollbar-thumb:hover {
            background-color: rgba(107, 114, 128, 0.9);
        }
    </style>
    @endpush
</x-admin-layout>
