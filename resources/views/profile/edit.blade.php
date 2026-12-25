@extends('layouts.app')

@section('title', 'Profil Member | RISE Community')

@section('content')
@php
    $displayName = $user->nama ?? $user->name ?? $user->email;
    $userInitials = collect(preg_split('/\s+/', trim((string) $displayName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $isAdmin = ($user->role ?? 'user') === 'admin';
    $roleLabel = $isAdmin ? 'Admin RISE' : 'Anggota RISE';
    $photoUrl = filled($user->photo) ? Storage::url($user->photo) : null;

    if ($errors->getBag('passwordUpdate')->any()) {
        $activeTab = 'keamanan';
    }

    $navItems = [
        ['key' => 'profil', 'label' => 'Profil & Akun', 'icon' => 'user', 'count' => null],
        ['key' => 'kegiatan', 'label' => 'Kegiatan & Tiket Saya', 'icon' => 'calendar-check', 'count' => $stats['activities_count']],
        ['key' => 'sertifikat', 'label' => 'E-Sertifikat Resmi', 'icon' => 'award', 'count' => $stats['certificates_count']],
        ['key' => 'naskah', 'label' => 'Naskah & Artikel', 'icon' => 'file-text', 'count' => $stats['news_count']],
        ['key' => 'oprec', 'label' => 'Status Oprec & Medpart', 'icon' => 'clipboard-list', 'count' => $stats['medpart_count']],
        ['key' => 'keamanan', 'label' => 'Keamanan & Sandi', 'icon' => 'key-round', 'count' => null],
    ];

    $activeNavItem = collect($navItems)->firstWhere('key', $activeTab) ?? $navItems[0];
@endphp

<div class="rise-org-canvas min-h-screen py-6 sm:py-10">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

        {{-- Top Utility Bar --}}
        <div class="mb-6 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}"
               data-no-swup
               data-auth-nav
               class="inline-flex items-center gap-2.5 text-sm font-bold text-[#0B2559] transition-colors hover:text-[#003EC3]">
                <img src="{{ Storage::url('rise-community/logo/rise-logo.png') }}"
                     alt="RISE Community"
                     class="h-8 w-8 object-contain">
                <span class="font-heading tracking-tight">RISE Community</span>
            </a>

            <a href="{{ route('home') }}"
               data-no-swup
               data-auth-nav
               class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-[#101828] shadow-xs transition-all hover:border-[#0B2559]/30 hover:bg-[#F5F8FC]">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5 text-[#0B2559]" aria-hidden="true"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        {{-- 2. HEADER PROFIL (Modern RISE Navy + Crisp White Layered Card, Terpisah dari Sidebar) --}}
        <header class="mb-6 overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-[0_12px_36px_-12px_rgba(11,37,89,0.14)]">
            {{-- Top Navy Signature Band --}}
            <div class="relative bg-[#0B2559] px-6 py-6 sm:px-8 sm:py-7">
                <div class="pointer-events-none absolute inset-0 opacity-15"
                     style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
                <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                        <img id="header-photo-img"
                             src="{{ $photoUrl ?? '' }}"
                             alt="{{ $displayName }}"
                             class="{{ $photoUrl ? '' : 'hidden' }} h-20 w-20 shrink-0 rounded-full object-cover shadow-[0_12px_28px_-6px_rgba(0,0,0,0.45)] transition-all duration-300">
                        <div id="header-photo-fallback"
                             class="{{ $photoUrl ? 'hidden' : 'flex' }} h-20 w-20 shrink-0 items-center justify-center rounded-full bg-[#FED804] text-2xl font-extrabold text-[#101828] shadow-[0_12px_28px_-6px_rgba(0,0,0,0.45)] transition-all duration-300">
                            {{ $userInitials !== '' ? $userInitials : 'U' }}
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h1 id="header-display-name" class="truncate text-xl font-extrabold tracking-tight text-white sm:text-2xl">
                                    {{ $displayName }}
                                </h1>
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-0.5 text-xs font-bold {{ $isAdmin ? 'bg-[#FED804] text-[#101828]' : 'border border-white/25 bg-white/10 text-white backdrop-blur-xs' }}">
                                    <i data-lucide="{{ $isAdmin ? 'shield-check' : 'badge-check' }}" class="h-3.5 w-3.5 text-[#FED804]" aria-hidden="true"></i>
                                    <span>{{ $roleLabel }}</span>
                                </span>
                                @if($memberRecord)
                                    <span class="inline-flex items-center rounded-full border border-[#FED804]/40 bg-[#FED804]/15 px-3 py-0.5 text-xs font-semibold text-[#FED804]">
                                        {{ $memberRecord->divisi }}@if(filled($memberRecord->jabatan)) · {{ $memberRecord->jabatan }}@endif
                                    </span>
                                @endif
                            </div>

                            <div class="mt-2.5 flex flex-wrap items-center gap-2.5 text-xs font-medium text-slate-200">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-xs">
                                    <i data-lucide="mail" class="h-3.5 w-3.5 text-[#FED804]" aria-hidden="true"></i>
                                    <span id="header-email-text" class="truncate">{{ $user->email }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-xs">
                                    <i data-lucide="phone" class="h-3.5 w-3.5 text-[#FED804]" aria-hidden="true"></i>
                                    <span id="header-phone-text">{{ filled($user->no_hp) ? $user->no_hp : 'WhatsApp belum diisi' }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('programs.index') }}"
                           data-no-swup
                           data-auth-nav
                           class="rise-holo-ghost inline-flex items-center justify-center gap-2 rounded-full border border-white/40 bg-white/10 px-5 py-2.5 text-xs font-bold text-white backdrop-blur-xs transition hover:border-white/75 sm:text-sm">
                            <i data-lucide="compass" class="relative z-10 h-4 w-4 text-[#FED804]" aria-hidden="true"></i>
                            <span class="relative z-10">Jelajahi Kegiatan</span>
                        </a>
                    </div>
                </div>
            </div>

            <div id="header-bio-bar" class="{{ filled($user->bio) ? '' : 'hidden' }} border-t border-slate-100 bg-[#F5F8FC]/70 px-6 py-3.5 sm:px-8">
                <p class="text-xs leading-relaxed text-slate-600 sm:text-sm">
                    <span class="font-bold text-[#0B2559]">Tentang saya:</span>
                    <span id="header-bio-text">{{ $user->bio }}</span>
                </p>
            </div>
        </header>

        {{-- 5. RINGKASAN AKTIVITAS (Di Pertengahan antara Header & Menu/Konten, Tema Hologram Tanpa Hover) --}}
        @php
            $activityCards = [
                ['value' => $stats['activities_count'], 'label' => 'Kegiatan Diikuti', 'icon' => 'calendar-check'],
                ['value' => $stats['certificates_count'], 'label' => 'E-Sertifikat Resmi', 'icon' => 'award'],
                ['value' => $stats['news_count'], 'label' => 'Naskah & Berita', 'icon' => 'file-text'],
                ['value' => $stats['medpart_count'], 'label' => 'Media Partner / Oprec', 'icon' => 'megaphone'],
            ];
        @endphp
        <section aria-labelledby="activity-summary-heading" class="mb-7">
            <h2 id="activity-summary-heading" class="sr-only">Ringkasan Aktivitas</h2>
            <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                @foreach($activityCards as $card)
                    <div class="rise-holo-stat relative flex items-center justify-between overflow-hidden rounded-2xl bg-[#FED804] px-4 py-4 sm:px-5 sm:py-5">
                        <span class="pointer-events-none absolute -top-5 -right-5 h-20 w-20 rounded-full bg-white/25" aria-hidden="true"></span>
                        <span class="pointer-events-none absolute -bottom-5 -left-4 h-16 w-16 rounded-full bg-[#101828]/5" aria-hidden="true"></span>

                        <div class="relative z-10 min-w-0 pr-2">
                            <p class="text-2xl font-extrabold leading-none tracking-tight text-[#101828] sm:text-3xl">
                                {{ $card['value'] }}
                            </p>
                            <p class="mt-1.5 truncate text-[11px] font-bold text-[#101828]/80 sm:text-xs">
                                {{ $card['label'] }}
                            </p>
                        </div>

                        <span class="relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#101828]/10 text-[#101828]">
                            <i data-lucide="{{ $card['icon'] }}" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 2-COLUMN BODY: Floating Sticky Sidebar (Left) & Konten Utama (Right) --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-[288px_minmax(0,1fr)] lg:items-start">

            {{-- LEFT COLUMN: 3. Sidebar Navigasi (Melayang & Sticky saat Scroll) --}}
            <aside class="lg:sticky lg:top-6">

                {{-- Mobile Navigation Selector (< lg) --}}
                <div class="lg:hidden">
                    <div class="relative">
                        <button type="button"
                                id="mobile-profile-nav-toggle"
                                aria-expanded="false"
                                class="flex w-full cursor-pointer items-center justify-between rounded-2xl border border-slate-200/80 bg-white px-4 py-3.5 text-left text-sm font-bold text-[#101828] shadow-sm">
                            <span class="flex items-center gap-2.5">
                                <i data-lucide="{{ $activeNavItem['icon'] }}" class="h-4 w-4 text-[#003EC3]" aria-hidden="true"></i>
                                <span id="mobile-profile-nav-label">{{ $activeNavItem['label'] }}</span>
                            </span>
                            <i data-lucide="chevron-down" class="h-4 w-4 text-slate-500 transition-transform duration-200" id="mobile-profile-nav-chevron" aria-hidden="true"></i>
                        </button>

                        <nav id="mobile-profile-nav-drawer"
                             aria-label="Navigasi Profil Mobile"
                             class="mt-2 hidden rounded-2xl border border-slate-200/80 bg-white p-2 shadow-lg">
                            @foreach($navItems as $item)
                                @php $isActive = $activeTab === $item['key']; @endphp
                                <button type="button"
                                        data-profile-tab="{{ $item['key'] }}"
                                        data-tab-label="{{ $item['label'] }}"
                                        class="profile-nav-btn flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-sm font-semibold transition-colors duration-150 {{ $isActive ? 'bg-[#0B2559] text-white' : 'text-slate-700 hover:bg-[#F5F8FC] hover:text-[#0B2559]' }}">
                                    <span class="flex min-w-0 items-center gap-3">
                                        <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 shrink-0 {{ $isActive ? 'text-[#FED804]' : 'text-slate-400' }}" aria-hidden="true"></i>
                                        <span class="truncate">{{ $item['label'] }}</span>
                                    </span>
                                    @if(! is_null($item['count']))
                                        <span class="profile-nav-badge inline-flex min-w-[24px] shrink-0 items-center justify-center rounded-full px-2 py-0.5 text-[11px] font-bold {{ $isActive ? 'bg-[#FED804] text-[#101828]' : 'bg-slate-100 text-slate-700' }}">
                                            {{ $item['count'] }}
                                        </span>
                                    @endif
                                </button>
                            @endforeach

                            <div class="my-1.5 h-px bg-slate-100"></div>

                            <button type="button"
                                    data-logout-trigger
                                    class="flex w-full cursor-pointer items-center gap-3 rounded-xl px-3.5 py-2.5 text-left text-sm font-semibold text-rose-600 transition-colors hover:bg-rose-50">
                                <i data-lucide="log-out" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                                <span>Keluar</span>
                            </button>
                        </nav>
                    </div>
                </div>

                {{-- Desktop Sidebar Navigasi (lg+, Floating & Sticky) --}}
                <nav aria-label="Menu Profil Member"
                     class="hidden rounded-2xl border border-slate-200/90 bg-white/95 p-2.5 shadow-[0_18px_40px_-12px_rgba(11,37,89,0.18)] backdrop-blur-md lg:block">
                    <div class="px-3 pt-1.5 pb-2">
                        <p class="text-[11px] font-extrabold tracking-wider text-slate-400 uppercase">Menu Member</p>
                    </div>
                    <ul class="space-y-1">
                        @foreach($navItems as $item)
                            @php $isActive = $activeTab === $item['key']; @endphp
                            <li>
                                <button type="button"
                                        data-profile-tab="{{ $item['key'] }}"
                                        data-tab-label="{{ $item['label'] }}"
                                        class="profile-nav-btn flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-[13px] font-semibold transition-all duration-150 {{ $isActive ? 'bg-[#0B2559] text-white shadow-xs' : 'text-slate-700 hover:bg-[#F5F8FC] hover:text-[#0B2559]' }}">
                                    <span class="flex min-w-0 items-center gap-3">
                                        <i data-lucide="{{ $item['icon'] }}" class="h-4 w-4 shrink-0 {{ $isActive ? 'text-[#FED804]' : 'text-slate-400' }}" aria-hidden="true"></i>
                                        <span class="truncate">{{ $item['label'] }}</span>
                                    </span>
                                    @if(! is_null($item['count']))
                                        <span class="profile-nav-badge inline-flex min-w-[24px] shrink-0 items-center justify-center rounded-full px-2 py-0.5 text-[11px] font-bold {{ $isActive ? 'bg-[#FED804] text-[#101828]' : 'bg-slate-100 text-slate-700' }}">
                                            {{ $item['count'] }}
                                        </span>
                                    @endif
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="my-2 h-px bg-slate-100"></div>

                    <button type="button"
                            data-logout-trigger
                            class="flex w-full cursor-pointer items-center gap-3 rounded-xl px-3.5 py-2.5 text-left text-[13px] font-semibold text-rose-600 transition-colors hover:bg-rose-50">
                        <i data-lucide="log-out" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </nav>
            </aside>

            {{-- RIGHT COLUMN: 4. Konten Utama --}}
            <div class="min-w-0 space-y-6">

                {{-- TAB 1: PROFIL & AKUN --}}
                <div data-profile-panel="profil" class="space-y-6 {{ $activeTab === 'profil' ? '' : 'hidden' }}">
                    <div id="profile-ajax-errors" class="{{ $errors->any() ? '' : 'hidden' }} rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                        <div class="flex items-center gap-2 font-bold">
                            <i data-lucide="alert-circle" class="h-4 w-4 text-rose-600" aria-hidden="true"></i>
                            <span>Periksa kembali data profil Anda:</span>
                        </div>
                        <ul id="profile-ajax-error-list" class="mt-2 list-disc space-y-1 pl-5 text-xs font-medium text-rose-700">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Informasi Profil --}}
                    <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-[0_8px_24px_-12px_rgba(11,37,89,0.08)] sm:p-8">
                        <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
                            <div>
                                <h2 class="text-lg font-extrabold text-[#101828]">Informasi Profil</h2>
                                <p class="mt-1 text-xs text-slate-500">Perbarui foto profil, identitas akun, nomor WhatsApp, dan biodata singkat Anda.</p>
                            </div>
                            <span class="hidden rounded-full bg-[#F5F8FC] px-3 py-1 text-[11px] font-bold text-[#0B2559] sm:inline-block">
                                Data Akun
                            </span>
                        </div>

                        <form id="profile-update-form" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-6">
                            @csrf
                            @method('PUT')

                            {{-- Foto Profil --}}
                            <div class="flex flex-col gap-4 rounded-2xl border border-slate-200/80 bg-[#F5F8FC] p-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex items-center gap-4">
                                    <img id="profile-photo-preview"
                                         src="{{ $photoUrl ?? '' }}"
                                         alt="{{ $displayName }}"
                                         class="{{ $photoUrl ? '' : 'hidden' }} h-16 w-16 shrink-0 rounded-full object-cover shadow-[0_10px_24px_-6px_rgba(11,37,89,0.25)] transition-all duration-300">
                                    <div id="profile-photo-fallback"
                                         class="{{ $photoUrl ? 'hidden' : 'flex' }} h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#FED804] text-lg font-extrabold text-[#101828] shadow-[0_10px_24px_-6px_rgba(11,37,89,0.25)] transition-all duration-300">
                                        {{ $userInitials !== '' ? $userInitials : 'U' }}
                                    </div>

                                    <div>
                                        <p class="text-sm font-bold text-[#101828]">Foto Profil</p>
                                        <p class="mt-0.5 text-xs text-slate-500">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <button type="button"
                                            id="remove-photo-btn"
                                            data-remove-photo-trigger
                                            class="{{ $photoUrl ? 'inline-flex' : 'hidden' }} cursor-pointer items-center justify-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-bold text-rose-600 transition-colors hover:bg-rose-100">
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        <span>Hapus Foto</span>
                                    </button>

                                    <label class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-[#101828] shadow-xs transition-colors hover:border-[#0B2559] hover:bg-slate-50">
                                        <i data-lucide="upload" class="h-3.5 w-3.5 text-[#003EC3]" aria-hidden="true"></i>
                                        <span>Pilih Foto</span>
                                        <input type="file"
                                               id="profile-photo-input"
                                               name="photo"
                                               accept="image/jpeg,image/png,image/webp"
                                               class="sr-only">
                                    </label>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label for="nama" class="mb-1.5 block text-xs font-bold tracking-wide text-slate-700 uppercase">
                                        Nama Lengkap
                                    </label>
                                    <input type="text"
                                           id="nama"
                                           name="nama"
                                           value="{{ old('nama', $user->nama) }}"
                                           required
                                           class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm font-medium text-[#101828] transition focus:border-[#003EC3] focus:bg-white focus:outline-none focus:ring-3 focus:ring-[#003EC3]/15">
                                </div>

                                <div>
                                    <label for="email" class="mb-1.5 block text-xs font-bold tracking-wide text-slate-700 uppercase">
                                        Email Akun
                                    </label>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           value="{{ old('email', $user->email) }}"
                                           required
                                           class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm font-medium text-[#101828] transition focus:border-[#003EC3] focus:bg-white focus:outline-none focus:ring-3 focus:ring-[#003EC3]/15">
                                </div>

                                <div>
                                    <label for="no_hp" class="mb-1.5 block text-xs font-bold tracking-wide text-slate-700 uppercase">
                                        Nomor WhatsApp
                                    </label>
                                    <input type="tel"
                                           id="no_hp"
                                           name="no_hp"
                                           value="{{ old('no_hp', $user->no_hp) }}"
                                           placeholder="081234567890"
                                           inputmode="numeric"
                                           class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm font-medium text-[#101828] transition focus:border-[#003EC3] focus:bg-white focus:outline-none focus:ring-3 focus:ring-[#003EC3]/15">
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="bio" class="mb-1.5 block text-xs font-bold tracking-wide text-slate-700 uppercase">
                                        Biodata Singkat
                                    </label>
                                    <textarea id="bio"
                                              name="bio"
                                              rows="3"
                                              maxlength="500"
                                              placeholder="Ceritakan minat, keahlian, atau aktivitas Anda di RISE Community..."
                                              class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm font-medium text-[#101828] transition focus:border-[#003EC3] focus:bg-white focus:outline-none focus:ring-3 focus:ring-[#003EC3]/15">{{ old('bio', $user->bio) }}</textarea>
                                    <p class="mt-1 text-[11px] text-slate-500">Maksimal 500 karakter.</p>
                                </div>
                            </div>

                            <div class="flex justify-end border-t border-slate-100 pt-5">
                                <button type="submit"
                                        data-save-btn
                                        data-loading-text="Menyimpan..."
                                        class="rise-holo-btn inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-[#FED804] px-6 py-2.5 text-sm font-bold text-[#101828] shadow-sm transition hover:bg-[#ffe135] focus:outline-none focus:ring-3 focus:ring-[#FED804]/40 disabled:cursor-not-allowed disabled:opacity-75">
                                    <i data-lucide="save" class="save-btn-icon relative z-10 h-4 w-4" aria-hidden="true"></i>
                                    <svg class="save-btn-spinner relative z-10 hidden h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"></path>
                                    </svg>
                                    <span class="save-btn-label relative z-10">Simpan Perubahan Profil</span>
                                </button>
                            </div>
                        </form>

                        <form id="remove-profile-photo-form" action="{{ route('profile.photo.destroy') }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </section>

                    {{-- Keamanan & Kata Sandi (Ringkasan di bawah Informasi Profil) --}}
                    <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-[0_8px_24px_-12px_rgba(11,37,89,0.08)] sm:p-8">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#F5F8FC] text-[#003EC3]">
                                        <i data-lucide="shield-check" class="h-4 w-4" aria-hidden="true"></i>
                                    </span>
                                    <h2 class="text-lg font-extrabold text-[#101828]">Keamanan &amp; Kata Sandi</h2>
                                </div>
                                <p class="mt-2 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    Akun Anda dilindungi enkripsi kata sandi standar Laravel. Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol untuk menjaga keamanan akun.
                                </p>
                            </div>

                            <button type="button"
                                    data-profile-tab="keamanan"
                                    class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-xs font-bold text-[#101828] shadow-xs transition-colors hover:border-[#0B2559] hover:bg-[#F5F8FC] sm:text-sm">
                                <i data-lucide="key-round" class="h-4 w-4 text-[#003EC3]" aria-hidden="true"></i>
                                <span>Ubah Kata Sandi</span>
                            </button>
                        </div>
                    </section>
                </div>

                {{-- TAB 2: KEGIATAN & TIKET SAYA --}}
                <div data-profile-panel="kegiatan" class="space-y-6 {{ $activeTab === 'kegiatan' ? '' : 'hidden' }}">
                    <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-[0_8px_24px_-12px_rgba(11,37,89,0.08)] sm:p-8">
                        <div class="flex flex-col gap-3 border-b border-slate-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-2.5">
                                <h2 class="text-lg font-extrabold text-[#101828]">Kegiatan &amp; Tiket Saya</h2>
                                <span class="rounded-full bg-[#0B2559]/10 px-2.5 py-0.5 text-xs font-bold text-[#0B2559]">
                                    {{ $stats['activities_count'] }}
                                </span>
                            </div>
                            <a href="{{ route('programs.index') }}"
                               data-no-swup
                               data-auth-nav
                               class="inline-flex items-center gap-1.5 text-xs font-bold text-[#003EC3] hover:underline">
                                <span>Lihat Semua Kegiatan</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            </a>
                        </div>

                        <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-[#F5F8FC] px-6 py-8 text-center">
                            <i data-lucide="calendar-check" class="mx-auto h-8 w-8 text-slate-400" aria-hidden="true"></i>
                            <h3 class="mt-3 text-sm font-bold text-[#101828]">Belum Ada Tiket Kegiatan Terdaftar</h3>
                            <p class="mt-1 text-xs text-slate-500">Saat ini belum ada pendaftaran kegiatan yang tersimpan pada akun Anda.</p>
                        </div>

                        @if($upcomingPrograms->isNotEmpty())
                            <div class="mt-6">
                                <h3 class="text-xs font-extrabold tracking-wider text-slate-500 uppercase">Kegiatan Tersedia Saat Ini</h3>
                                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    @foreach($upcomingPrograms as $program)
                                        <a href="{{ route('programs.show', $program->slug) }}"
                                           data-no-swup
                                           data-auth-nav
                                           class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-4 transition-all hover:border-[#003EC3]/40 hover:bg-[#F5F8FC] hover:shadow-xs">
                                            <div>
                                                <span class="inline-block rounded-md bg-[#0B2559]/10 px-2 py-0.5 text-[11px] font-bold text-[#0B2559]">
                                                    {{ $program->category }}
                                                </span>
                                                <h4 class="mt-2 line-clamp-2 text-sm font-bold text-[#101828] group-hover:text-[#003EC3]">
                                                    {{ $program->title }}
                                                </h4>
                                            </div>
                                            <p class="mt-3 flex items-center gap-1.5 text-xs text-slate-500">
                                                <i data-lucide="calendar" class="h-3.5 w-3.5 text-slate-400" aria-hidden="true"></i>
                                                <span>{{ $program->event_date ?: 'Jadwal menyusul' }}</span>
                                            </p>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </section>
                </div>

                {{-- TAB 3: E-SERTIFIKAT RESMI --}}
                <div data-profile-panel="sertifikat" class="space-y-6 {{ $activeTab === 'sertifikat' ? '' : 'hidden' }}">
                    <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-[0_8px_24px_-12px_rgba(11,37,89,0.08)] sm:p-8">
                        <div class="flex items-center gap-2.5 border-b border-slate-100 pb-4">
                            <h2 class="text-lg font-extrabold text-[#101828]">E-Sertifikat Resmi</h2>
                            <span class="rounded-full bg-[#0B2559]/10 px-2.5 py-0.5 text-xs font-bold text-[#0B2559]">
                                {{ $stats['certificates_count'] }}
                            </span>
                        </div>

                        <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-[#F5F8FC] px-6 py-10 text-center">
                            <i data-lucide="award" class="mx-auto h-8 w-8 text-slate-400" aria-hidden="true"></i>
                            <h3 class="mt-3 text-sm font-bold text-[#101828]">Belum Ada E-Sertifikat</h3>
                            <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">
                                E-sertifikat resmi akan ditampilkan di sini apabila panitia telah menerbitkan sertifikat untuk kegiatan yang Anda ikuti.
                            </p>
                        </div>
                    </section>
                </div>

                {{-- TAB 4: NASKAH & ARTIKEL --}}
                <div data-profile-panel="naskah" class="space-y-6 {{ $activeTab === 'naskah' ? '' : 'hidden' }}">
                    <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-[0_8px_24px_-12px_rgba(11,37,89,0.08)] sm:p-8">
                        <div class="flex flex-col gap-3 border-b border-slate-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <h2 class="text-lg font-extrabold text-[#101828]">Naskah &amp; Artikel</h2>
                                    <span class="rounded-full bg-[#0B2559]/10 px-2.5 py-0.5 text-xs font-bold text-[#0B2559]">
                                        {{ $stats['news_count'] }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Publikasi berita atau artikel yang tercatat atas nama Anda ({{ $displayName }}).</p>
                            </div>
                            <a href="{{ route('admin.news.mine') }}"
                               data-no-swup
                               data-auth-nav
                               class="inline-flex items-center gap-2 rounded-full bg-[#0B2559] px-4 py-2 text-xs font-bold text-[#FED804] transition-colors hover:bg-[#ffe135] hover:text-[#0B2559]">
                                <i data-lucide="pen-square" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                <span>Buat Berita</span>
                            </a>
                        </div>

                        @if($myNews->isEmpty())
                            <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-[#F5F8FC] px-6 py-10 text-center">
                                <i data-lucide="file-text" class="mx-auto h-8 w-8 text-slate-400" aria-hidden="true"></i>
                                <h3 class="mt-3 text-sm font-bold text-[#101828]">Belum Ada Naskah atau Artikel</h3>
                                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">
                                    Anda dapat mengajukan berita kegiatan atau artikel opini ke tim redaksi RISE Community.
                                </p>
                            </div>
                        @else
                            <div class="mt-5 divide-y divide-slate-100">
                                @foreach($myNews as $post)
                                    <div class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                @php
                                                    $newsStatus = match ($post->moderation_status ?? 'published') {
                                                        'pending' => ['Menunggu Verifikasi', 'bg-amber-50 text-amber-700'],
                                                        'deletion_pending' => ['Menunggu Persetujuan Hapus', 'bg-red-50 text-red-700'],
                                                        'rejected' => ['Ditolak', 'bg-red-50 text-red-700'],
                                                        'draft' => ['Draft', 'bg-slate-100 text-slate-700'],
                                                        default => ['Dipublikasikan', 'bg-emerald-50 text-emerald-700'],
                                                    };
                                                @endphp
                                                <span class="rounded-md px-2 py-0.5 text-[11px] font-bold {{ $newsStatus[1] }}">
                                                    {{ $newsStatus[0] }}
                                                </span>
                                                <span class="text-xs text-slate-500">{{ $post->category }}</span>
                                            </div>
                                            <h3 class="mt-1.5 truncate text-sm font-bold text-[#101828]">{{ $post->title }}</h3>
                                            <p class="mt-0.5 text-xs text-slate-500">
                                                {{ $post->published_at?->translatedFormat('d M Y') ?? $post->created_at->translatedFormat('d M Y') }} · {{ $post->viewsDisplay() }} pembaca
                                            </p>
                                        </div>

                                        <div class="flex shrink-0 flex-wrap items-center gap-2">
                                            @if($post->is_published)
                                                <a href="{{ route('news.show', $post->slug) }}"
                                                   data-no-swup
                                                   data-auth-nav
                                                   class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 px-3.5 py-1.5 text-xs font-bold text-[#0B2559] transition-colors hover:bg-[#F5F8FC]">
                                                    <span>Baca</span>
                                                </a>
                                            @endif
                                            @if(($post->moderation_status ?? 'published') !== 'deletion_pending')
                                                <a href="{{ route('admin.news.edit', $post->id) }}"
                                                   data-no-swup
                                                   data-auth-nav
                                                   class="inline-flex items-center rounded-full bg-[#0B2559] px-3.5 py-1.5 text-xs font-bold text-white">
                                                    Edit
                                                </a>
                                                <form action="{{ route('admin.news.destroy', $post->id) }}" method="POST"
                                                      onsubmit="return confirm('Ajukan penghapusan berita ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="cursor-pointer rounded-full border border-red-200 px-3.5 py-1.5 text-xs font-bold text-red-600">
                                                        Ajukan Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>
                </div>

                {{-- TAB 5: STATUS OPREC & MEDPART --}}
                <div data-profile-panel="oprec" class="space-y-6 {{ $activeTab === 'oprec' ? '' : 'hidden' }}">
                    <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-[0_8px_24px_-12px_rgba(11,37,89,0.08)] sm:p-8">
                        <div class="flex flex-col gap-3 border-b border-slate-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <h2 class="text-lg font-extrabold text-[#101828]">Status Oprec &amp; Medpart</h2>
                                    <span class="rounded-full bg-[#0B2559]/10 px-2.5 py-0.5 text-xs font-bold text-[#0B2559]">
                                        {{ $stats['medpart_count'] }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Riwayat pendaftaran anggota atau pengajuan yang terhubung dengan nama atau nomor WhatsApp Anda.</p>
                            </div>
                            <a href="{{ route('contact.index') }}"
                               data-no-swup
                               data-auth-nav
                               class="inline-flex items-center gap-1.5 text-xs font-bold text-[#003EC3] hover:underline">
                                <span>Hubungi Admin</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            </a>
                        </div>

                        @if($myOprec->isEmpty())
                            <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-[#F5F8FC] px-6 py-10 text-center">
                                <i data-lucide="clipboard-list" class="mx-auto h-8 w-8 text-slate-400" aria-hidden="true"></i>
                                <h3 class="mt-3 text-sm font-bold text-[#101828]">Belum Ada Pengajuan Oprec / Medpart</h3>
                                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">
                                    Data pendaftaran Open Recruitment atau kerja sama Media Partner yang sesuai dengan akun Anda akan muncul di sini.
                                </p>
                            </div>
                        @else
                            <div class="mt-5 space-y-3">
                                @foreach($myOprec as $item)
                                    <div class="rounded-2xl border border-slate-200 bg-[#F5F8FC] p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="rounded-md bg-[#0B2559] px-2.5 py-0.5 text-[11px] font-bold text-white">
                                                Divisi {{ $item->divisi }}
                                            </span>
                                            <span class="text-xs text-slate-500">
                                                Dikirim {{ $item->created_at?->translatedFormat('d M Y') }}
                                            </span>
                                        </div>
                                        <p class="mt-2 text-sm font-bold text-[#101828]">{{ $item->name }} ({{ $item->nim }})</p>
                                        <p class="mt-0.5 text-xs text-slate-600">{{ $item->kampus }} · {{ $item->no_hp }}</p>
                                        @if(filled($item->detail))
                                            <p class="mt-2 text-xs text-slate-600">{{ $item->detail }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>
                </div>

                {{-- TAB 6: KEAMANAN & SANDI --}}
                <div data-profile-panel="keamanan" class="space-y-6 {{ $activeTab === 'keamanan' ? '' : 'hidden' }}">
                    <div id="password-ajax-errors" class="{{ $errors->getBag('passwordUpdate')->any() ? '' : 'hidden' }} rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                        <div class="flex items-center gap-2 font-bold">
                            <i data-lucide="alert-circle" class="h-4 w-4 text-rose-600" aria-hidden="true"></i>
                            <span>Gagal memperbarui kata sandi:</span>
                        </div>
                        <ul id="password-ajax-error-list" class="mt-2 list-disc space-y-1 pl-5 text-xs font-medium text-rose-700">
                            @foreach($errors->getBag('passwordUpdate')->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-[0_8px_24px_-12px_rgba(11,37,89,0.08)] sm:p-8">
                        <div class="border-b border-slate-100 pb-4">
                            <h2 class="text-lg font-extrabold text-[#101828]">Ubah Kata Sandi</h2>
                            <p class="mt-1 text-xs text-slate-500">Pastikan kata sandi baru minimal 8 karakter dengan huruf besar, huruf kecil, angka, dan simbol.</p>
                        </div>

                        <form id="password-update-form" action="{{ route('profile.password.update') }}" method="POST" class="mt-6 space-y-5">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="current_password" class="mb-1.5 block text-xs font-bold tracking-wide text-slate-700 uppercase">
                                    Kata Sandi Saat Ini
                                </label>
                                <input type="password"
                                       id="current_password"
                                       name="current_password"
                                       autocomplete="current-password"
                                       required
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm font-medium text-[#101828] transition focus:border-[#003EC3] focus:bg-white focus:outline-none focus:ring-3 focus:ring-[#003EC3]/15">
                            </div>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="password" class="mb-1.5 block text-xs font-bold tracking-wide text-slate-700 uppercase">
                                        Kata Sandi Baru
                                    </label>
                                    <input type="password"
                                           id="password"
                                           name="password"
                                           autocomplete="new-password"
                                           required
                                           class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm font-medium text-[#101828] transition focus:border-[#003EC3] focus:bg-white focus:outline-none focus:ring-3 focus:ring-[#003EC3]/15">
                                </div>

                                <div>
                                    <label for="password_confirmation" class="mb-1.5 block text-xs font-bold tracking-wide text-slate-700 uppercase">
                                        Konfirmasi Kata Sandi Baru
                                    </label>
                                    <input type="password"
                                           id="password_confirmation"
                                           name="password_confirmation"
                                           autocomplete="new-password"
                                           required
                                           class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm font-medium text-[#101828] transition focus:border-[#003EC3] focus:bg-white focus:outline-none focus:ring-3 focus:ring-[#003EC3]/15">
                                </div>
                            </div>

                            <div class="flex items-center justify-between border-t border-slate-100 pt-5">
                                <button type="button"
                                        data-profile-tab="profil"
                                        class="cursor-pointer text-xs font-bold text-slate-500 transition-colors hover:text-[#101828]">
                                    Kembali ke Profil
                                </button>
                                <button type="submit"
                                        data-save-btn
                                        data-loading-text="Menyimpan..."
                                        class="rise-holo-btn inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-[#FED804] px-6 py-2.5 text-sm font-bold text-[#101828] shadow-sm transition hover:bg-[#ffe135] focus:outline-none focus:ring-3 focus:ring-[#FED804]/40 disabled:cursor-not-allowed disabled:opacity-75">
                                    <i data-lucide="key-round" class="save-btn-icon relative z-10 h-4 w-4" aria-hidden="true"></i>
                                    <svg class="save-btn-spinner relative z-10 hidden h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"></path>
                                    </svg>
                                    <span class="save-btn-label relative z-10">Ubah Kata Sandi</span>
                                </button>
                            </div>
                        </form>
                    </section>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const navButtons = document.querySelectorAll('[data-profile-tab]');
        const panels = document.querySelectorAll('[data-profile-panel]');
        const mobileToggle = document.getElementById('mobile-profile-nav-toggle');
        const mobileDrawer = document.getElementById('mobile-profile-nav-drawer');
        const mobileLabel = document.getElementById('mobile-profile-nav-label');
        const mobileChevron = document.getElementById('mobile-profile-nav-chevron');

        const switchTab = (tabKey, updateUrl = true) => {
            panels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.profilePanel !== tabKey);
            });

            document.querySelectorAll('.profile-nav-btn').forEach((btn) => {
                const isActive = btn.dataset.profileTab === tabKey;
                btn.classList.toggle('bg-[#0B2559]', isActive);
                btn.classList.toggle('text-white', isActive);
                btn.classList.toggle('shadow-xs', isActive);
                btn.classList.toggle('text-slate-700', !isActive);
                btn.classList.toggle('hover:bg-[#F5F8FC]', !isActive);
                btn.classList.toggle('hover:text-[#0B2559]', !isActive);

                const icon = btn.querySelector('svg, [data-lucide]');
                if (icon) {
                    icon.classList.toggle('text-[#FED804]', isActive);
                    icon.classList.toggle('text-slate-400', !isActive);
                }

                const badge = btn.querySelector('.profile-nav-badge');
                if (badge) {
                    badge.classList.toggle('bg-[#FED804]', isActive);
                    badge.classList.toggle('text-[#101828]', isActive);
                    badge.classList.toggle('bg-slate-100', !isActive);
                    badge.classList.toggle('text-slate-700', !isActive);
                }

                if (isActive && mobileLabel && btn.dataset.tabLabel) {
                    mobileLabel.textContent = btn.dataset.tabLabel;
                }
            });

            if (mobileDrawer && !mobileDrawer.classList.contains('hidden')) {
                mobileDrawer.classList.add('hidden');
                mobileToggle?.setAttribute('aria-expanded', 'false');
                mobileChevron?.classList.remove('rotate-180');
            }

            if (updateUrl && window.history?.replaceState) {
                const url = new URL(window.location.href);
                url.searchParams.set('tab', tabKey);
                window.history.replaceState({}, '', url);
            }
        };

        navButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetTab = btn.dataset.profileTab;
                if (targetTab) {
                    switchTab(targetTab);
                }
            });
        });

        mobileToggle?.addEventListener('click', () => {
            const isHidden = mobileDrawer?.classList.toggle('hidden');
            mobileToggle.setAttribute('aria-expanded', String(!isHidden));
            mobileChevron?.classList.toggle('rotate-180', !isHidden);
        });

        const photoInput = document.getElementById('profile-photo-input');
        const photoPreview = document.getElementById('profile-photo-preview');
        const photoFallback = document.getElementById('profile-photo-fallback');

        photoInput?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file || !photoPreview) return;

            const reader = new FileReader();
            reader.onload = (ev) => {
                photoPreview.src = String(ev.target?.result || '');
                photoPreview.classList.remove('hidden');
                photoFallback?.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });

        let toastTimer = null;

        const showStatusToast = (message) => {
            const toast = document.getElementById('rise-profile-status-toast');
            const progress = document.getElementById('rise-profile-status-progress');
            const messageEl = document.getElementById('rise-profile-status-message');
            if (!toast || !messageEl) return;

            clearTimeout(toastTimer);
            messageEl.textContent = message;

            toast.classList.remove('hidden');
            if (progress) {
                progress.style.transition = 'none';
                progress.style.width = '100%';
            }
            void toast.offsetWidth;

            toast.classList.remove('opacity-0', '-translate-y-2');
            toast.classList.add('opacity-100', 'translate-y-0');

            const duration = 3500;
            if (progress) {
                progress.style.transition = `width ${duration}ms linear`;
                requestAnimationFrame(() => {
                    progress.style.width = '0%';
                });
            }

            toastTimer = setTimeout(closeStatusToast, duration);
        };

        const closeStatusToast = () => {
            const toast = document.getElementById('rise-profile-status-toast');
            if (!toast) return;
            clearTimeout(toastTimer);
            toast.classList.remove('opacity-100', 'translate-y-0');
            toast.classList.add('opacity-0', '-translate-y-2');
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 220);
        };

        document.querySelector('[data-status-toast-close]')?.addEventListener('click', closeStatusToast);

        @if(session('status'))
            showStatusToast(@json(session('status')));
        @endif

        const setSaveLoading = (btn, isLoading) => {
            if (!btn) return;
            btn.disabled = isLoading;
            btn.querySelector('.save-btn-icon')?.classList.toggle('hidden', isLoading);
            btn.querySelector('.save-btn-spinner')?.classList.toggle('hidden', !isLoading);

            const labelEl = btn.querySelector('.save-btn-label');
            if (!labelEl) return;
            if (isLoading) {
                btn.dataset.originalText = labelEl.textContent;
                if (btn.dataset.loadingText) labelEl.textContent = btn.dataset.loadingText;
            } else if (btn.dataset.originalText) {
                labelEl.textContent = btn.dataset.originalText;
            }
        };

        const syncProfileUI = (user) => {
            if (!user) return;
            const headerName = document.getElementById('header-display-name');
            const headerEmail = document.getElementById('header-email-text');
            const headerPhone = document.getElementById('header-phone-text');
            const headerBioBar = document.getElementById('header-bio-bar');
            const headerBioText = document.getElementById('header-bio-text');
            const headerImg = document.getElementById('header-photo-img');
            const headerFallback = document.getElementById('header-photo-fallback');
            const removeBtn = document.getElementById('remove-photo-btn');

            if (headerName) headerName.textContent = user.nama || '';
            if (headerEmail) headerEmail.textContent = user.email || '';
            if (headerPhone) headerPhone.textContent = user.no_hp || 'WhatsApp belum diisi';

            if (headerBioBar && headerBioText) {
                headerBioText.textContent = user.bio || '';
                headerBioBar.classList.toggle('hidden', !user.bio);
            }

            if (user.photo_url) {
                if (headerImg) {
                    headerImg.src = user.photo_url;
                    headerImg.classList.remove('hidden');
                }
                if (headerFallback) headerFallback.classList.add('hidden');
                if (photoPreview) {
                    photoPreview.src = user.photo_url;
                    photoPreview.classList.remove('hidden');
                }
                if (photoFallback) photoFallback.classList.add('hidden');
                if (removeBtn) {
                    removeBtn.classList.remove('hidden');
                    removeBtn.classList.add('inline-flex');
                }
            } else {
                if (headerImg) {
                    headerImg.src = '';
                    headerImg.classList.add('hidden');
                }
                if (headerFallback) {
                    headerFallback.textContent = user.initials || 'U';
                    headerFallback.classList.remove('hidden');
                    headerFallback.classList.add('flex');
                }
                if (photoPreview) {
                    photoPreview.src = '';
                    photoPreview.classList.add('hidden');
                }
                if (photoFallback) {
                    photoFallback.textContent = user.initials || 'U';
                    photoFallback.classList.remove('hidden');
                    photoFallback.classList.add('flex');
                }
                if (removeBtn) {
                    removeBtn.classList.add('hidden');
                    removeBtn.classList.remove('inline-flex');
                }
            }
        };

        const renderErrors = (boxId, listId, errorsObj) => {
            const box = document.getElementById(boxId);
            const list = document.getElementById(listId);
            if (!box || !list) return;
            const messages = Object.values(errorsObj || {}).flat();
            if (messages.length === 0) {
                box.classList.add('hidden');
                list.innerHTML = '';
                return;
            }
            list.innerHTML = messages.map((msg) => `<li>${msg}</li>`).join('');
            box.classList.remove('hidden');
        };

        const profileForm = document.getElementById('profile-update-form');
        profileForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = profileForm.querySelector('[data-save-btn]');
            setSaveLoading(btn, true);
            renderErrors('profile-ajax-errors', 'profile-ajax-error-list', {});

            try {
                const res = await fetch(profileForm.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(profileForm),
                });
                const data = await res.json();
                if (!res.ok) {
                    renderErrors('profile-ajax-errors', 'profile-ajax-error-list', data.errors || { error: [data.message || 'Terjadi kesalahan.'] });
                    return;
                }
                syncProfileUI(data.user);
                if (photoInput) photoInput.value = '';
                showStatusToast(data.message || 'Perubahan profil berhasil disimpan.');
            } catch {
                profileForm.submit();
            } finally {
                setSaveLoading(btn, false);
            }
        });

        const passwordForm = document.getElementById('password-update-form');
        passwordForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = passwordForm.querySelector('[data-save-btn]');
            setSaveLoading(btn, true);
            renderErrors('password-ajax-errors', 'password-ajax-error-list', {});

            try {
                const res = await fetch(passwordForm.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(passwordForm),
                });
                const data = await res.json();
                if (!res.ok) {
                    renderErrors('password-ajax-errors', 'password-ajax-error-list', data.errors || { error: [data.message || 'Gagal memperbarui kata sandi.'] });
                    return;
                }
                passwordForm.reset();
                showStatusToast(data.message || 'Kata sandi akun berhasil diperbarui.');
            } catch {
                passwordForm.submit();
            } finally {
                setSaveLoading(btn, false);
            }
        });

        const removePhotoModal = document.getElementById('rise-remove-photo-modal');
        const removePhotoForm = document.getElementById('remove-profile-photo-form');
        const openRemovePhotoModal = () => {
            if (!removePhotoModal) return;
            removePhotoModal.classList.remove('hidden');
            removePhotoModal.classList.add('flex');
            void removePhotoModal.offsetWidth;
            removePhotoModal.classList.remove('opacity-0');
            removePhotoModal.classList.add('opacity-100');
        };
        const closeRemovePhotoModal = () => {
            if (!removePhotoModal) return;
            removePhotoModal.classList.remove('opacity-100');
            removePhotoModal.classList.add('opacity-0');
            setTimeout(() => {
                removePhotoModal.classList.add('hidden');
                removePhotoModal.classList.remove('flex');
            }, 200);
        };

        document.querySelector('[data-remove-photo-trigger]')?.addEventListener('click', openRemovePhotoModal);
        removePhotoModal?.addEventListener('click', async (e) => {
            if (e.target === removePhotoModal || e.target.closest('[data-remove-photo-cancel]')) {
                closeRemovePhotoModal();
                return;
            }
            if (e.target.closest('[data-remove-photo-confirm]')) {
                closeRemovePhotoModal();
                if (!removePhotoForm) return;
                try {
                    const res = await fetch(removePhotoForm.action, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: new FormData(removePhotoForm),
                    });
                    const data = await res.json();
                    if (res.ok) {
                        syncProfileUI(data.user);
                        if (photoInput) photoInput.value = '';
                        showStatusToast(data.message || 'Foto profil berhasil dihapus.');
                    }
                } catch {
                    removePhotoForm.submit();
                }
            }
        });
    });
</script>

{{-- Modal Konfirmasi Hapus Foto Minimalis --}}
<div id="rise-remove-photo-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="rise-remove-photo-title"
     class="fixed inset-0 z-[95] hidden items-center justify-center bg-[#09111E]/40 p-4 opacity-0 backdrop-blur-xs transition-opacity duration-200">
    <div class="w-full max-w-xs rounded-2xl border border-white/60 bg-white/90 p-6 text-center shadow-2xl backdrop-blur-md">
        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-rose-50 text-rose-600">
            <i data-lucide="trash-2" class="h-5 w-5" aria-hidden="true"></i>
        </div>
        <h2 id="rise-remove-photo-title" class="mt-3.5 text-base font-extrabold text-[#101828]">
            Hapus Foto Profil?
        </h2>
        <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
            Foto profil Anda akan dihapus dan kembali menggunakan inisial akun.
        </p>
        <div class="mt-5 grid grid-cols-2 gap-2.5">
            <button type="button"
                    data-remove-photo-cancel
                    class="cursor-pointer rounded-xl border border-slate-200/80 bg-white/80 px-4 py-2.5 text-xs font-bold text-[#101828] transition hover:bg-white">
                Batal
            </button>
            <button type="button"
                    data-remove-photo-confirm
                    class="cursor-pointer rounded-xl bg-rose-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-rose-700">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

{{-- Toast Minimalis & Modern (SweetAlert Top-End 3.5 Detik) --}}
<div id="rise-profile-status-toast"
     role="status"
     aria-live="polite"
     class="fixed top-5 right-5 z-[95] hidden w-[calc(100%-2.5rem)] max-w-xs -translate-y-2 overflow-hidden rounded-2xl border border-slate-200/80 bg-white/95 opacity-0 shadow-[0_14px_34px_-8px_rgba(11,37,89,0.22)] backdrop-blur-md transition-all duration-200">
    <div class="flex items-start gap-3 px-4 py-3.5">
        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
            <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i>
        </span>
        <div class="min-w-0 flex-1">
            <p class="text-xs font-extrabold text-[#101828]">Berhasil</p>
            <p id="rise-profile-status-message" class="mt-0.5 text-xs leading-relaxed text-slate-600"></p>
        </div>
        <button type="button"
                data-status-toast-close
                aria-label="Tutup notifikasi"
                class="cursor-pointer rounded-lg p-1 text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-700">
            <i data-lucide="x" class="h-3.5 w-3.5" aria-hidden="true"></i>
        </button>
    </div>
    <div class="h-1 w-full bg-slate-100">
        <div id="rise-profile-status-progress" class="h-full w-full bg-emerald-500"></div>
    </div>
</div>
@endsection
