@extends('layouts.app')

@section('title', 'Kenali Tim Kami | Rise Community')

@section('content')
@php
    $defaultDivisions = [
        'Fullstack Developer',
        'Media Kreatif',
        'RC News',
        'Event',
        'Public Relations',
        'Community Development',
    ];

    $extraDivisions = $groupedMembers->keys()
        ->reject(fn ($name) => blank($name) || in_array($name, array_merge(['Umum', 'Tim Inti'], $defaultDivisions), true))
        ->values()
        ->all();

    $divisions = array_merge($defaultDivisions, $extraDivisions);

    $pembinaMembers = $members
        ->filter(fn ($m) => strcasecmp(trim((string) $m->jabatan), 'Pembina') === 0)
        ->values();

    $mentorMembers = $members
        ->filter(fn ($m) => strcasecmp(trim((string) $m->jabatan), 'Mentor') === 0)
        ->values();

    $coreTeamMembers = $pembinaMembers->merge($mentorMembers)->unique('id')->values();

    $divisionIcons = [
        'Fullstack Developer' => 'code-2',
        'Full Stack Developer' => 'code-2',
        'Media Kreatif' => 'palette',
        'RC News' => 'newspaper',
        'Event' => 'calendar',
        'Acara' => 'calendar',
        'Public Relations' => 'megaphone',
        'Community Development' => 'users',
    ];
@endphp

<div data-team-page class="rise-org-canvas relative overflow-hidden">
@include('team.partials.org-backdrop')
{{-- Pesan Error jika gagal memuat halaman anggota --}}
<div data-team-error
     role="alert"
     class="relative z-10 hidden border-b border-red-200 bg-red-50/95 pt-24 pb-4">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <p class="text-sm font-semibold text-red-800">
            Gagal memuat data anggota. Silakan periksa koneksi Anda dan coba lagi.
        </p>
        <button type="button"
                data-team-error-close
                class="cursor-pointer rounded-lg border border-red-200 bg-white px-3 py-1 text-xs font-bold text-red-800 transition hover:bg-red-100">
            Tutup
        </button>
    </div>
</div>

<section class="relative z-10 pt-28 pb-6">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="inline-flex items-center gap-2">
            <span class="h-3.5 w-1 rounded-full bg-[#FED804]" aria-hidden="true"></span>
            <span class="text-xs font-extrabold tracking-[0.16em] text-[#0B2559] uppercase">TIM KAMI</span>
        </div>
        <h1 class="mt-3 text-3xl font-extrabold text-[#101828] sm:text-4xl">Kenali Tim Kami</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
            Struktur pengurus, koordinator, mentor, dan anggota divisi di balik Rise Community.
        </p>
    </div>
</section>

{{-- BAGIAN TIM INTI --}}
<section class="relative z-10 py-10 md:py-12" aria-labelledby="tim-inti-heading">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="mx-auto h-1 w-10 rounded-full bg-[#FED804]" aria-hidden="true"></div>
            <h2 id="tim-inti-heading" class="mt-3 text-2xl font-extrabold tracking-tight text-[#101828] uppercase sm:text-3xl">
                Tim Inti
            </h2>
        </div>

        <div class="mx-auto mt-10 max-w-md">
            <a href="{{ route('team.core') }}"
               data-team-card
               class="rise-holo-team-dark group relative flex w-full flex-col overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-[#0B2559] to-[#101828] p-6 text-left transition-[transform,box-shadow,border-color] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1.5 hover:border-[#FED804]/50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FED804]">
                <div class="relative z-10 flex w-full flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-4">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/10 text-[#FED804] ring-1 ring-white/15">
                                <i data-lucide="users" class="h-7 w-7"></i>
                            </span>
                            <span class="rounded-full bg-white/12 px-3 py-1 text-xs font-bold text-[#FED804]">
                                {{ $coreTeamMembers->count() }} Anggota
                            </span>
                        </div>

                        <h3 class="mt-5 text-lg font-extrabold text-white">
                            Tim Inti Rise Community
                        </h3>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-white/15 pt-3.5 text-xs font-bold text-slate-200">
                        <span>Lihat Anggota Tim Inti</span>
                        <i data-lucide="arrow-right" class="h-4 w-4 text-[#FED804] transition-transform duration-300 ease-out group-hover:translate-x-1"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

{{-- BAGIAN DIVISI --}}
<section class="relative z-10 pt-6 pb-14 md:pt-8 md:pb-18" aria-labelledby="divisi-heading">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="mx-auto h-1 w-10 rounded-full bg-[#FED804]" aria-hidden="true"></div>
            <h2 id="divisi-heading" class="mt-3 text-2xl font-extrabold tracking-tight text-[#101828] uppercase sm:text-3xl">
                Divisi
            </h2>
        </div>

        <div class="mt-10 grid grid-cols-1 items-stretch gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($divisions as $divisionName)
                @php
                    $divMembers = $groupedMembers->get($divisionName, collect());
                    $iconName = $divisionIcons[$divisionName] ?? 'layers';
                    $slugId = \Illuminate\Support\Str::slug($divisionName);
                @endphp
                <a href="{{ route('team.show', $slugId) }}"
                   data-team-card
                   class="rise-holo-team-dark group relative flex h-full w-full flex-col overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-[#0B2559] to-[#101828] p-6 text-left transition-[transform,box-shadow,border-color] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1.5 hover:border-[#FED804]/50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FED804]">
                    <div class="relative z-10 flex h-full w-full flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/10 text-[#FED804] ring-1 ring-white/15">
                                    <i data-lucide="{{ $iconName }}" class="h-7 w-7"></i>
                                </span>
                                <span class="rounded-full bg-white/12 px-3 py-1 text-xs font-bold text-[#FED804]">
                                    {{ $divMembers->count() }} Anggota
                                </span>
                            </div>

                            <h3 class="mt-5 text-lg font-extrabold text-white">
                                {{ $divisionName }}
                            </h3>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-white/15 pt-3.5 text-xs font-bold text-slate-200">
                            <span>Lihat Anggota Divisi</span>
                            <i data-lucide="arrow-right" class="h-4 w-4 text-[#FED804] transition-transform duration-300 ease-out group-hover:translate-x-1"></i>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
</div>
@endsection
