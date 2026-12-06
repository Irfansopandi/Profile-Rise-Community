{{-- FILOSOFI LOGO (Judul & Card Kiri Sticky Bersama + Card Kanan Scroll Sejajar) --}}
@php
    $logoFragments = [
        'rise-community/logo/filosofi-matahari.png',
        'rise-community/logo/filosofi-anak-tangga.png',
        'rise-community/logo/filosofi-figur-manusia.png',
    ];
@endphp

<section data-filosofi-section class="rise-org-canvas relative z-10 py-16 md:py-20" aria-labelledby="logo">
    <div data-filosofi-content class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 lg:items-start lg:gap-8">
            {{-- Kolom Kiri: Judul + Card Logo Resmi RISE (Diam/Sticky Bersama) --}}
            <div class="space-y-6 lg:sticky lg:top-28">
                <div data-filosofi-header>
                    <h2 id="logo" class="text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['logo']['title'] }}</h2>
                    <p class="mt-3 max-w-3xl text-slate-600">{{ $about['logo']['lead'] }}</p>
                </div>

                <article data-filosofi-logo-card class="rise-holo-logo relative overflow-hidden flex min-h-[260px] flex-col justify-center rounded-2xl border-0 bg-gradient-to-br from-[#F3C81A] to-[#DC9F00] p-8 text-[#101828] lg:h-[360px]">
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
            </div>

            {{-- Kolom Kanan: 3 Card Filosofi Terpisah Seukuran Card Kiri (Scroll Ke Bawah Per Card) --}}
            <div class="space-y-6 lg:space-y-12 lg:pt-[104px]">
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
