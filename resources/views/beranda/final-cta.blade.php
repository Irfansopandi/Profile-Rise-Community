<section class="relative overflow-hidden bg-[#003EC3] py-12 text-white reveal-section">
    {{-- Brand Graphic Watermark on Left --}}
    <div class="pointer-events-none absolute -left-8 top-1/2 -translate-y-1/2 opacity-20">
        <img src="{{ Storage::url('rise-community/logo/rise-logo.png') }}"
             alt=""
             class="h-44 w-auto object-contain">
    </div>

    <div class="relative mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 sm:px-6 md:flex-row md:items-center lg:px-8">
        <div>
            <p class="text-[11px] font-bold tracking-[0.18em] text-[#FED804] uppercase">
                {{ $about['tagline'] ?? 'Grow • Inspire • Empower' }}
            </p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">
                LET'S <span class="text-[#FED804]">RISE</span> TOGETHER!
            </h2>
            <p class="mt-2 text-sm text-white/85">
                {{ $about['closing']['text'] ?? 'Bertumbuh bersama. Menginspirasi sesama. Menciptakan dampak nyata.' }}
            </p>
        </div>

        <a href="{{ route('auth.join') }}"
           class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[#FED804] px-7 py-3 text-sm font-bold text-[#101828] transition hover:bg-[#ffe135]">
            <span>Join Rise Community</span>
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </a>
    </div>
</section>
