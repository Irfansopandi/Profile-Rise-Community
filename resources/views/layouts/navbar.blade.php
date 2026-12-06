@php
    $isHeroPage = request()->routeIs('home.welcome', 'home');
@endphp

<header id="main-navbar"
        data-transparent="{{ $isHeroPage ? 'true' : 'false' }}"
        class="fixed top-0 inset-x-0 z-50 transition-all duration-300 {{ $isHeroPage ? 'bg-transparent' : 'bg-[#101828] shadow-md' }}">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between gap-4">
            {{-- Brand Logo --}}
            <a href="{{ route('home.welcome') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ Storage::url('rise-community/logo/rise-logo.png') }}"
                     alt="Rise Community Logo"
                     class="h-10 w-auto object-contain">
                <div class="leading-tight text-[#FED804]">
                    <span class="block text-base font-extrabold tracking-tight">RISE</span>
                    <span class="block text-[10px] font-semibold tracking-[0.2em] text-[#FED804]/90 uppercase">COMMUNITY</span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('home.welcome') }}"
                   class="transition-colors {{ request()->routeIs('home.welcome', 'home') ? 'text-[#FED804] font-semibold' : 'text-white/90 hover:text-[#FED804]' }}">
                    Beranda
                </a>
                <a href="{{ route('about') }}"
                   class="transition-colors {{ request()->routeIs('about') ? 'text-[#FED804] font-semibold' : 'text-white/90 hover:text-[#FED804]' }}">
                    Tentang Kami
                </a>
                <a href="{{ route('programs.index') }}"
                   class="transition-colors {{ request()->routeIs('programs.*') ? 'text-[#FED804] font-semibold' : 'text-white/90 hover:text-[#FED804]' }}">
                    Program
                </a>
                <a href="{{ route('activities.index') }}"
                   class="transition-colors {{ request()->routeIs('activities.*') ? 'text-[#FED804] font-semibold' : 'text-white/90 hover:text-[#FED804]' }}">
                    Kegiatan
                </a>
                <a href="{{ route('team.index') }}"
                   class="transition-colors {{ request()->routeIs('team.*') ? 'text-[#FED804] font-semibold' : 'text-white/90 hover:text-[#FED804]' }}">
                    Tim Kami
                </a>
                <a href="{{ route('news.index') }}"
                   class="transition-colors {{ request()->routeIs('news.*') ? 'text-[#FED804] font-semibold' : 'text-white/90 hover:text-[#FED804]' }}">
                    Berita
                </a>
                <a href="{{ route('contact.index') }}"
                   class="transition-colors {{ request()->routeIs('contact.*') ? 'text-[#FED804] font-semibold' : 'text-white/90 hover:text-[#FED804]' }}">
                    Kontak
                </a>
            </nav>

            {{-- Right CTA + Mobile Menu Button --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('auth.login') }}"
                   class="rise-holo-ghost hidden sm:inline-flex items-center justify-center rounded-full border border-white/60 bg-white/10 px-6 py-2 text-sm font-semibold text-white backdrop-blur-xs transition hover:border-white/85">
                    <span class="relative z-10">Masuk</span>
                </a>

                <a href="{{ route('auth.join') }}"
                   class="rise-holo-btn hidden sm:inline-flex items-center justify-center rounded-full bg-[#FED804] px-6 py-2 text-sm font-bold text-[#101828] transition hover:bg-[#ffe135]">
                    <span class="relative z-10">Daftar</span>
                </a>

                <button id="mobile-menu-toggle"
                        type="button"
                        aria-label="Toggle navigation menu"
                        aria-expanded="false"
                        class="lg:hidden inline-flex items-center justify-center rounded-lg p-2 text-white hover:bg-white/10 focus:outline-none">
                    <i data-lucide="menu" class="h-6 w-6"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div id="mobile-menu" class="hidden lg:hidden bg-[#101828]/95 border-t border-white/10 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 py-4 space-y-2 text-sm font-medium">
            <a href="{{ route('home.welcome') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('home.welcome', 'home') ? 'bg-white/10 text-[#FED804]' : 'text-white hover:bg-white/10' }}">Beranda</a>
            <a href="{{ route('about') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('about') ? 'bg-white/10 text-[#FED804]' : 'text-white hover:bg-white/10' }}">Tentang Kami</a>
            <a href="{{ route('programs.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('programs.*') ? 'bg-white/10 text-[#FED804]' : 'text-white hover:bg-white/10' }}">Program</a>
            <a href="{{ route('activities.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('activities.*') ? 'bg-white/10 text-[#FED804]' : 'text-white hover:bg-white/10' }}">Kegiatan</a>
            <a href="{{ route('team.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('team.*') ? 'bg-white/10 text-[#FED804]' : 'text-white hover:bg-white/10' }}">Tim Kami</a>
            <a href="{{ route('news.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('news.*') ? 'bg-white/10 text-[#FED804]' : 'text-white hover:bg-white/10' }}">Berita</a>
            <a href="{{ route('contact.index') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('contact.*') ? 'bg-white/10 text-[#FED804]' : 'text-white hover:bg-white/10' }}">Kontak</a>
            <div class="grid grid-cols-2 gap-3 pt-2">
                <a href="{{ route('auth.login') }}" class="rise-holo-ghost flex items-center justify-center rounded-full border border-white/60 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white backdrop-blur-xs transition hover:border-white/85">
                    <span class="relative z-10">Masuk</span>
                </a>
                <a href="{{ route('auth.join') }}" class="rise-holo-btn flex items-center justify-center rounded-full bg-[#FED804] px-5 py-2.5 text-sm font-bold text-[#101828]">
                    <span class="relative z-10">Daftar</span>
                </a>
            </div>
        </div>
    </div>
</header>
