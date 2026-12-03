@php
    $mainActivity = $activities->get(0);
    $subActivity1 = $activities->get(1);
    $subActivity2 = $activities->get(2);
@endphp

<section class="rise-org-canvas relative z-20 py-16 md:py-20 reveal-section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:items-start">
            {{-- Left Half: Kegiatan Kami --}}
            <div class="lg:col-span-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="text-2xl font-extrabold leading-tight text-[#101828] sm:whitespace-nowrap">
                            Rekam Jejak Kegiatan
                        </h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                            Sekilas dokumentasi kegiatan dan momen berkesan komunitas kami.
                        </p>
                    </div>

                    <a href="{{ route('activities.index') }}"
                       class="group inline-flex shrink-0 items-center gap-2 text-xs font-bold text-[#101828] sm:text-sm">
                        <span>Lihat Semua Kegiatan</span>
                        <i data-lucide="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1.5"></i>
                    </a>
                </div>

                {{-- 1 Main Photo + 2 Supporting Photos --}}
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="h-52 overflow-hidden rounded-xl bg-slate-100">
                        <img src="{{ $mainActivity?->image ? Storage::url($mainActivity->image) : Storage::url('rise-community/hero/hero-community.jpg') }}"
                             alt="{{ $mainActivity->title ?? 'Dokumentasi Rise Community' }}"
                             class="h-full w-full object-cover">
                    </div>
                    <div class="grid h-52 grid-rows-2 gap-3">
                        <div class="overflow-hidden rounded-xl bg-slate-100">
                            <img src="{{ $subActivity1?->image ? Storage::url($subActivity1->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                                 alt="{{ $subActivity1->title ?? 'Workshop Rise Community' }}"
                                 class="h-full w-full object-cover">
                        </div>
                        <div class="overflow-hidden rounded-xl bg-slate-100">
                            <img src="{{ $subActivity2?->image ? Storage::url($subActivity2->image) : Storage::url('rise-community/about/about-together.jpg') }}"
                                 alt="{{ $subActivity2->title ?? 'Kebersamaan Rise Community' }}"
                                 class="h-full w-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Half: Tim Kami --}}
            <div class="lg:col-span-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="text-2xl font-extrabold leading-tight text-[#101828] sm:whitespace-nowrap">
                            Kenali Tim Kami
                        </h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                            Tim berdedikasi di balik pertumbuhan Rise Community.
                        </p>
                    </div>

                    <a href="{{ route('team.index') }}"
                       class="group inline-flex shrink-0 items-center gap-2 text-xs font-bold text-[#101828] sm:text-sm">
                        <span>Lihat Semua Tim</span>
                        <i data-lucide="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1.5"></i>
                    </a>
                </div>

                @if($teamMembers->isNotEmpty())
                    @php
                        $repeatCount = $teamMembers->count() < 4 ? (int) ceil(4 / $teamMembers->count()) : 1;
                    @endphp
                    <div class="rise-team-marquee-viewport mt-6 py-2">
                        <div class="rise-team-marquee-track">
                            @for($copy = 0; $copy < 2; $copy++)
                                <div class="flex shrink-0 items-stretch gap-4 pr-4 {{ $copy === 1 ? 'rise-team-marquee-clone' : '' }}"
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
                                               @if($copy === 1) tabindex="-1" @endif
                                               class="block w-[240px] shrink-0 transition-transform duration-300 hover:-translate-y-1 sm:w-[270px]">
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
                    <div class="mt-6 flex h-52 items-center justify-center rounded-xl border border-slate-200 bg-[#F5F8FC] p-5 text-center text-xs text-slate-500">
                        Data Tim Inti belum tersedia. Tambahkan anggota melalui Dashboard Admin.
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
