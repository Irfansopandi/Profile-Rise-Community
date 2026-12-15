@extends('layouts.app')

@section('title', 'Tim Inti Rise Community | Rise Community')

@section('content')
<div class="rise-org-canvas relative overflow-hidden">
@include('team.partials.org-backdrop')
<section class="relative z-10 pt-28 pb-6">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <a href="{{ route('team.index') }}"
           class="group inline-flex items-center gap-2 text-sm font-bold text-[#101828]">
            <i data-lucide="arrow-left" class="h-4 w-4 transition-transform duration-200 group-hover:-translate-x-1.5"></i>
            <span>Kembali ke Tim Kami</span>
        </a>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="h-8 w-1.5 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                <div>
                    <h1 class="text-3xl font-extrabold text-[#101828] sm:text-4xl">
                        Tim Inti Rise Community
                    </h1>
                    <p class="mt-1.5 text-sm text-slate-600 sm:text-base">
                        Struktur Pembina dan Mentor divisi di Rise Community.
                    </p>
                </div>
            </div>

            <span class="rounded-full bg-[#F1F5F9] px-4 py-1.5 text-xs font-bold text-[#0B2559]">
                {{ $coreTeamMembers->count() }} Anggota
            </span>
        </div>
    </div>
</section>

<section class="relative z-10 pt-4 pb-14 md:pb-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div data-team-detail-stage class="rise-team-panel relative overflow-hidden rounded-2xl border border-[#0B2559]/12 bg-[#CFE0F7]/45 p-6 backdrop-blur-sm sm:p-10">
            @include('team.partials.loading-overlay')
            @if($coreTeamMembers->isNotEmpty())
                <div class="relative z-10 flex flex-col items-center">
                    {{-- Tier 1: Pembina --}}
                    @if($pembinaMembers->isNotEmpty())
                        <div class="flex w-full flex-wrap justify-center gap-5 sm:gap-6">
                            @foreach($pembinaMembers as $member)
                                @include('team.partials.member-card', [
                                    'member' => $member,
                                    'showNim' => false,
                                    'showKampus' => false,
                                    'surfaceClass' => 'bg-white',
                                ])
                            @endforeach
                        </div>
                    @endif

                    {{-- Garis penghubung vertikal Pembina -> Mentor --}}
                    @if($pembinaMembers->isNotEmpty() && $mentorMembers->isNotEmpty())
                        @include('team.partials.tier-connector', [
                            'hasBranches' => $mentorMembers->count() > 1,
                        ])
                    @endif

                    {{-- Tier 2: Mentor --}}
                    @if($mentorMembers->isNotEmpty())
                        <div class="flex w-full flex-wrap justify-center gap-5 sm:gap-6">
                            @foreach($mentorMembers as $member)
                                @include('team.partials.member-card', [
                                    'member' => $member,
                                    'divisionTag' => !in_array($member->divisi, ['Umum', 'Tim Inti'], true) ? $member->divisi : null,
                                    'surfaceClass' => 'bg-white',
                                ])
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <p class="relative z-10 py-8 text-center text-sm text-slate-600">
                    Belum ada anggota Tim Inti yang terdaftar di database.
                </p>
            @endif
        </div>
    </div>
</section>
</div>
@endsection
