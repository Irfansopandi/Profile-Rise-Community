{{-- FILOSOFI LOGO --}}
@php
    $logoFragments = [
        'rise-community/logo/filosofi-matahari.png',
        'rise-community/logo/filosofi-anak-tangga.png',
        'rise-community/logo/filosofi-figur-manusia.png',
    ];
@endphp

<section class="bg-white py-16" aria-labelledby="logo">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 id="logo" class="text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['logo']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-slate-600">{{ $about['logo']['lead'] }}</p>

        <div class="mt-8 grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
            {{-- Kiri: Logo Utama Rise Community --}}
            <div class="flex flex-col items-center justify-center rounded-2xl border border-slate-200/80 bg-white p-8 text-center lg:col-span-4">
                <img src="{{ Storage::url('rise-community/logo/rise-logo.png') }}"
                     alt="Logo Resmi Rise Community"
                     class="h-40 w-auto object-contain">
                <h3 class="mt-5 text-base font-bold text-[#101828]">Logo Resmi RISE Community</h3>
                <p class="mt-1 text-xs text-slate-500">{{ $about['tagline'] ?? 'Grow • Inspire • Empower' }}</p>
            </div>

            {{-- Kanan: 3 Pecahan Filosofi Logo --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 lg:col-span-8">
                @foreach ($about['logo']['items'] as $idx => $item)
                    <article class="rounded-2xl border border-slate-200/80 bg-white p-6">
                        <div class="h-14 w-14 overflow-hidden rounded-xl bg-[#F5F8FC] p-2">
                            <img src="{{ Storage::url($logoFragments[$idx] ?? 'rise-community/logo/rise-logo.png') }}"
                                 alt="Simbol {{ $item['title'] }}"
                                 class="h-full w-full object-contain">
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-[#101828]">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
