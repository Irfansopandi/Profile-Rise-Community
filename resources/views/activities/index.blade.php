@extends('layouts.app')

@section('title', 'Rekam Jejak Kegiatan | Rise Community')

@section('content')
<div class="rise-org-canvas relative overflow-hidden">
@include('team.partials.org-backdrop')
<div class="relative z-10">
<section class="pt-28 pb-6">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="inline-flex items-center gap-2">
            <span class="h-3.5 w-1 rounded-full bg-[#FED804]" aria-hidden="true"></span>
            <span class="text-xs font-extrabold tracking-[0.16em] text-[#0B2559] uppercase">KEGIATAN</span>
        </div>
        <h1 class="mt-3 text-3xl font-extrabold text-[#101828] sm:text-4xl">Rekam Jejak Kegiatan</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
            Dokumentasi seminar, workshop, kegiatan divisi, dan kolaborasi Rise Community.
        </p>
    </div>
</section>

<section class="pt-6 pb-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-stretch gap-7 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($activities as $activity)
                @php
                    $activityCategory = $activity->getAttribute('category');
                    $activityLocation = $activity->getAttribute('location');
                @endphp
                <article data-no-aos class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E8F0] bg-[#F1F5F9] text-[#101828] shadow-xs transition-[transform,box-shadow,border-color,background-color] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1 hover:border-[#CBD5E1] hover:bg-[#EAF0F6] hover:shadow-[0_20px_40px_-16px_rgba(16,24,40,0.12)]">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
                        <img src="{{ Storage::url($activity->image) }}"
                             alt="{{ $activity->title }}"
                             loading="lazy"
                             class="h-full w-full object-cover transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.035]">
                    </div>
                    <div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
                        <div>
                            @if(filled($activity->event_date) || filled($activityCategory))
                                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                    @if(filled($activity->event_date))
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#0B2559]/[0.08] px-3 py-1 text-[11px] font-bold text-[#0B2559]">
                                            <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                            <span>{{ \Carbon\Carbon::parse($activity->event_date)->translatedFormat('d M Y') }}</span>
                                        </span>
                                    @endif

                                    @if(filled($activityCategory))
                                        <span class="inline-flex items-center rounded-full bg-[#FED804]/30 px-3 py-1 text-[11px] font-bold tracking-wide text-[#101828] uppercase">
                                            {{ $activityCategory }}
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <h2 class="text-lg font-extrabold leading-snug text-[#101828] line-clamp-2">
                                {{ $activity->title }}
                            </h2>

                            @if($activity->description)
                                <p class="mt-2 text-sm leading-relaxed text-slate-600 line-clamp-3">
                                    {{ $activity->description }}
                                </p>
                            @endif
                        </div>

                        @if(filled($activityLocation))
                            <div class="mt-4 flex items-center gap-2.5 rounded-xl border border-[#E2E8F0] bg-white/85 px-3 py-2 text-xs text-slate-600">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-[#0B2559]/[0.07] text-[#0B2559]">
                                    <i data-lucide="map-pin" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                </span>
                                <span class="truncate font-medium">{{ $activityLocation }}</span>
                            </div>
                        @else
                            <div class="mt-5 flex items-center gap-2 border-t border-dashed border-slate-300/80 pt-3.5">
                                <span class="h-1 w-8 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                                <span class="text-[11px] font-bold tracking-wider text-[#0B2559]/70 uppercase">Dokumentasi RISE</span>
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-[#E2E8F0] bg-[#F1F5F9] p-12 text-center text-slate-500">
                    Belum ada dokumentasi kegiatan yang diunggah melalui panel admin.
                </div>
            @endforelse
        </div>
    </div>
</section>
</div>
</div>
@endsection
