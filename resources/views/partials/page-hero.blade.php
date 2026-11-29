@php
    $heroSlides = [
        Storage::url('rise-community/hero/hero-community.jpg'),
        Storage::url('rise-community/about/about-workshop.jpg'),
        Storage::url('rise-community/about/about-together.jpg'),
    ];
@endphp

<section class="site-hero relative h-[580px] md:h-[640px] w-full overflow-hidden bg-[#101828]">
    {{-- Fade Carousel Background Photography (Unified with Home Hero) --}}
    @foreach($heroSlides as $index => $slideUrl)
        <div data-hero-slide
             class="absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}">
            <img src="{{ $slideUrl }}"
                 alt="Rise Community"
                 class="h-full w-full object-cover object-center">
        </div>
    @endforeach

    {{-- Left Dark Editorial Overlay --}}
    <div class="absolute inset-0 bg-gradient-to-r from-[#101828]/90 via-[#101828]/65 to-[#101828]/25"></div>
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
        <div class="max-w-3xl">
            @isset($backUrl)
                <a href="{{ $backUrl }}" class="mb-4 inline-flex items-center gap-2 text-xs font-semibold text-white/80 hover:text-[#FED804]">
                    <i data-lucide="arrow-left" class="h-4 w-4"></i>
                    <span>{{ $backLabel ?? 'Kembali' }}</span>
                </a>
            @endisset

            <div>
                <span class="text-xs font-bold tracking-[0.18em] text-[#FED804] uppercase">{{ $eyebrow ?? 'Rise Community' }}</span>
            </div>

            <h1 class="mt-4 text-3xl font-extrabold leading-[1.15] tracking-tight text-white sm:text-5xl md:text-[52px]">
                {{ $title }}
                @isset($highlight)
                    @if(!empty($highlightBreak))<br>@endif
                    <span class="text-[#FED804]">{{ $highlight }}</span>
                @endisset
            </h1>

            @isset($description)
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-white/85 sm:text-base">
                    {{ $description }}
                </p>
            @endisset

            @if(isset($slot) && trim($slot) !== '')
                <div class="mt-7">
                    {{ $slot }}
                </div>
            @endif
        </div>
    </div>
</section>
