{{-- FILOSOFI LOGO (Judul & Card Kiri Tetap Sticky + Card Kanan Scroll Per Card) --}}
@php
    $logoFragments = [
        'rise-community/logo/filosofi-matahari.png',
        'rise-community/logo/filosofi-anak-tangga.png',
        'rise-community/logo/filosofi-figur-manusia.png',
    ];
@endphp

<section data-filosofi-section class="relative z-10 bg-white pt-16 pb-16 md:pb-24 lg:pt-0 lg:pb-24" aria-labelledby="logo">
    <div data-filosofi-content class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div data-filosofi-header class="lg:sticky lg:top-0 lg:z-20 lg:bg-white lg:pt-24 lg:pb-6 lg:after:pointer-events-none lg:after:absolute lg:after:inset-x-0 lg:after:top-full lg:after:h-4 lg:after:bg-gradient-to-b lg:after:from-white lg:after:to-transparent">
            <h2 id="logo" class="text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['logo']['title'] }}</h2>
            <p class="mt-3 max-w-3xl text-slate-600">{{ $about['logo']['lead'] }}</p>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 lg:mt-4 lg:grid-cols-2 lg:items-start lg:gap-8">
            {{-- Card Kiri: Logo Resmi RISE (Tetap Diam / Sticky di Bawah Judul) --}}
            <article data-filosofi-logo-card class="rise-holo-logo relative overflow-hidden flex min-h-[260px] flex-col justify-center rounded-2xl border-0 bg-gradient-to-br from-[#F3C81A] to-[#DC9F00] p-8 text-[#101828] lg:sticky lg:top-52 lg:h-[360px]">
                <div class="relative z-10">
                    <div class="flex h-28 sm:h-32 items-center">
                        <img src="{{ Storage::url('rise-community/logo/rise-logo.png') }}"
                             alt="Logo Resmi Rise Community"
                             class="h-28 sm:h-32 w-auto object-contain drop-shadow-[0_2px_8px_rgba(16,24,40,0.28)]">
                    </div>
                    <h3 class="mt-5 text-xl font-extrabold text-[#101828]">Logo Resmi RISE</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#101828]/85">{{ $about['logo']['lead'] }}</p>
                </div>
            </article>

            {{-- Kolom Kanan: 3 Card Filosofi Terpisah Seukuran Card Kiri (Scroll Ke Bawah Per Card) --}}
            <div class="space-y-6 lg:space-y-24">
                @foreach ($about['logo']['items'] as $idx => $item)
                    <article data-filosofi-card class="rise-holo-logo relative overflow-hidden flex min-h-[260px] flex-col justify-center rounded-2xl border-0 bg-gradient-to-br from-[#F3C81A] to-[#DC9F00] p-8 text-[#101828] lg:h-[360px]">
                        <div class="relative z-10">
                            <div class="flex h-28 sm:h-32 items-center">
                                <img src="{{ Storage::url($logoFragments[$idx] ?? 'rise-community/logo/rise-logo.png') }}"
                                     alt="Simbol {{ $item['title'] }}"
                                     class="h-24 w-24 sm:h-28 sm:w-28 object-contain drop-shadow-[0_2px_8px_rgba(16,24,40,0.28)]">
                            </div>
                            <h3 class="mt-5 text-xl font-extrabold text-[#101828]">{{ $item['title'] }}</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-[#101828]/85">{{ $item['text'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
