@extends('layouts.app')

@section('title', 'Berita & Kabar Terbaru — Rise Community')

@section('content')
<div class="rise-org-canvas relative overflow-hidden">
@include('team.partials.org-backdrop')
<div class="relative z-10">
<section class="pt-28 pb-6">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="inline-flex items-center gap-2">
            <span class="h-3.5 w-1 rounded-full bg-[#FED804]" aria-hidden="true"></span>
            <span class="text-xs font-extrabold tracking-[0.16em] text-[#0B2559] uppercase">BERITA</span>
        </div>
        <h1 class="mt-3 text-3xl font-extrabold text-[#101828] sm:text-4xl">Berita &amp; Kabar Terbaru</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
            Berita terbaru, cerita kolaborasi, dan pengumuman resmi dari Rise Community.
        </p>
    </div>
</section>

<section class="pt-6 pb-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div data-news-grid class="grid grid-cols-1 items-stretch gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($posts as $post)
                <div data-news-slot
                     data-aos="fade-up"
                     data-aos-duration="1100"
                     data-aos-delay="{{ min(($loop->index % 3) * 150, 300) }}"
                     class="h-full">
                    <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E8F0] bg-[#F1F5F9] text-[#101828] shadow-xs transition-[transform,box-shadow,border-color,background-color] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1 hover:border-[#CBD5E1] hover:bg-[#EAF0F6] hover:shadow-[0_20px_40px_-16px_rgba(16,24,40,0.12)]">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
                            <img src="{{ $post->image ? Storage::url($post->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                                 alt="{{ $post->title }}"
                                 class="h-full w-full object-cover transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.035]">
                            @if(filled($post->category))
                                <span class="absolute left-3 top-3 z-10 rounded-full border-0 bg-white/75 px-3 py-1 text-[11px] font-bold text-[#101828] shadow-xs backdrop-blur-md">
                                    {{ $post->category }}
                                </span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <p class="text-[11px] font-medium text-slate-500">
                                    {{ $post->published_at?->format('d M Y') ?? $post->created_at->format('d M Y') }}
                                </p>
                                <h2 class="mt-1.5 text-base font-bold leading-snug text-[#101828] line-clamp-2">{{ $post->title }}</h2>
                                <p class="mt-2 min-h-[2.5rem] text-sm leading-relaxed text-slate-600 line-clamp-2">{{ $post->excerpt }}</p>
                            </div>
                            <div class="mt-5 border-t border-slate-200/70 pt-3.5">
                                <a href="{{ route('news.show', $post->slug) }}"
                                   class="group/btn inline-flex items-center gap-2 rounded-lg bg-[#FED804] px-4 py-2 text-xs font-bold text-[#101828] transition-[background-color,box-shadow,transform] duration-300 ease-out hover:bg-[#ffe135] hover:shadow-[0_8px_18px_-8px_rgba(220,159,0,0.55)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828] active:scale-[0.98]">
                                    <span>Baca Selengkapnya</span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-300 ease-out group-hover/btn:translate-x-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-12 text-center text-slate-500">
                    Belum ada berita atau pengumuman yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </div>
</section>
</div>
</div>
@endsection
