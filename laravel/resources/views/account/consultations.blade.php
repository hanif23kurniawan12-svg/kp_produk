<x-account-layout title="Konsultasi Resep" activeTab="consultation" :totalChats="$totalChats" :totalConsultations="$totalConsultations">
    <div x-data="userConsultations()" class="space-y-6">

        {{-- Top Info & Action Bar --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Konsultasi Resep & Obat</h2>
                <p class="text-xs text-gray-500">Ajukan foto resep dokter atau jadwalkan konsultasi khusus bersama Apoteker kami</p>
            </div>
            <button @click="openCreateModal = true" class="btn-brand py-2.5 px-5 rounded-2xl text-xs font-semibold shrink-0 shadow-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Ajukan Konsultasi Baru
            </button>
        </div>

        {{-- Consultations List --}}
        @if($consultations->count() > 0)
            <div class="grid grid-cols-1 gap-5">
                @foreach($consultations as $item)
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-all">
                    <div class="flex flex-col lg:flex-row items-start justify-between gap-6">

                        {{-- Left Details --}}
                        <div class="flex flex-col sm:flex-row gap-5 flex-1">
                            {{-- Prescription Thumbnail --}}
                            @if($item->prescription_image)
                                <div class="relative group shrink-0 w-28 h-28 rounded-2xl overflow-hidden border border-gray-100 shadow-sm bg-gray-50 cursor-pointer"
                                     @click="previewImage('{{ $item->prescriptionUrl() }}')">
                                    <img src="{{ $item->prescriptionUrl() }}" alt="Resep Dokter" class="w-full h-full object-cover group-hover:scale-105 transition-all">
                                    <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                    </div>
                                    <span class="absolute bottom-1 left-1 right-1 bg-black/60 backdrop-blur-xs text-[10px] text-white text-center py-0.5 rounded">Resep</span>
                                </div>
                            @else
                                <div class="w-28 h-28 rounded-2xl bg-emerald-50 border border-emerald-100 text-brand-800 flex flex-col items-center justify-center p-3 text-center shrink-0">
                                    <svg class="w-8 h-8 mb-1 text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span class="text-[10px] font-semibold text-gray-600">Konsultasi Terjadwal</span>
                                </div>
                            @endif

                            {{-- Info Content --}}
                            <div class="space-y-2 flex-1">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="font-bold text-gray-900 text-base">Konsultasi #{{ $item->id }}</span>
                                    
                                    @if($item->status === 'menunggu')
                                        <span class="inline-flex items-center gap-1 px-3 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif($item->status === 'diproses')
                                        <span class="inline-flex items-center gap-1 px-3 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-ping"></span>
                                            Sedang Diproses Apoteker
                                        </span>
                                    @elseif($item->status === 'selesai')
                                        <span class="inline-flex items-center gap-1 px-3 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Selesai
                                        </span>
                                    @endif
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-gray-500 pt-1">
                                    <div>
                                        <span class="font-semibold text-gray-700">Tanggal Pengajuan:</span>
                                        {{ $item->created_at->translatedFormat('d F Y, H:i') }}
                                    </div>
                                    @if($item->schedule)
                                    <div>
                                        <span class="font-semibold text-gray-700">Jadwal yang Diminta:</span>
                                        <span class="text-brand-800 font-bold">{{ $item->schedule->translatedFormat('d F Y, H:i') }}</span>
                                    </div>
                                    @endif
                                </div>

                                {{-- Admin Notes / Pharmacist Feedback --}}
                                @if($item->notes)
                                <div class="bg-gray-50/90 border border-gray-100 rounded-2xl p-3.5 text-xs text-gray-700 mt-2">
                                    <div class="flex items-center gap-1.5 font-bold text-gray-900 mb-1">
                                        <svg class="w-4 h-4 text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                                        Catatan & Rekomendasi Apoteker:
                                    </div>
                                    <p class="leading-relaxed whitespace-pre-line">{{ $item->notes }}</p>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Action Cancel (if still waiting) --}}
                        @if($item->status === 'menunggu')
                        <div class="shrink-0 self-end lg:self-start">
                            <form action="{{ route('account.consultations.cancel', $item->id) }}" method="POST" onsubmit="return confirm('Batalkan pengajuan konsultasi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:text-red-700 hover:bg-red-50 px-3 py-1.5 rounded-xl border border-red-200 transition-colors">
                                    Batalkan Pengajuan
                                </button>
                            </form>
                        </div>
                        @endif

                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $consultations->links() }}
            </div>
        @else
            {{-- Empty State --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-16 h-16 bg-brand-50 text-brand-700 rounded-3xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Pengajuan Konsultasi</h3>
                <p class="text-sm text-gray-500 max-w-md mx-auto mb-6">Punya resep dokter atau butuh anjuran dosis obat? Unggah resep Anda atau jadwalkan konsultasi bersama apoteker kami sekarang.</p>
                <button @click="openCreateModal = true" class="btn-brand py-2.5 px-6 rounded-2xl text-sm font-semibold shadow-md">
                    Ajukan Konsultasi Sekarang
                </button>
            </div>
        @endif

        {{-- Modal Create Consultation --}}
        <div x-show="openCreateModal" style="display:none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <div x-show="openCreateModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="openCreateModal = false" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>

                <div x-show="openCreateModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                    
                    <div class="bg-brand-800 text-white px-6 py-4 flex justify-between items-center">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </div>
                            <h3 class="text-base font-bold">Ajukan Konsultasi / Resep Baru</h3>
                        </div>
                        <button @click="openCreateModal = false" class="text-brand-200 hover:text-white p-1 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form action="{{ route('account.consultations.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                        @csrf

                        {{-- Upload Resep Image --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Foto Resep Dokter (Opsional)</label>
                            <div class="border-2 border-dashed border-gray-200 rounded-2xl p-4 text-center hover:border-brand-500 transition-colors bg-gray-50/50">
                                <input type="file" name="prescription_image" id="prescription_image" accept="image/*" class="hidden" @change="handlePrescriptionFile($event)">
                                <label for="prescription_image" class="cursor-pointer block">
                                    <template x-if="prescriptionPreview">
                                        <img :src="prescriptionPreview" alt="Preview Resep" class="w-full h-40 object-cover rounded-xl mb-2 mx-auto">
                                    </template>
                                    <template x-if="!prescriptionPreview">
                                        <div class="py-4">
                                            <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            <span class="text-xs font-semibold text-brand-800">Klik untuk upload foto resep</span>
                                            <p class="text-[11px] text-gray-400 mt-0.5">JPG, PNG, WEBP (Maks 4MB)</p>
                                        </div>
                                    </template>
                                </label>
                            </div>
                        </div>

                        {{-- Jadwal Konsultasi --}}
                        <div>
                            <label for="schedule" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Pilih Jadwal Konsultasi (Opsional)</label>
                            <input type="datetime-local" id="schedule" name="schedule"
                                   class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-600 transition-all">
                            <p class="text-[11px] text-gray-400 mt-1">Kosongkan bila hanya ingin verifikasi resep dokter.</p>
                        </div>

                        {{-- Catatan / Keluhan --}}
                        <div>
                            <label for="notes" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Keluhan atau Catatan Tambahan</label>
                            <textarea id="notes" name="notes" rows="3" placeholder="Jelaskan keluhan, alergi obat, atau pertanyaan Anda..."
                                      class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-600 transition-all"></textarea>
                        </div>

                        <div class="pt-3 flex justify-end gap-3 border-t border-gray-100">
                            <button type="button" @click="openCreateModal = false" class="btn-brand-outline text-xs py-2.5 px-4 rounded-xl">
                                Batal
                            </button>
                            <button type="submit" class="btn-brand text-xs py-2.5 px-5 rounded-xl shadow-sm">
                                Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Modal Image Zoom --}}
        <div x-show="zoomImageUrl" style="display:none;" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 text-center">
                <div @click="zoomImageUrl = null" class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity"></div>
                <div class="relative inline-block max-w-2xl w-full p-2">
                    <button @click="zoomImageUrl = null" class="absolute -top-10 right-0 text-white hover:text-gray-300 p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    <img :src="zoomImageUrl" alt="Resep Zoom" class="w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl bg-white p-2">
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function userConsultations() {
            return {
                openCreateModal: false,
                prescriptionPreview: null,
                zoomImageUrl: null,
                handlePrescriptionFile(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.prescriptionPreview = URL.createObjectURL(file);
                    }
                },
                previewImage(url) {
                    this.zoomImageUrl = url;
                }
            };
        }
    </script>
    @endpush
</x-account-layout>
