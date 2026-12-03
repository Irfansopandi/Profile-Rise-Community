@php
    $heroSlides = [
        Storage::url('rise-community/hero/hero-community.jpg'),
        Storage::url('rise-community/about/about-workshop.jpg'),
        Storage::url('rise-community/about/about-together.jpg'),
    ];
@endphp

<section class="site-hero relative h-[580px] md:h-[640px] w-full overflow-hidden bg-[#101828]">
    {{-- Fade Carousel Background Photography --}}
    @foreach($heroSlides as $index => $slideUrl)
        <div data-hero-slide
             class="absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}">
            <img src="{{ $slideUrl }}"
                 alt="Rise Community Activity {{ $index + 1 }}"
                 class="h-full w-full object-cover object-center">
        </div>
    @endforeach

    {{-- Left Dark Editorial Overlay --}}
    <div class="absolute inset-0 bg-gradient-to-r from-[#101828]/90 via-[#101828]/65 to-[#101828]/20"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#101828]/60 via-transparent to-[#101828]/40"></div>

    {{-- Bottom-Right Yellow & Dark Navy Brand Curve Accent --}}
    <div class="pointer-events-none absolute -bottom-1 right-0 z-10 w-64 sm:w-80 md:w-96">
        <svg viewBox="0 0 400 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
            <path d="M40 120C140 110 260 65 400 0V120H40Z" fill="#101828"/>
            <path d="M0 120C130 95 255 55 400 22V65C265 88 155 112 75 120H0Z" fill="#FED804"/>
        </svg>
    </div>

    {{-- Hero Content --}}
    <div class="relative z-20 mx-auto flex h-full max-w-7xl flex-col justify-center px-4 pt-24 pb-24 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <div>
                <span class="text-xs font-bold tracking-[0.18em] text-[#FED804] uppercase">{{ $about['tagline'] ?? 'Grow • Inspire • Empower' }}</span>
            </div>

            <h1 class="mt-4 text-4xl font-extrabold leading-[1.12] tracking-tight text-white sm:text-5xl md:text-[56px]">
                Tumbuh Bersama,<br>
                <span class="text-[#FED804]">Melampaui Batas.</span>
            </h1>

            <p class="mt-5 max-w-lg text-sm leading-relaxed text-white/85 sm:text-base">
                {{ $about['intro'] ?? 'Ruang untuk bertumbuh, berkolaborasi, dan menciptakan dampak bersama.' }}
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="{{ route('programs.index') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#FED804] px-6 py-3 text-sm font-bold text-[#101828] transition hover:bg-[#ffe135]">
                    <span>Jelajahi Komunitas</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>

                @php
                    $waCommunityUrl = $about['closing']['whatsapp_community_url'] ?? '#';
                    $hasWaCommunityUrl = filled($waCommunityUrl) && $waCommunityUrl !== '#';
                @endphp
                <a href="{{ $waCommunityUrl }}"
                   @if($hasWaCommunityUrl) target="_blank" rel="noopener noreferrer" @endif
                   data-no-swup
                   class="rise-holo-ghost inline-flex items-center gap-2 rounded-full border border-white/60 bg-white/10 px-6 py-3 text-sm font-semibold text-white backdrop-blur-xs transition hover:border-white/85">
                    <span class="relative z-10">Gabung Komunitas</span>
                </a>
            </div>
        </div>

        {{-- Slide Indicators --}}
        <div class="mt-10 flex items-center gap-4 text-xs font-medium tracking-wider">
            @foreach($heroSlides as $index => $slideUrl)
                <button type="button"
                        data-hero-indicator
                        class="cursor-pointer transition-colors {{ $index === 0 ? 'text-[#FED804] font-bold' : 'text-white/60 hover:text-white' }}">
                    0{{ $index + 1 }}
                </button>
            @endforeach
        </div>
    </div>
</section>
