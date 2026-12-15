{{-- APA ITU RISE (Foto Kiri, Teks Kanan) --}}
<section class="rise-org-canvas pt-28 pb-16" aria-labelledby="apa-itu">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            {{-- Kiri: Komposisi Foto Asimetris --}}
            <div class="relative lg:col-span-5">
                <div class="relative pb-10 pr-6">
                    <div class="absolute -left-3 -top-3 h-32 w-32 rounded-xl bg-[#FED804]"></div>
                    <img src="{{ Storage::url('rise-community/about/about-together.jpg') }}"
                         alt="Kebersamaan anggota Rise Community"
                         class="relative z-10 h-72 w-full rounded-xl object-cover shadow-sm">
                    <img src="{{ Storage::url('rise-community/about/about-workshop.jpg') }}"
                         alt="Kegiatan workshop Rise Community"
                         class="absolute bottom-0 right-0 z-20 h-36 w-52 rounded-xl border-4 border-white object-cover shadow-md">
                </div>
            </div>

            {{-- Kanan: Teks Apa Itu RISE Community? --}}
            <div class="lg:col-span-7">
                <h2 id="apa-itu" class="text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['what']['title'] }}</h2>
                <p class="mt-3 text-slate-600">{{ $about['what']['lead'] }}</p>

                <div class="mt-7 border-l-4 border-[#101828] pl-5">
                    <p class="text-lg font-bold leading-relaxed text-[#101828] md:text-xl">
                        {{ $about['what']['statement'] }}
                    </p>
                    <p class="mt-3 text-sm text-slate-600">{{ $about['what']['note'] }}</p>
                </div>

                <ul class="mt-7 flex flex-wrap gap-3">
                    @foreach ($about['what']['pillars'] as $pillar)
                        <li class="inline-flex items-center rounded-full bg-[#0B2559]/[0.08] px-5 py-2 text-xs font-bold uppercase tracking-wide text-[#0B2559]">
                            {{ $pillar }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- MENGAPA RISE HADIR (Editorial List, Tanpa Card & Tanpa Nomor) --}}
<section class="rise-org-canvas py-16" aria-labelledby="mengapa">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 id="mengapa" class="text-2xl font-extrabold text-[#101828] md:text-3xl lg:whitespace-nowrap">{{ $about['why']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-slate-600">{{ $about['why']['lead'] }}</p>

        <div class="mt-8 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-start">
            <div class="lg:col-span-5">
                <blockquote class="border-l-4 border-[#101828] pl-4 text-base font-semibold leading-relaxed text-[#101828]">
                    {{ $about['why']['highlight'] }}
                </blockquote>
                <div class="mt-6 overflow-hidden rounded-xl border border-slate-200/80 shadow-sm">
                    <img src="{{ Storage::url('rise-community/hero/hero-community.jpg') }}"
                         alt="Mahasiswa berkolaborasi di Rise Community"
                         class="h-56 w-full object-cover">
                </div>
            </div>

            <div class="divide-y divide-slate-200 lg:col-span-7">
                @php $whyIcons = ['sparkles', 'award', 'share-2']; @endphp
                @foreach ($about['why']['items'] as $idx => $item)
                    <div class="flex items-start gap-4 py-6 first:pt-0 last:pb-0">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#101828] text-[#FED804]">
                            <i data-lucide="{{ $whyIcons[$idx] ?? 'check' }}" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-[#101828]">{{ $item['title'] }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
