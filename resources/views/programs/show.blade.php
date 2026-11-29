@extends('layouts.app')

@section('title', $program->title . ' — Rise Community')

@section('content')
<section class="bg-white pt-28 pb-14">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <a href="{{ route('programs.index') }}"
           class="inline-flex items-center gap-2 text-xs font-semibold text-[#003EC3] hover:underline">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            <span>Kembali ke Programs</span>
        </a>

        <div class="mt-5">
            <span class="inline-block rounded-full bg-[#FED804] px-3 py-1 text-xs font-bold text-[#101828]">
                {{ $program->category }}
            </span>
        </div>

        <h1 class="mt-4 text-3xl font-extrabold leading-tight text-[#101828] sm:text-4xl">
            {{ $program->title }}
        </h1>

        <p class="mt-3 text-base text-slate-600">{{ $program->description }}</p>

        <div class="mt-8 overflow-hidden rounded-2xl bg-slate-100">
            <img src="{{ $program->image ? Storage::url($program->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                 alt="{{ $program->title }}"
                 class="max-h-[460px] w-full object-cover">
        </div>

        <div class="mt-8 space-y-4 text-base leading-relaxed text-slate-700">
            {!! nl2br(e($program->content ?: $program->description)) !!}
        </div>
    </div>
</section>

@if($relatedPrograms->isNotEmpty())
<section class="bg-[#F5F8FC] py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-extrabold text-[#101828]">Program Lainnya</h2>
        <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach($relatedPrograms as $item)
                <a href="{{ route('programs.show', $item->slug) }}" class="group overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:-translate-y-1">
                    <img src="{{ $item->image ? Storage::url($item->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                         alt="{{ $item->title }}"
                         class="h-44 w-full object-cover">
                    <div class="p-5">
                        <span class="text-xs font-bold text-[#003EC3]">{{ $item->category }}</span>
                        <h3 class="mt-1 font-bold text-[#101828] group-hover:text-[#003EC3]">{{ $item->title }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
