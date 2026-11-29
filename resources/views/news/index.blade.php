@extends('layouts.app')

@section('title', 'News & Updates — Rise Community')

@section('content')
<section class="bg-white pt-28 pb-10 border-b border-slate-200/80">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-[#101828] sm:text-4xl">Stay Updated</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
            Berita terbaru, cerita kolaborasi, dan pengumuman resmi dari Rise Community.
        </p>
    </div>
</section>

<section class="bg-[#F5F8FC] py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
            @forelse($posts as $post)
                <article class="flex flex-col overflow-hidden rounded-xl border border-slate-200/80 bg-white transition hover:-translate-y-1">
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
                        <img src="{{ $post->image ? Storage::url($post->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                             alt="{{ $post->title }}"
                             class="h-full w-full object-cover">
                        <span class="absolute left-4 top-4 rounded-full bg-[#003EC3] px-3 py-1 text-xs font-bold text-white">
                            {{ $post->category }}
                        </span>
                    </div>
                    <div class="flex flex-1 flex-col justify-between p-6">
                        <div>
                            <p class="text-xs font-medium text-slate-400">
                                {{ $post->published_at?->format('d M Y') ?? $post->created_at->format('d M Y') }}
                            </p>
                            <h2 class="mt-2 text-lg font-bold text-[#101828]">{{ $post->title }}</h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $post->excerpt }}</p>
                        </div>
                        <div class="mt-6 pt-3 border-t border-slate-100">
                            <a href="{{ route('news.show', $post->slug) }}"
                               class="inline-flex items-center gap-2 text-sm font-bold text-[#003EC3] hover:text-[#101828]">
                                <span>Read More</span>
                                <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-3 rounded-xl border border-slate-200 bg-white p-12 text-center text-slate-500">
                    Belum ada berita atau pengumuman yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
