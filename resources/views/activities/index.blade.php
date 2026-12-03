@extends('layouts.app')

@section('title', 'Rekam Jejak Kegiatan — Rise Community')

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
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($activities as $activity)
                <article data-no-aos class="overflow-hidden rounded-xl border border-slate-200/80 bg-white transition hover:-translate-y-1">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-slate-100">
                        <img src="{{ Storage::url($activity->image) }}"
                             alt="{{ $activity->title }}"
                             class="h-full w-full object-cover">
                    </div>
                    <div class="p-6">
                        @if($activity->event_date)
                            <p class="text-xs font-medium text-slate-500">
                                {{ \Carbon\Carbon::parse($activity->event_date)->format('d M Y') }}
                            </p>
                        @endif
                        <h2 class="mt-1.5 text-lg font-bold text-[#101828]">{{ $activity->title }}</h2>
                        @if($activity->description)
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $activity->description }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-3 rounded-xl border border-slate-200 bg-white p-12 text-center text-slate-500">
                    Belum ada dokumentasi kegiatan yang diunggah melalui panel admin.
                </div>
            @endforelse
        </div>
    </div>
</section>
</div>
</div>
@endsection
