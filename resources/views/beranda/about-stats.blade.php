{{-- Floating Community Statistics (Tengah-tengah Perbatasan Hero & About Us) --}}
<div class="relative z-30 -mt-16 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-6">
        @php
            $statCards = [
                ['icon' => 'users', 'value' => $stats['members'], 'label' => 'Members'],
                ['icon' => 'calendar', 'value' => $stats['activities'], 'label' => 'Activities'],
                ['icon' => 'gem', 'value' => $stats['programs'], 'label' => 'Programs'],
                ['icon' => 'handshake', 'value' => $stats['collaborations'], 'label' => 'Collaborations'],
            ];
        @endphp
        @foreach($statCards as $stat)
            <div class="relative overflow-hidden flex min-h-[124px] items-center justify-between rounded-2xl border border-[#e5c200]/40 bg-[#FED804] px-6 py-6 shadow-lg transition hover:-translate-y-1">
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
        {{-- 3-Area About Us Editorial Layout (Preserved Approved Composition) --}}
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
                    Building Connections,<br>
                    Creating Impact.
                </h2>

                <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    {{ $about['what']['statement'] }}
                </p>
                <p class="mt-2 text-xs font-semibold text-[#101828]">
                    {{ $about['what']['note'] }}
                </p>

                <div class="mt-6">
                    <a href="{{ route('about') }}"
                       class="inline-flex items-center gap-2 rounded-full bg-[#FED804] px-6 py-2.5 text-sm font-bold text-[#101828] transition hover:bg-[#ffe135]">
                        <span>Learn More</span>
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>

            {{-- Right: Mengapa RISE Community Hadir? (3 Alasan Resmi) --}}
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

        {{-- Filosofi Logo Showcase --}}
        <div class="mt-12 rounded-2xl border border-slate-200/80 bg-[#F5F8FC] p-6 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-4">
                <h3 class="text-lg font-extrabold text-[#101828]">{{ $about['logo']['title'] }}</h3>
                <a href="{{ route('about') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#101828] hover:underline">
                    <span>Profil Lengkap</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>

            <div class="pt-6">
                <div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-12">
                    <div class="flex flex-col items-center justify-center rounded-xl bg-white p-6 text-center lg:col-span-4 border border-slate-200/70">
                        <img src="{{ Storage::url('rise-community/logo/rise-logo.png') }}"
                             alt="Logo Resmi Rise Community"
                             class="h-28 w-auto object-contain">
                        <h4 class="mt-4 text-base font-bold text-[#101828]">Logo Resmi RISE Community</h4>
                        <p class="mt-1 text-xs text-slate-500">{{ $about['logo']['lead'] }}</p>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 lg:col-span-8">
                        @php
                            $logoFragments = [
                                'rise-community/logo/filosofi-matahari.png',
                                'rise-community/logo/filosofi-anak-tangga.png',
                                'rise-community/logo/filosofi-figur-manusia.png',
                            ];
                        @endphp
                        @foreach($about['logo']['items'] as $idx => $item)
                            <div class="flex h-full flex-col justify-between rounded-xl bg-white p-5 border border-slate-200/70">
                                <div>
                                    <div class="h-12 w-12 overflow-hidden rounded-xl bg-[#F5F8FC] p-1.5">
                                        <img src="{{ Storage::url($logoFragments[$idx] ?? 'rise-community/logo/rise-logo.png') }}"
                                             alt="Simbol {{ $item['title'] }}"
                                             class="h-full w-full object-contain">
                                    </div>
                                    <h4 class="mt-4 text-sm font-bold text-[#101828]">{{ $item['title'] }}</h4>
                                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $item['text'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
