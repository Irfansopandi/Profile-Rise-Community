@php
    $featuredActivities = $activities->take(5)->values();
    $mainActivity = $featuredActivities->get(0);
    $supportingActivities = $featuredActivities->slice(1, 4)->values();
    $fallbackPhotos = [
        'rise-community/about/about-workshop.jpg',
        'rise-community/about/about-together.jpg',
        'rise-community/hero/hero-community.jpg',
        'rise-community/about/about-workshop.jpg',
    ];
@endphp

{{-- Section 1: Rekam Jejak Kegiatan (Bento Gallery 5 Foto Estetik) --}}
<section class="rise-org-canvas relative z-20 py-16 md:py-20 reveal-section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-3xl font-extrabold leading-tight text-[#101828] sm:text-4xl">
                    Rekam Jejak Kegiatan
                </h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                    Sekilas dokumentasi kegiatan dan momen berkesan komunitas kami.
                </p>
            </div>

            <a href="{{ route('activities.index') }}"
               class="group inline-flex shrink-0 items-center gap-2 text-sm font-bold text-[#101828]">
                <span>Lihat Semua Kegiatan</span>
                <i data-lucide="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1.5"></i>
            </a>
        </div>

        {{-- Bento Gallery Estetik Maks. 5 Foto: 1 Foto Utama (Kiri) + 4 Grid 2x2 (Kanan) --}}
        <div class="mt-10 grid grid-cols-12 gap-4 lg:h-[440px]">
            {{-- Foto Utama --}}
            <a href="{{ route('activities.index') }}"
               class="group relative col-span-12 h-72 overflow-hidden rounded-2xl bg-slate-200 shadow-sm ring-1 ring-[#0B2559]/[0.08] will-change-transform transition-[transform,box-shadow] duration-[650ms] ease-[cubic-bezier(0.16,1,0.3,1)] hover:-translate-y-1.5 hover:shadow-[0_24px_48px_-16px_rgba(16,24,40,0.24)] lg:col-span-6 lg:h-full">
                <img src="{{ $mainActivity?->image ? Storage::url($mainActivity->image) : Storage::url('rise-community/hero/hero-community.jpg') }}"
                     alt="{{ $mainActivity->title ?? 'Dokumentasi Rise Community' }}"
                     loading="lazy"
                     class="h-full w-full object-cover will-change-transform transition-transform duration-[900ms] ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:scale-[1.055]">
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#101828]/90 via-[#101828]/25 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-5 sm:p-7 text-white transition-transform duration-[650ms] ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:-translate-y-0.5">
                    @if($mainActivity?->event_date)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-[11px] font-bold tracking-wide text-[#FED804] backdrop-blur-md">
                            <i data-lucide="calendar" class="h-3 w-3" aria-hidden="true"></i>
                            <span>{{ \Carbon\Carbon::parse($mainActivity->event_date)->translatedFormat('d M Y') }}</span>
                        </span>
                    @endif
                    <h3 class="mt-2.5 text-lg font-extrabold leading-snug transition-colors duration-500 group-hover:text-[#FED804] sm:text-xl line-clamp-2">
                        {{ $mainActivity->title ?? 'Dokumentasi Rise Community' }}
                    </h3>
                    @if(filled($mainActivity?->description))
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-200/90 sm:text-sm line-clamp-2">
                            {{ $mainActivity->description }}
                        </p>
                    @endif
                </div>
            </a>

            {{-- 4 Foto Pendukung (Grid 2x2) --}}
            <div class="col-span-12 grid grid-cols-2 gap-4 lg:col-span-6 lg:h-full lg:grid-rows-2">
                @for($i = 0; $i < 4; $i++)
                    @php
                        $act = $supportingActivities->get($i);
                        $imgPath = $act?->image ?: ($fallbackPhotos[$i] ?? 'rise-community/about/about-workshop.jpg');
                    @endphp
                    <a href="{{ route('activities.index') }}"
                       class="group relative h-44 overflow-hidden rounded-2xl bg-slate-200 shadow-sm ring-1 ring-[#0B2559]/[0.08] will-change-transform transition-[transform,box-shadow] duration-[650ms] ease-[cubic-bezier(0.16,1,0.3,1)] hover:-translate-y-1.5 hover:shadow-[0_22px_42px_-14px_rgba(16,24,40,0.22)] lg:h-full">
                        <img src="{{ Storage::url($imgPath) }}"
                             alt="{{ $act->title ?? 'Dokumentasi Kegiatan Rise Community' }}"
                             loading="lazy"
                             class="h-full w-full object-cover will-change-transform transition-transform duration-[900ms] ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:scale-[1.06]">
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#101828]/85 via-[#101828]/20 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-3.5 sm:p-4 text-white transition-transform duration-[650ms] ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:-translate-y-0.5">
                            @if($act?->event_date)
                                <span class="text-[10px] font-bold tracking-wide text-[#FED804] uppercase">
                                    {{ \Carbon\Carbon::parse($act->event_date)->translatedFormat('d M Y') }}
                                </span>
                            @endif
                            <p class="mt-0.5 text-xs font-bold leading-snug transition-colors duration-500 group-hover:text-[#FED804] sm:text-sm line-clamp-2">
                                {{ $act->title ?? 'Kegiatan Rise Community' }}
                            </p>
                        </div>
                    </a>
                @endfor
            </div>
        </div>
    </div>
</section>

{{-- Section 2: Kenali Tim Kami (Full Width Marquee dengan Fokus Tengah) --}}
<section class="rise-org-canvas relative z-20 py-16 md:py-20 reveal-section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-3xl font-extrabold leading-tight text-[#101828] sm:text-4xl">
                    Kenali Tim Kami
                </h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                    Tim berdedikasi di balik pertumbuhan Rise Community.
                </p>
            </div>

            <a href="{{ route('team.index') }}"
               class="group inline-flex shrink-0 items-center gap-2 text-sm font-bold text-[#101828]">
                <span>Lihat Semua Tim</span>
                <i data-lucide="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1.5"></i>
            </a>
        </div>

        @if($teamMembers->isNotEmpty())
            @php
                $repeatCount = $teamMembers->count() < 4 ? (int) ceil(4 / $teamMembers->count()) : 1;
            @endphp
            <div data-team-marquee-viewport class="rise-team-marquee-viewport mt-10 py-4">
                <div class="rise-team-marquee-track">
                    @for($copy = 0; $copy < 2; $copy++)
                        <div class="flex shrink-0 items-stretch gap-5 pr-5 {{ $copy === 1 ? 'rise-team-marquee-clone' : '' }}"
                             @if($copy === 1) aria-hidden="true" @endif>
                            @for($rep = 0; $rep < $repeatCount; $rep++)
                                @foreach($teamMembers as $member)
                                    @php
                                        $isPembina = strcasecmp(trim((string) $member->jabatan), 'Pembina') === 0;
                                        $hasDivision = filled($member->divisi) && !in_array($member->divisi, ['Umum', 'Tim Inti'], true);
                                        $memberUrl = $isPembina || !$hasDivision
                                            ? route('team.core')
                                            : route('team.show', \Illuminate\Support\Str::slug($member->divisi));
                                    @endphp
                                    <a href="{{ $memberUrl }}"
                                       data-team-marquee-item
                                       @if($copy === 1) tabindex="-1" @endif
                                       class="block w-[240px] shrink-0 sm:w-[270px]">
                                        @include('team.partials.member-card', [
                                            'member' => $member,
                                            'divisionTag' => !$isPembina && $hasDivision ? $member->divisi : null,
                                            'showNim' => !$isPembina,
                                            'showKampus' => !$isPembina,
                                            'surfaceClass' => 'bg-white h-full',
                                        ])
                                    </a>
                                @endforeach
                            @endfor
                        </div>
                    @endfor
                </div>
            </div>
        @else
            <div class="mt-10 flex h-52 items-center justify-center rounded-2xl border border-[#E2E8F0] bg-[#F1F5F9] p-6 text-center text-sm text-slate-500">
                Data Tim Inti belum tersedia. Tambahkan anggota melalui Dashboard Admin.
            </div>
        @endif
    </div>
</section>
