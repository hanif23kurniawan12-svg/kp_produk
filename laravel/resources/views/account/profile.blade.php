<x-account-layout title="Profil Saya" activeTab="profile" :totalChats="$totalChats" :totalConsultations="$totalConsultations">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left Column: Avatar & Quick Info --}}
        <div class="lg:col-span-1 space-y-6">
            {{-- Foto Profil Card --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-7 text-center">
                <h2 class="text-base font-bold text-gray-900 mb-1">Foto Profil</h2>
                <p class="text-xs text-gray-500 mb-4">Ubah atau pasang foto profil akun Anda</p>

                <form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data" id="avatar-form" x-data="avatarUploader()">
                    @csrf
                    <input type="hidden" name="name" value="{{ $user->name }}">
                    <input type="hidden" name="email" value="{{ $user->email }}">
                    <input type="hidden" name="phone" value="{{ $user->phone }}">

                    {{-- Avatar Preview Container --}}
                    <div class="relative w-32 h-32 mx-auto mb-6" style="width: 128px; height: 128px; margin-bottom: 24px;">
                        <div class="w-32 h-32 rounded-full overflow-hidden shadow-md ring-4 ring-brand-100 bg-[#235347] flex items-center justify-center mx-auto" style="width: 128px; height: 128px;">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" alt="Preview Foto Profil" class="w-full h-full object-cover block" style="width: 128px; height: 128px; object-fit: cover;">
                            </template>
                            <template x-if="!previewUrl">
                                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="w-full h-full object-cover block" style="width: 128px; height: 128px; object-fit: cover;">
                            </template>
                        </div>
                    </div>

                    <input type="file" id="avatar-input" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden" @change="handleFileChange($event)">

                    @error('avatar')
                        <p class="text-xs text-red-600 mb-3">{{ $message }}</p>
                    @enderror

                    <div class="space-y-2">
                        <button type="button" @click="document.getElementById('avatar-input').click()" class="w-full btn-brand-outline text-xs py-2 px-3 justify-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Pilih Gambar
                        </button>

                        <div x-show="hasSelectedFile" style="display:none;" class="pt-2">
                            <button type="submit" class="w-full btn-brand text-xs py-2 px-3 justify-center shadow-md animate-pulse">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Simpan Foto Profil
                            </button>
                        </div>
                    </div>
                </form>

                @if($user->avatar)
                <form action="{{ route('account.avatar.delete') }}" method="POST" class="mt-2" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto profil kustom dan kembali ke avatar default?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-red-500 hover:text-red-700 hover:underline py-1">
                        Hapus Foto Profil
                    </button>
                </form>
                @endif

                <div class="mt-5 pt-4 border-t border-gray-100 text-left">
                    <p class="text-[11px] text-gray-500 font-medium leading-relaxed">
                        • Format: JPG, PNG, atau WEBP<br>
                        • Ukuran maksimum: 2 MB<br>
                        • Gunakan rasio kotak (1:1) untuk hasil optimal
                    </p>
                </div>
            </div>
        </div>

        {{-- Right Column: Information & Password Forms --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Form Informasi Pribadi --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-8">
                <div class="flex items-center gap-3 pb-4 mb-6 border-b border-gray-100">
                    <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-800 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Informasi Pribadi</h2>
                        <p class="text-xs text-gray-500">Perbarui nama, email, dan nomor kontak aktif Anda</p>
                    </div>
                </div>

                <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-600 transition-all">
                        @error('name')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="email" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-600 transition-all">
                            @error('email')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Nomor HP / WhatsApp</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 08123456789"
                                   class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-600 transition-all">
                            @error('phone')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="btn-brand py-2.5 px-6 rounded-xl font-semibold text-sm shadow-sm">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Form Keamanan & Ganti Kata Sandi --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-8">
                <div class="flex items-center gap-3 pb-4 mb-6 border-b border-gray-100">
                    <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Keamanan Akun</h2>
                        <p class="text-xs text-gray-500">Perbarui kata sandi untuk mengamankan akun Apotek Kinanthi Anda</p>
                    </div>
                </div>

                <form action="{{ route('account.password.update') }}" method="POST" class="space-y-5" x-data="{ showCurrent: false, showNew: false, showConfirm: false }">
                    @csrf

                    <div>
                        <label for="current_password" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Kata Sandi Saat Ini <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input :type="showCurrent ? 'text' : 'password'" id="current_password" name="current_password" required
                                   class="w-full rounded-xl border border-gray-200 px-4 py-2.5 pr-11 text-sm text-gray-800 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-600 transition-all"
                                   placeholder="••••••••">
                            <button type="button" @click="showCurrent = !showCurrent" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-brand-800 transition-colors focus:outline-none" title="Lihat/Sembunyikan Kata Sandi">
                                <svg x-show="!showCurrent" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showCurrent" style="display:none;" class="w-5 h-5 text-brand-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                            </button>
                        </div>
                        @if($errors->updatePassword->has('current_password'))
                            <p class="text-xs text-red-600 mt-1">{{ $errors->updatePassword->first('current_password') }}</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="new_password" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Kata Sandi Baru <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input :type="showNew ? 'text' : 'password'" id="new_password" name="password" required
                                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 pr-11 text-sm text-gray-800 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-600 transition-all"
                                       placeholder="Minimal 8 karakter">
                                <button type="button" @click="showNew = !showNew" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-brand-800 transition-colors focus:outline-none" title="Lihat/Sembunyikan Kata Sandi">
                                    <svg x-show="!showNew" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showNew" style="display:none;" class="w-5 h-5 text-brand-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                </button>
                            </div>
                            @if($errors->updatePassword->has('password'))
                                <p class="text-xs text-red-600 mt-1">{{ $errors->updatePassword->first('password') }}</p>
                            @endif
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Konfirmasi Kata Sandi Baru <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input :type="showConfirm ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" required
                                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 pr-11 text-sm text-gray-800 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-600 transition-all"
                                       placeholder="Ulangi kata sandi baru">
                                <button type="button" @click="showConfirm = !showConfirm" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-brand-800 transition-colors focus:outline-none" title="Lihat/Sembunyikan Kata Sandi">
                                    <svg x-show="!showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showConfirm" style="display:none;" class="w-5 h-5 text-brand-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="btn-brand py-2.5 px-6 rounded-xl font-semibold text-sm shadow-sm flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Simpan Kata Sandi
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        function avatarUploader() {
            return {
                previewUrl: null,
                hasSelectedFile: false,
                handleFileChange(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.previewUrl = URL.createObjectURL(file);
                        this.hasSelectedFile = true;
                    }
                },
                handleQuickUpload(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const avatarInput = document.getElementById('avatar-input');
                        // Copy dataTransfer files to avatar-input
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(file);
                        avatarInput.files = dataTransfer.files;
                        this.previewUrl = URL.createObjectURL(file);
                        this.hasSelectedFile = true;
                        // Auto submit form for quick upload
                        document.getElementById('avatar-form').submit();
                    }
                }
            };
        }
    </script>
    @endpush
</x-account-layout>
