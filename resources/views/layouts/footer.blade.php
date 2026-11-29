<footer class="relative overflow-hidden bg-[#101828] text-white">
    {{-- Subtle Brand Arc Accent Bottom Right --}}
    <div class="pointer-events-none absolute -bottom-16 -right-12 h-48 w-64 rounded-full border-[18px] border-[#003EC3]/30"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
            {{-- Brand & Tagline --}}
            <div>
                <a href="{{ route('home.welcome') }}" class="flex items-center gap-3">
                    <img src="{{ Storage::url('rise-community/logo/rise-logo.png') }}"
                         alt="Rise Community Logo"
                         class="h-11 w-auto object-contain">
                    <div class="leading-tight text-[#FED804]">
                        <span class="block text-lg font-extrabold tracking-tight">RISE</span>
                        <span class="block text-[11px] font-semibold tracking-[0.2em] text-[#FED804]/90 uppercase">COMMUNITY</span>
                    </div>
                </a>
                <p class="mt-4 text-sm font-semibold text-[#FED804]">{{ config('about.tagline', 'Grow • Inspire • Empower') }}</p>
                <p class="mt-2 text-xs leading-relaxed text-white/75">
                    {{ config('about.intro') }}
                </p>
            </div>

            {{-- Quick Links --}}
            <div>
                <h3 class="text-sm font-bold text-white">Quick Links</h3>
                <div class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2.5 text-sm text-white/80">
                    <a href="{{ route('home.welcome') }}" class="hover:text-[#FED804] transition-colors">Home</a>
                    <a href="{{ route('team.index') }}" class="hover:text-[#FED804] transition-colors">Our Team</a>
                    <a href="{{ route('about') }}" class="hover:text-[#FED804] transition-colors">About Us</a>
                    <a href="{{ route('news.index') }}" class="hover:text-[#FED804] transition-colors">News &amp; Updates</a>
                    <a href="{{ route('programs.index') }}" class="hover:text-[#FED804] transition-colors">Programs</a>
                    <a href="{{ route('contact.index') }}" class="hover:text-[#FED804] transition-colors">Contact</a>
                    <a href="{{ route('activities.index') }}" class="hover:text-[#FED804] transition-colors">Activities</a>
                </div>
            </div>

            {{-- Follow Us --}}
            <div>
                <h3 class="text-sm font-bold text-white">Follow Us</h3>
                <div class="mt-4 flex items-center gap-3">
                    {{-- Instagram --}}
                    <a href="https://instagram.com/rise_communityy" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                       class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-white transition hover:bg-[#FED804] hover:text-[#101828]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
                        </svg>
                    </a>
                    {{-- Email --}}
                    <a href="mailto:{{ config('about.closing.email', 'risecom851@gmail.com') }}" aria-label="Email"
                       class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-white transition hover:bg-[#FED804] hover:text-[#101828]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                    </a>
                    {{-- TikTok --}}
                    <a href="https://tiktok.com/@rise_communityy" target="_blank" rel="noopener noreferrer" aria-label="TikTok"
                       class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-white transition hover:bg-[#FED804] hover:text-[#101828]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15.2a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.73a8.19 8.19 0 0 0 4.76 1.52v-3.4a4.85 4.85 0 0 1-1-.16Z"/>
                        </svg>
                    </a>
                    {{-- YouTube --}}
                    <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
                       class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-white transition hover:bg-[#FED804] hover:text-[#101828]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/>
                            <path d="m10 15 5-3-5-3v6Z"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Contact Us --}}
            <div>
                <h3 class="text-sm font-bold text-white">Contact Us</h3>
                <ul class="mt-4 space-y-3 text-sm text-white/80">
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="mail" class="h-4 w-4 text-[#FED804] shrink-0"></i>
                        <a href="mailto:{{ config('about.closing.email', 'risecom851@gmail.com') }}" class="hover:text-[#FED804] transition-colors">
                            {{ config('about.closing.email', 'risecom851@gmail.com') }}
                        </a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="map-pin" class="h-4 w-4 text-[#FED804] shrink-0"></i>
                        <span>Indonesia</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 border-t border-white/15 pt-6 text-center text-xs text-white/65">
            &copy; {{ date('Y') }} Rise Community. All rights reserved.
        </div>
    </div>
</footer>
