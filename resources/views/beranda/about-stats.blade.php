{{-- Floating Community Statistics (Tengah-tengah Perbatasan Hero & About Us) --}}
<div class="relative z-30 -mt-16 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-6">
        @php
            $statCards = [
                ['icon' => 'users', 'value' => $stats['members'], 'label' => 'Anggota'],
                ['icon' => 'calendar', 'value' => $stats['activities'], 'label' => 'Kegiatan'],
                ['icon' => 'gem', 'value' => $stats['programs'], 'label' => 'Program'],
                ['icon' => 'handshake', 'value' => $stats['collaborations'], 'label' => 'Kolaborasi'],
            ];
        @endphp
        @foreach($statCards as $stat)
            <div class="rise-holo-stat relative overflow-hidden flex min-h-[124px] items-center justify-between rounded-2xl border-0 bg-[#FED804] px-6 py-6">
                {{-- Subtle Transparent Accents --}}
                <span class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/25" aria-hidden="true"></span>
                <span class="pointer-events-none absolute -left-5 -bottom-6 h-20 w-20 rounded-full bg-[#101828]/5" aria-hidden="true"></span>

                {{-- Angka & Label (Kiri) --}}
                <div class="relative z-10 text-left">
                    <p class="text-4xl font-extrabold leading-none text-[#101828]" data-counter-target="{{ $stat['value'] }}">
                        {{ $stat['value'] }}
                    </p>
                    <p class="mt-2 text-xs font-bold tracking-wide text-[#101828]/85 uppercase">{{ $stat['label'] }}</p>
                </div>

                {{-- Ikon Transparan (Kanan / Samping Angka) --}}
                <span class="pointer-events-none relative z-10 text-[#101828] opacity-15" aria-hidden="true">
                    <i data-lucide="{{ $stat['icon'] }}" style="width: 68px; height: 68px;"></i>
                </span>
            </div>
        @endforeach
    </div>
</div>

<section id="about-us" class="scroll-mt-24 bg-white pt-16 pb-16 md:pb-20 reveal-section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- 3-Area About Us Editorial Layout --}}
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-10">
            {{-- Left: Asymmetrical Photo Composition --}}
            <div class="relative lg:col-span-4">
                <div class="relative pb-10 pr-6">
                    <div class="absolute -left-3 -top-3 h-28 w-28 rounded-xl bg-[#FED804]"></div>
                    <img src="{{ Storage::url('rise-community/about/about-together.jpg') }}"
                         alt="Kebersamaan anggota Rise Community"
                         class="relative z-10 h-60 w-full rounded-xl object-cover shadow-sm">
                    <img src="{{ Storage::url('rise-community/about/about-workshop.jpg') }}"
                         alt="Workshop dan diskusi Rise Community"
                         class="absolute bottom-0 right-0 z-20 h-32 w-48 rounded-xl border-4 border-white object-cover shadow-md">
                </div>
            </div>

            {{-- Center: Apa Itu RISE Community? --}}
            <div class="lg:col-span-5">
                <h2 class="text-3xl font-extrabold leading-tight text-[#101828] sm:text-4xl">
                    Membangun Koneksi,<br>
                    Menciptakan Dampak.
                </h2>

                <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    {{ $about['what']['statement'] }}
                </p>
                <p class="mt-2 text-xs font-semibold text-[#101828]">
                    {{ $about['what']['note'] }}
                </p>

                <div class="mt-6">
                    <a href="{{ route('about') }}"
                       class="group inline-flex items-center gap-2 text-sm font-bold text-[#101828]">
                        <span>Selengkapnya</span>
                        <i data-lucide="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1.5"></i>
                    </a>
                </div>
            </div>

            {{-- Right: Mengapa RISE Hadir --}}
            <div class="space-y-5 lg:col-span-3">
                <p class="text-[11px] font-bold tracking-[0.12em] text-slate-400 uppercase">Mengapa RISE Hadir</p>
                @php
                    $whyIcons = ['sparkles', 'award', 'share-2'];
                @endphp
                @foreach($about['why']['items'] as $idx => $reason)
                    <div class="flex items-start gap-3.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#101828] text-[#FED804]">
                            <i data-lucide="{{ $whyIcons[$idx] ?? 'check' }}" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[#101828]">{{ $reason['title'] }}</h3>
                            <p class="mt-0.5 text-xs leading-relaxed text-slate-500">{{ $reason['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Filosofi Logo Storytelling Section (Judul & Card Kiri Tetap Sticky + Card Kanan Scroll Per Card) --}}
<section data-filosofi-section class="relative z-10 border-t border-slate-200/80 bg-white pt-16 pb-16 md:pb-24 lg:pt-0 lg:pb-24" aria-labelledby="home-filosofi-title">
    <div data-filosofi-content class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div data-filosofi-header class="flex flex-wrap items-end justify-between gap-4 lg:sticky lg:top-0 lg:z-20 lg:bg-white lg:pt-24 lg:pb-6 lg:after:pointer-events-none lg:after:absolute lg:after:inset-x-0 lg:after:top-full lg:after:h-4 lg:after:bg-gradient-to-b lg:after:from-white lg:after:to-transparent">
            <div>
                <h3 id="home-filosofi-title" class="text-2xl font-extrabold text-[#101828]">{{ $about['logo']['title'] }}</h3>
                <p class="mt-1.5 text-sm text-slate-600">{{ $about['logo']['lead'] }}</p>
            </div>
            <a href="{{ route('about') }}" class="group inline-flex items-center gap-1.5 text-sm font-bold text-[#101828]">
                <span>Profil Lengkap</span>
                <i data-lucide="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1.5"></i>
            </a>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 lg:mt-4 lg:grid-cols-2 lg:items-start lg:gap-8">
            {{-- Card Kiri: Logo Resmi RISE (Tetap Diam / Sticky di Bawah Judul) --}}
            <div data-filosofi-logo-card class="rise-holo-logo relative overflow-hidden flex min-h-[260px] flex-col justify-center rounded-2xl border-0 bg-gradient-to-br from-[#F3C81A] to-[#DC9F00] p-8 text-[#101828] lg:sticky lg:top-48 lg:h-[360px]">
                <div class="relative z-10">
                    <div class="flex h-28 sm:h-32 items-center">
                        <img src="{{ Storage::url('rise-community/logo/rise-logo.png') }}"
                             alt="Logo Resmi Rise Community"
                             class="h-28 sm:h-32 w-auto object-contain drop-shadow-[0_2px_8px_rgba(16,24,40,0.28)]">
                    </div>
                    <h4 class="mt-5 text-xl font-extrabold text-[#101828]">Logo Resmi RISE</h4>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#101828]/85">{{ $about['logo']['lead'] }}</p>
                </div>
            </div>

            {{-- Kolom Kanan: 3 Card Filosofi Terpisah Seukuran Card Kiri (Scroll Ke Bawah Per Card) --}}
            @php
                $logoFragments = [
                    'rise-community/logo/filosofi-matahari.png',
                    'rise-community/logo/filosofi-anak-tangga.png',
                    'rise-community/logo/filosofi-figur-manusia.png',
                ];
            @endphp
            <div class="space-y-6 lg:space-y-24">
                @foreach($about['logo']['items'] as $idx => $item)
                    <div data-filosofi-card class="rise-holo-logo relative overflow-hidden flex min-h-[260px] flex-col justify-center rounded-2xl border-0 bg-gradient-to-br from-[#F3C81A] to-[#DC9F00] p-8 text-[#101828] lg:h-[360px]">
                        <div class="relative z-10">
                            <div class="flex h-28 sm:h-32 items-center">
                                <img src="{{ Storage::url($logoFragments[$idx] ?? 'rise-community/logo/rise-logo.png') }}"
                                     alt="Simbol {{ $item['title'] }}"
                                     class="h-24 w-24 sm:h-28 sm:w-28 object-contain drop-shadow-[0_2px_8px_rgba(16,24,40,0.28)]">
                            </div>
                            <h4 class="mt-5 text-xl font-extrabold text-[#101828]">{{ $item['title'] }}</h4>
                            <p class="mt-2.5 text-sm leading-relaxed text-[#101828]/85">{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
