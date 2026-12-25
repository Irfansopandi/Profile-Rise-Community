@extends('layouts.app')

@section('title', 'Berita & Kabar Terbaru | Rise Community')

@section('content')
<div class="rise-org-canvas relative overflow-hidden">
@include('team.partials.org-backdrop')
<div class="relative z-10">
<section class="pt-28 pb-6 flex items-center">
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

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">        
        <a href="{{ route('profile.edit', ['tab' => 'naskah']) }}"
           data-no-swup
           data-auth-nav
           class="rise-holo-btn inline-flex items-center justify-center gap-2 rounded-full bg-[#FED804] px-5 py-2.5 text-xs font-bold text-[#101828] transition hover:bg-[#ffe135] sm:text-sm">
            <i data-lucide="pen-square" class="relative z-10 h-4 w-4" aria-hidden="true"></i>
            <span class="relative z-10">Ajukan Berita</span>
        </a>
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
                    @include('news.partials.card', ['post' => $post])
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
