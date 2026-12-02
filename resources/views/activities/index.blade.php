@extends('layouts.app')

@section('title', 'Rekam Jejak Kegiatan — Rise Community')

@section('content')
<section class="bg-white pt-28 pb-10 border-b border-slate-200/80">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-[#101828] sm:text-4xl">Rekam Jejak Kegiatan</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
            Dokumentasi seminar, workshop, kegiatan divisi, dan kolaborasi Rise Community.
        </p>
    </div>
</section>

<section class="bg-[#F5F8FC] py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($activities as $activity)
                <article class="overflow-hidden rounded-xl border border-slate-200/80 bg-white transition hover:-translate-y-1">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-slate-100">
                        <img src="{{ Storage::url($activity->image) }}"
                             alt="{{ $activity->title }}"
                             class="h-full w-full object-cover">
                    </div>
                    <div class="p-6">
                        @if($activity->event_date)
                            <p class="text-xs font-semibold text-[#003EC3]">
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
@endsection
