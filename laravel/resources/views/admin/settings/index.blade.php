<x-admin-layout>
    <x-slot name="title">Pengaturan Sistem</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── Kolom Kiri: Foto Profil (Desain Sesuai Gambar ke-2) ────────── --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-7 text-center" x-data="adminAvatarUploader()">
                <h3 class="text-base font-bold text-gray-900 mb-1">Foto Profil</h3>
                <p class="text-xs text-gray-500 mb-4">Ubah atau pasang foto profil akun Anda</p>

                <form action="{{ route('admin.pengaturan.avatar') }}" method="POST" enctype="multipart/form-data" id="admin-avatar-form">
                    @csrf

                    {{-- Avatar Preview Container --}}
                    <div class="relative w-32 h-32 mx-auto mb-6" style="width: 128px; height: 128px; margin-bottom: 24px;">
                        <div class="w-32 h-32 rounded-full overflow-hidden shadow-md ring-4 ring-brand-100 bg-[#235347] flex items-center justify-center mx-auto" style="width: 128px; height: 128px;">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" alt="Preview Foto Profil" class="w-full h-full object-cover block" style="width: 128px; height: 128px; object-fit: cover;">
                            </template>
                            <template x-if="!previewUrl">
                                <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover block" style="width: 128px; height: 128px; object-fit: cover;">
                            </template>
                        </div>
                    </div>

                    <input type="file" id="admin-avatar-input" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden" @change="handleFileChange($event)">

                    @error('avatar')
                        <p class="text-xs text-red-600 mb-3">{{ $message }}</p>
                    @enderror

                    <div class="space-y-2">
                        <button type="button" @click="document.getElementById('admin-avatar-input').click()"
                                class="w-full rounded-xl border-2 border-brand-800 text-brand-800 hover:bg-brand-800 hover:text-white transition-all font-semibold text-xs sm:text-sm py-2.5 px-3 flex items-center justify-center gap-2 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Pilih Gambar
                        </button>

                        <div x-show="hasSelectedFile" style="display:none;" class="pt-1">
                            <button type="submit" class="w-full rounded-xl bg-brand-800 hover:bg-brand-700 text-white transition-all font-semibold text-xs sm:text-sm py-2.5 px-3 flex items-center justify-center gap-2 shadow-md animate-pulse">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Simpan Foto Profil
                            </button>
                        </div>
                    </div>
                </form>

                @if(auth()->user()->avatar)
                <form action="{{ route('admin.pengaturan.avatar.delete') }}" method="POST" class="mt-2" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto profil dan kembali ke avatar default?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-red-500 hover:text-red-700 hover:underline py-1">
                        Hapus Foto Profil
                    </button>
                </form>
                @endif

                <div class="mt-5 pt-4 border-t border-gray-100 text-left">
                    <p class="text-xs text-gray-500 font-medium leading-relaxed space-y-1">
                        <span class="block">• Format: JPG, PNG, atau WEBP</span>
                        <span class="block">• Ukuran maksimum: 2 MB</span>
                        <span class="block">• Gunakan rasio kotak (1:1) untuk hasil optimal</span>
                    </p>
                </div>
            </div>
        </div>

        {{-- ── Kolom Kanan: Pengaturan Web Utama ─────────────────────────── --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="font-bold text-gray-900 text-lg">Informasi Web Utama</h3>
                    <p class="text-sm text-gray-500 mt-1">Pengaturan ini akan ditampilkan di berbagai halaman web.</p>
                </div>

                <form action="{{ route('admin.pengaturan.update') }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="site_name" class="form-label">Nama Website <span class="text-red-500">*</span></label>
                        <input type="text" id="site_name" name="site_name" value="{{ $settings['site_name'] ?? 'Apotek Kinanthi' }}" required class="form-input">
                    </div>

                    <div>
                        <label for="site_description" class="form-label">Deskripsi Singkat (SEO) <span class="text-red-500">*</span></label>
                        <textarea id="site_description" name="site_description" rows="2" required class="form-input">{{ $settings['site_description'] ?? 'Pusat layanan kesehatan dan apotek terlengkap.' }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="contact_phone" class="form-label">Nomor WhatsApp/Telepon <span class="text-red-500">*</span></label>
                            <input type="text" id="contact_phone" name="contact_phone" value="{{ $settings['contact_phone'] ?? '+62 812-3456-7890' }}" required class="form-input">
                        </div>
                        <div>
                            <label for="contact_email" class="form-label">Email Kontak <span class="text-red-500">*</span></label>
                            <input type="email" id="contact_email" name="contact_email" value="{{ $settings['contact_email'] ?? 'info@apotekkinanthi.com' }}" required class="form-input">
                        </div>
                    </div>

                    <div>
                        <label for="contact_address" class="form-label">Alamat Lengkap <span class="text-red-500">*</span></label>
                        <textarea id="contact_address" name="contact_address" rows="3" required class="form-input">{{ $settings['contact_address'] ?? 'Jl. Kesehatan No. 123, Yogyakarta' }}</textarea>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-gray-100">
                        <button type="submit" class="btn-brand">Simpan Pengaturan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function adminAvatarUploader() {
            return {
                previewUrl: null,
                hasSelectedFile: false,
                handleFileChange(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.previewUrl = URL.createObjectURL(file);
                        this.hasSelectedFile = true;
                    }
                }
            };
        }
    </script>
    @endpush
</x-admin-layout>
