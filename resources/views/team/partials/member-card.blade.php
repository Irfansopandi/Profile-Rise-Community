@php
    $roleLabel = $roleLabel ?? $member->jabatan;
    $divisionTag = $divisionTag ?? null;
    $showNim = $showNim ?? true;
    $showKampus = $showKampus ?? true;
    $surfaceClass = $surfaceClass ?? 'bg-[#F5F8FC]';

    $initials = collect(preg_split('/\s+/', trim((string) $member->nama)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<article class="rise-holo-team relative flex w-full max-w-[270px] flex-col items-center overflow-hidden rounded-2xl border border-[#E2E8F0] px-5 py-4 text-center {{ $surfaceClass }}">
    <div data-no-aos class="relative z-10 flex w-full flex-col items-center">
        {{-- 1. Jabatan (selalu di atas foto) --}}
        <div class="flex min-h-[26px] flex-col items-center justify-center">
            <span class="inline-block rounded-full border border-[#E2E8F0] bg-white/90 px-3 py-0.5 text-[11px] font-bold tracking-wider text-[#0B2559] uppercase">
                {{ $roleLabel }}
            </span>
            @if(filled($divisionTag))
                <span class="mt-1 text-[11px] font-medium text-slate-500">
                    {{ $divisionTag }}
                </span>
            @endif
        </div>

        {{-- 2. Foto Anggota --}}
        <div class="mt-2.5 aspect-[4/3] w-full overflow-hidden rounded-xl bg-[#F1F5F9]">
            @if(filled($member->photo))
                <img src="{{ Storage::url($member->photo) }}"
                     alt="{{ $member->nama }}"
                     loading="lazy"
                     class="h-full w-full object-cover object-top">
            @else
                <div class="flex h-full w-full items-center justify-center text-2xl font-extrabold text-[#0B2559]" aria-hidden="true">
                    {{ $initials !== '' ? $initials : '?' }}
                </div>
            @endif
        </div>

        {{-- 3. Nama Anggota --}}
        <h4 class="mt-3 text-base font-extrabold leading-snug text-[#101828]">
            {{ $member->nama }}
        </h4>

        {{-- 4. NIM (tidak ditampilkan untuk Pembina) --}}
        @if($showNim && filled($member->nim))
            <p class="mt-0.5 text-xs font-medium text-slate-600 tabular-nums">
                {{ $member->nim }}
            </p>
        @endif

        {{-- 5. Asal Kampus --}}
        @if($showKampus && filled($member->kampus))
            <p class="mt-0.5 text-xs text-slate-500">
                {{ $member->kampus }}
            </p>
        @endif
    </div>
</article>
