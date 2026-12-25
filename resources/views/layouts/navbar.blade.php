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
                @auth
                    @php
                        $authUser = auth()->user();
                        $displayName = $authUser->nama ?? $authUser->name ?? $authUser->email;
                        $userInitials = collect(preg_split('/\s+/', trim((string) $displayName)))
                            ->filter()
                            ->take(2)
                            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                            ->implode('');
                        $isAdmin = ($authUser->role ?? 'user') === 'admin';
                        $roleLabel = $isAdmin ? 'Admin RISE' : 'Anggota RISE';
                        $navPhotoUrl = filled($authUser->photo) ? Storage::url($authUser->photo) : null;
                    @endphp
                    <div class="relative hidden sm:block" data-profile-dropdown>
                        <button type="button"
                                data-profile-toggle
                                aria-expanded="false"
                                aria-haspopup="true"
                                class="rise-holo-ghost inline-flex cursor-pointer items-center gap-2.5 rounded-full border border-white/60 bg-white/10 py-1.5 pr-4 pl-2 text-sm font-semibold text-white backdrop-blur-xs transition hover:border-white/85">
                            @if($navPhotoUrl)
                                <img src="{{ $navPhotoUrl }}"
                                     alt="{{ $displayName }}"
                                     class="relative z-10 h-7 w-7 rounded-full object-cover">
                            @else
                                <span class="relative z-10 flex h-7 w-7 items-center justify-center rounded-full bg-[#FED804] text-xs font-extrabold text-[#101828]">
                                    {{ $userInitials !== '' ? $userInitials : 'U' }}
                                </span>
                            @endif
                            <span class="relative z-10 max-w-[120px] truncate">{{ $displayName }}</span>
                            <i data-lucide="chevron-down" class="relative z-10 h-3.5 w-3.5 text-white/80" aria-hidden="true"></i>
                        </button>

                        <div data-profile-menu
                             class="hidden absolute right-0 mt-2.5 w-64 origin-top-right rounded-2xl border border-white/15 bg-[#0B2559] p-1.5 text-white shadow-[0_18px_40px_-8px_rgba(2,6,23,0.55)]">
                            <div class="px-2.5 py-2">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="truncate text-[13px] font-bold text-white">{{ $displayName }}</p>
                                    <span class="inline-flex shrink-0 items-center gap-1 rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $isAdmin ? 'bg-[#FED804] text-[#101828]' : 'border border-white/25 bg-white/10 text-white' }}">
                                        <i data-lucide="{{ $isAdmin ? 'shield-check' : 'badge-check' }}" class="h-3 w-3 {{ $isAdmin ? 'text-[#101828]' : 'text-[#FED804]' }}" aria-hidden="true"></i>
                                        <span>{{ $roleLabel }}</span>
                                    </span>
                                </div>
                                <p class="mt-0.5 truncate text-xs text-slate-300/85">{{ $authUser->email }}</p>
                            </div>

                            <div class="my-1 h-px bg-white/10"></div>

                            <div class="space-y-0.5">
                                <a href="{{ route('profile.edit') }}"
                                   data-no-swup
                                   data-auth-nav
                                   class="group flex items-center gap-2.5 rounded-lg px-2.5 py-2 text-[13px] font-semibold text-slate-200 transition-colors hover:bg-white/10 hover:text-white">
                                    <i data-lucide="user-cog" class="h-4 w-4 text-slate-400 transition-colors group-hover:text-[#FED804]" aria-hidden="true"></i>
                                    <span>Kelola Profil</span>
                                </a>
                                
                                <a href="{{ route('admin.news.mine') }}"
                                   data-no-swup
                                   data-auth-nav
                                   class="group flex items-center gap-2.5 rounded-lg px-2.5 py-2 text-[13px] font-semibold text-slate-200 transition-colors hover:bg-white/10 hover:text-white">
                                    <i data-lucide="user-cog" class="h-4 w-4 text-slate-400 transition-colors group-hover:text-[#FED804]" aria-hidden="true"></i>
                                    <span>Buat Berita</span>
                                </a>

                                @if($isAdmin)
                                    <a href="{{ route('admin.dashboard') }}"
                                       class="group flex items-center gap-2.5 rounded-lg px-2.5 py-2 text-[13px] font-semibold text-slate-200 transition-colors hover:bg-white/10 hover:text-white">
                                        <i data-lucide="layout-dashboard" class="h-4 w-4 text-slate-400 transition-colors group-hover:text-[#FED804]" aria-hidden="true"></i>
                                        <span>Dashboard Admin</span>
                                    </a>
                                @endif
                            </div>

                            <div class="my-1 h-px bg-white/10"></div>

                            <button type="button"
                                    data-logout-trigger
                                    class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-[13px] font-semibold text-rose-300 transition-colors hover:bg-rose-500/15 hover:text-rose-200">
                                <i data-lucide="log-out" class="h-4 w-4" aria-hidden="true"></i>
                                <span>Keluar</span>
                            </button>
                        </div>
                    </div>
                @else
                    <a href="{{ route('auth.login') }}"
                       data-no-swup
                       data-auth-nav
                       class="rise-holo-ghost hidden sm:inline-flex items-center justify-center rounded-full border border-white/60 bg-white/10 px-6 py-2 text-sm font-semibold text-white backdrop-blur-xs transition hover:border-white/85">
                        <span class="relative z-10">Masuk</span>
                    </a>

                    <a href="{{ route('auth.register.form') }}"
                       data-no-swup
                       data-auth-nav
                       class="rise-holo-btn hidden sm:inline-flex items-center justify-center rounded-full bg-[#FED804] px-6 py-2 text-sm font-bold text-[#101828] transition hover:bg-[#ffe135]">
                        <span class="relative z-10">Daftar</span>
                    </a>
                @endauth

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
            @auth
                @php
                    $authUser = auth()->user();
                    $isAdmin = ($authUser->role ?? 'user') === 'admin';
                    $roleLabel = $isAdmin ? 'Admin RISE' : 'Anggota RISE';
                    $navPhotoUrl = filled($authUser->photo) ? Storage::url($authUser->photo) : null;
                @endphp
                <div class="space-y-2 border-t border-white/10 pt-3">
                    <div class="flex items-center gap-3 rounded-xl bg-white/5 px-3 py-2.5">
                        @if($navPhotoUrl)
                            <img src="{{ $navPhotoUrl }}"
                                 alt="{{ $displayName }}"
                                 class="h-9 w-9 shrink-0 rounded-full object-cover">
                        @else
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#FED804] text-xs font-extrabold text-[#101828]">
                                {{ $userInitials !== '' ? $userInitials : 'U' }}
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <p class="truncate text-sm font-bold text-white">{{ $displayName }}</p>
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-bold {{ $isAdmin ? 'bg-[#FED804] text-[#101828]' : 'border border-white/25 bg-white/10 text-white' }}">
                                    <i data-lucide="{{ $isAdmin ? 'shield-check' : 'badge-check' }}" class="h-3 w-3 {{ $isAdmin ? 'text-[#101828]' : 'text-[#FED804]' }}" aria-hidden="true"></i>
                                    <span>{{ $roleLabel }}</span>
                                </span>
                            </div>
                            <p class="truncate text-xs text-slate-400">{{ $authUser->email }}</p>
                        </div>
                    </div>
                    <a href="{{ route('profile.edit') }}" data-no-swup data-auth-nav class="flex items-center justify-center gap-2 rounded-lg bg-white/10 px-3 py-2 text-sm font-bold text-white transition hover:bg-white/15">
                        <i data-lucide="user-cog" class="h-4 w-4 text-[#FED804]" aria-hidden="true"></i>
                        <span>Kelola Profil</span>
                    </a>
                    @if($isAdmin)
                        <a href="{{ route('admin.dashboard') }}" class="block rounded-lg bg-white/10 px-3 py-2 text-center text-sm font-bold text-[#FED804]">
                            Dashboard Admin
                        </a>
                    @endif
                    <button type="button"
                            data-logout-trigger
                            class="w-full cursor-pointer rounded-lg border border-rose-400/40 bg-rose-500/15 px-3 py-2 text-sm font-bold text-rose-200">
                        Keluar
                    </button>
                </div>
            @else
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <a href="{{ route('auth.login') }}" data-no-swup data-auth-nav class="rise-holo-ghost flex items-center justify-center rounded-full border border-white/60 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white backdrop-blur-xs transition hover:border-white/85">
                        <span class="relative z-10">Masuk</span>
                    </a>
                    <a href="{{ route('auth.register.form') }}" data-no-swup data-auth-nav class="rise-holo-btn flex items-center justify-center rounded-full bg-[#FED804] px-5 py-2.5 text-sm font-bold text-[#101828]">
                        <span class="relative z-10">Daftar</span>
                    </a>
                </div>
            @endauth
        </div>
    </div>
</header>

@auth
<script>
document.addEventListener('DOMContentLoaded', () => {
    const wrapper = document.querySelector('[data-profile-dropdown]');
    if (!wrapper) return;
    const btn = wrapper.querySelector('[data-profile-toggle]');
    const menu = wrapper.querySelector('[data-profile-menu]');
    if (!btn || !menu) return;

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = !menu.classList.contains('hidden');
        menu.classList.toggle('hidden', isOpen);
        btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
    });

    document.addEventListener('click', (e) => {
        if (!wrapper.contains(e.target)) {
            menu.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
        }
    });
});
</script>
@endauth
