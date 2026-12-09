@props([
    'title' => 'Akun Saya',
    'activeTab' => 'profile',
    'totalChats' => 0,
    'totalConsultations' => 0
])

@php
    $user = auth()->user();
@endphp

<x-app-layout :title="$title">
    <div class="bg-gradient-to-b from-brand-50/60 to-gray-50 min-h-screen py-8 sm:py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Breadcrumb --}}
            <nav class="flex text-sm text-gray-500 gap-2 items-center">
                <a href="{{ route('home') }}" class="hover:text-brand-800 transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Beranda
                </a>
                <span>/</span>
                <span class="text-gray-400">Akun Saya</span>
                <span>/</span>
                <span class="text-brand-800 font-semibold">{{ $title }}</span>
            </nav>

            {{-- Profile Header Card --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100/80 p-6 sm:p-8 relative overflow-hidden">
                {{-- Decorative background gradient --}}
                <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-bl from-brand-100/40 via-emerald-50/20 to-transparent rounded-full -mr-20 -mt-20 pointer-events-none"></div>

                <div class="relative flex flex-col sm:flex-row items-center sm:items-start gap-6">
                    {{-- Avatar --}}
                    <div class="relative shrink-0">
                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="w-24 h-24 sm:w-28 sm:h-28 rounded-full object-cover ring-4 ring-brand-100 shadow-md">
                    </div>

                    {{-- User Details --}}
                    <div class="text-center sm:text-left flex-1">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 mb-1">
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">{{ $user->name }}</h1>
                            <span class="inline-flex items-center gap-1 px-3 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 self-center sm:self-auto">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                Pelanggan Apotek Kinanthi
                            </span>
                        </div>

                        <div class="flex flex-wrap justify-center sm:justify-start items-center gap-y-1 gap-x-4 text-sm text-gray-600 mt-2">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>{{ $user->email }}</span>
                            </div>
                            @if($user->phone)
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>{{ $user->phone }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Navigation Tabs --}}
                <div class="mt-8 pt-4 border-t border-gray-100">
                    <div class="flex items-center gap-2 sm:gap-3 overflow-x-auto no-scrollbar pb-1">
                        {{-- Tab 1: Profil Saya --}}
                        <a href="{{ route('account.profile') }}"
                           class="flex items-center gap-2 px-5 py-3 rounded-2xl text-sm font-semibold transition-all whitespace-nowrap {{ $activeTab === 'profile' ? 'bg-brand-800 text-white shadow-md shadow-brand-900/20' : 'bg-gray-50 text-gray-700 hover:bg-gray-100 hover:text-brand-800' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span>Profil Saya</span>
                        </a>

                        {{-- Tab 2: Riwayat Chat --}}
                        <a href="{{ route('account.chat-history') }}"
                           class="flex items-center gap-2 px-5 py-3 rounded-2xl text-sm font-semibold transition-all whitespace-nowrap {{ $activeTab === 'chat' ? 'bg-brand-800 text-white shadow-md shadow-brand-900/20' : 'bg-gray-50 text-gray-700 hover:bg-gray-100 hover:text-brand-800' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                            <span>Riwayat Chat</span>
                            @if(isset($totalChats) && $totalChats > 0)
                                <span class="px-2 py-0.5 text-xs rounded-full {{ $activeTab === 'chat' ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-800' }}">{{ $totalChats }}</span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>

            {{-- Main Tab Body --}}
            <div class="space-y-6">
                {{ $slot }}
            </div>

        </div>
    </div>
</x-app-layout>
