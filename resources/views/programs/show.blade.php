@extends('layouts.app')

@section('title', $program->title . ' — Rise Community')

@section('content')
<div class="rise-org-canvas relative overflow-x-clip">
@include('team.partials.org-backdrop')
<div class="relative z-10">
<section class="pt-28 pb-14">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <a href="{{ route('programs.index') }}"
           class="group inline-flex items-center gap-2 text-sm font-bold text-[#101828]">
            <i data-lucide="arrow-left" class="h-4 w-4 transition-transform duration-200 group-hover:-translate-x-1.5"></i>
            <span>Kembali ke Programs</span>
        </a>

        <article data-no-aos class="mt-6 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-[0_24px_54px_-16px_rgba(16,24,40,0.18)]">
            <div class="relative overflow-hidden bg-slate-100">
                <img src="{{ $program->image ? Storage::url($program->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                     alt="{{ $program->title }}"
                     class="max-h-[460px] w-full object-cover">
                @if(filled($program->category))
                    <span class="absolute left-4 top-4 z-10 rounded-full border-0 bg-white/75 px-3.5 py-1 text-xs font-bold text-[#101828] shadow-xs backdrop-blur-md">
                        {{ $program->category }}
                    </span>
                @endif
            </div>

            <div class="p-6 sm:p-8">
                <h1 class="text-3xl font-extrabold leading-tight text-[#101828] sm:text-4xl">
            {{ $program->title }}
        </h1>

        <p class="mt-3 text-base text-slate-600">{{ $program->description }}</p>

        <div class="mt-6 space-y-4 text-base leading-relaxed text-slate-700">
            {!! nl2br(e($program->content ?: $program->description)) !!}
        </div>

        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-slate-300 pt-6">
            <div>
                @if($program->hasDiscount())
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-medium text-slate-400 line-through">
                            {{ $program->formattedOriginalPrice() }}
                        </span>
                        <span class="rounded bg-[#FED804]/35 px-2 py-0.5 text-xs font-extrabold text-[#101828]">
                            -{{ $program->discountPercent() }}%
                        </span>
                    </div>
                @endif
                <span class="block text-2xl font-extrabold tracking-tight text-[#101828]">
                    {{ $program->formattedPrice() }}
                </span>
            </div>

            <a href="{{ route('auth.join') }}"
               class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-[#FED804] px-6 py-3 text-sm font-bold text-[#101828] hover:bg-[#ffe135] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
                <span>Bayar</span>
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>
            </div>
        </article>
    </div>
</section>

@if($relatedPrograms->isNotEmpty())
<section class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-extrabold text-[#101828]">Program Lainnya</h2>
        <div data-programs-grid class="mt-6 grid grid-cols-1 items-stretch gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($relatedPrograms as $item)
                <div data-program-slot
                     data-aos="fade-up"
                     data-aos-duration="1100"
                     data-aos-delay="{{ min($loop->index * 150, 300) }}"
                     class="h-full">
                    <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E8F0] bg-[#F1F5F9] text-[#101828] shadow-xs transition-[transform,box-shadow,border-color,background-color] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1 hover:border-[#CBD5E1] hover:bg-[#EAF0F6] hover:shadow-[0_20px_40px_-16px_rgba(16,24,40,0.12)]">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
                            <img src="{{ $item->image ? Storage::url($item->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                                 alt="{{ $item->title }}"
                                 class="h-full w-full object-cover transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.035]">
                            @if(filled($item->category))
                                <span class="absolute left-3 top-3 z-10 rounded-full border-0 bg-white/75 px-3 py-1 text-[11px] font-bold text-[#101828] shadow-xs backdrop-blur-md">
                                    {{ $item->category }}
                                </span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <h3 class="text-base font-bold text-[#101828] line-clamp-1">{{ $item->title }}</h3>
                                <p class="mt-2 min-h-[2.5rem] text-sm leading-relaxed text-slate-600 line-clamp-2">{{ $item->description }}</p>
                            </div>
                            <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-200/70 pt-3.5">
                                <div class="min-w-0">
                                    @if($item->hasDiscount())
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-xs font-medium text-slate-400 line-through">
                                                {{ $item->formattedOriginalPrice() }}
                                            </span>
                                            <span class="rounded bg-[#FED804]/35 px-1.5 py-0.5 text-[10px] font-extrabold text-[#101828]">
                                                -{{ $item->discountPercent() }}%
                                            </span>
                                        </div>
                                    @endif
                                    <span class="block text-base font-extrabold tracking-tight text-[#101828]">
                                        {{ $item->formattedPrice() }}
                                    </span>
                                </div>
                                <a href="{{ route('programs.show', $item->slug) }}"
                                   aria-label="Daftar {{ $item->title }}"
                                   class="group/btn inline-flex shrink-0 items-center gap-2 rounded-lg bg-[#FED804] px-4 py-2 text-xs font-bold text-[#101828] transition-[background-color,box-shadow,transform] duration-300 ease-out hover:bg-[#ffe135] hover:shadow-[0_8px_18px_-8px_rgba(220,159,0,0.55)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828] active:scale-[0.98]">
                                    <span>Daftar</span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-300 ease-out group-hover/btn:translate-x-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
</div>
</div>
@endsection
