@extends('layouts.app')

@section('title', $news->title . ' | Rise Community')

@section('content')
@php
    $publishedLabel = $news->published_at?->translatedFormat('d M Y') ?? $news->created_at->translatedFormat('d M Y');

    $rawContent = (string) $news->content;
    $isHtml     = $rawContent !== strip_tags($rawContent);

    // Hitung kata dari teks polos (beri spasi di batas tag agar kata tidak menempel)
    $plainText = html_entity_decode(
        strip_tags(str_replace('<', ' <', $rawContent)),
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );
    $wordCount   = count(preg_split('/\s+/u', trim($plainText), -1, PREG_SPLIT_NO_EMPTY));
    $readMinutes = max(1, (int) ceil($wordCount / 200));

    // Hanya dipakai untuk berita lama yang masih teks biasa
    $paragraphs = collect(preg_split('/\r\n|\r|\n/', trim($rawContent)))
        ->map(fn ($p) => trim($p))
        ->filter();

    $authorName = $news->authorDisplay();
    $authorInitials = collect(preg_split('/\s+/', trim($authorName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<div class="rise-org-canvas relative overflow-x-clip pt-28 pb-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb Navigasi Berita --}}
        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500">
            <a href="{{ route('home') }}" class="transition-colors hover:text-[#0B2559]">Beranda</a>
            <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-slate-400" aria-hidden="true"></i>
            <a href="{{ route('news.index') }}" class="transition-colors hover:text-[#0B2559]">Berita</a>
            @if(filled($news->category))
                <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-slate-400" aria-hidden="true"></i>
                <span class="font-semibold text-[#0B2559]">{{ $news->category }}</span>
            @endif
        </nav>

        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-start">
            {{-- Kolom Utama Artikel --}}
            <article class="lg:col-span-8">
                {{-- Kategori & Estimasi Waktu Baca --}}
                <div class="flex flex-wrap items-center gap-3">
                    @if(filled($news->category))
                        <span class="inline-flex items-center rounded-full bg-[#0B2559]/[0.08] px-3 py-1 text-[11px] font-bold tracking-wide text-[#0B2559] uppercase">
                            {{ $news->category }}
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">
                        <i data-lucide="clock" class="h-3.5 w-3.5 text-[#0B2559]/70" aria-hidden="true"></i>
                        <span>{{ $readMinutes }} menit baca</span>
                    </span>
                </div>

                {{-- Judul Editorial Utama --}}
                <h1 class="mt-4 text-3xl font-extrabold leading-[1.2] tracking-tight text-[#101828] sm:text-4xl lg:text-[2.5rem]">
                    {{ $news->title }}
                </h1>

                {{-- Lead / Ringkasan Artikel --}}
                @if(filled($news->excerpt))
                    <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
                        {{ $news->excerpt }}
                    </p>
                @endif

                {{-- Bar Penulis, Tanggal, Pembaca & Bagikan --}}
                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-y border-slate-200/80 py-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#0B2559] text-xs font-extrabold text-[#FED804]">
                            {{ $authorInitials !== '' ? $authorInitials : 'RC' }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#101828]">{{ $authorName }}</p>
                            <div class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="calendar" class="h-3.5 w-3.5 text-[#0B2559]/65" aria-hidden="true"></i>
                                    <span>{{ $publishedLabel }}</span>
                                </span>
                                <span aria-hidden="true">&bull;</span>
                                <span class="inline-flex items-center gap-1 tabular-nums">
                                    <i data-lucide="eye" class="h-3.5 w-3.5 text-[#0B2559]/65" aria-hidden="true"></i>
                                    <span>{{ number_format($news->viewsDisplay()) }} dibaca</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <button type="button"
                            data-copy-news-link
                            data-url="{{ url()->current() }}"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-[#0B2559]/[0.07] px-4 py-2 text-xs font-bold text-[#0B2559] transition-colors hover:bg-[#0B2559]/[0.13] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
                        <i data-lucide="share-2" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span data-copy-label>Salin Tautan</span>
                    </button>
                </div>

                {{-- Foto Utama Berita --}}
                <figure class="mt-7 overflow-hidden rounded-2xl bg-slate-200/60 shadow-sm">
                    <div class="aspect-[16/9] w-full overflow-hidden">
                        <img src="{{ $news->image ? Storage::url($news->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                             alt="{{ $news->title }}"
                             class="h-full w-full object-cover">
                    </div>
                </figure>

                {{-- Isi Artikel --}}
                @if ($isHtml)
                    {{-- Aman memakai {!! !!} karena HTML sudah dibersihkan Purifier saat disimpan --}}
                    <div class="news-content mt-8">
                        {!! $rawContent !!}
                    </div>
                @else
                    {{-- Berita lama (teks biasa) tetap tampil seperti sebelumnya --}}
                    <div class="mt-8 space-y-5">
                        @foreach($paragraphs as $paragraph)
                            <p class="text-[16px] leading-[1.85] text-slate-700 sm:text-[17px]">
                                {{ $paragraph }}
                            </p>
                        @endforeach
                    </div>
                @endif

                {{-- Navigasi Bawah Artikel --}}
                <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-slate-200/80 pt-6">
                    <a href="{{ route('news.index') }}"
                       class="group inline-flex items-center gap-2 text-sm font-bold text-[#0B2559] transition-colors hover:text-[#003EC3]">
                        <i data-lucide="arrow-left" class="h-4 w-4 transition-transform duration-200 group-hover:-translate-x-1" aria-hidden="true"></i>
                        <span>Semua Berita &amp; Kabar</span>
                    </a>

                    @if(filled($news->category))
                        <span class="inline-flex items-center rounded-full bg-[#0B2559]/[0.08] px-3 py-1 text-[11px] font-bold tracking-wide text-[#0B2559] uppercase">
                            #{{ $news->category }}
                        </span>
                    @endif
                </div>
            </article>

            {{-- Sidebar Portal Berita --}}
            <aside class="space-y-6 lg:sticky lg:top-28 lg:col-span-4">
                @if($latestPosts->isNotEmpty())
                    <div class="rounded-2xl border border-[#E2E8F0] bg-[#F1F5F9] p-5 sm:p-6">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="h-4 w-1 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                                <h2 class="text-base font-extrabold text-[#101828]">Berita Lainnya</h2>
                            </div>
                            <a href="{{ route('news.index') }}"
                               class="group inline-flex items-center gap-1 text-xs font-bold text-[#0B2559] hover:text-[#003EC3]">
                                <span>Semua</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true"></i>
                            </a>
                        </div>

                        <div class="mt-4 divide-y divide-slate-200/80">
                            @foreach($latestPosts as $item)
                                <a href="{{ route('news.show', $item->slug) }}"
                                   class="group flex items-start gap-3.5 py-4 first:pt-2 last:pb-1">
                                    <div class="h-16 w-20 shrink-0 overflow-hidden rounded-xl bg-slate-200">
                                        <img src="{{ $item->image ? Storage::url($item->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                                             alt="{{ $item->title }}"
                                             loading="lazy"
                                             class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 text-[11px] font-semibold text-slate-500">
                                            @if(filled($item->category))
                                                <span class="font-bold text-[#0B2559] uppercase">{{ $item->category }}</span>
                                                <span aria-hidden="true">&bull;</span>
                                            @endif
                                            <span class="inline-flex items-center gap-1 tabular-nums">
                                                <i data-lucide="eye" class="h-3 w-3" aria-hidden="true"></i>
                                                <span>{{ number_format($item->viewsDisplay()) }}</span>
                                            </span>
                                        </div>
                                        <h3 class="mt-1 text-sm font-bold leading-snug text-[#101828] line-clamp-2 transition-colors group-hover:text-[#003EC3]">
                                            {{ $item->title }}
                                        </h3>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Kartu Ajakan Komunitas --}}
                <div class="rise-holo-team-dark relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-[#0B2559] to-[#101828] p-6 text-white">
                    <div class="relative z-10">
                        <span class="inline-flex items-center rounded-full bg-white/12 px-3 py-1 text-[11px] font-bold tracking-wide text-[#FED804] uppercase">
                            RISE Community
                        </span>
                        <h3 class="mt-3 text-lg font-extrabold leading-snug">
                            Ingin terlibat di kegiatan berikutnya?
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-300">
                            Bergabung bersama mahasiswa lintas kampus untuk belajar, berkarya, dan berkolaborasi.
                        </p>
                        <a href="{{ route('auth.join') }}"
                           class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#FED804] px-4 py-2.5 text-xs font-extrabold text-[#101828] transition hover:bg-[#ffe135]">
                            <span>Gabung Komunitas</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const copyBtn = document.querySelector('[data-copy-news-link]');
    if (!copyBtn) return;

    const label = copyBtn.querySelector('[data-copy-label]');
    copyBtn.addEventListener('click', async () => {
        const url = copyBtn.getAttribute('data-url') || window.location.href;
        try {
            await navigator.clipboard.writeText(url);
            if (label) {
                label.textContent = 'Tautan disalin';
                setTimeout(() => { label.textContent = 'Salin Tautan'; }, 2000);
            }
        } catch {
            // Fallback jika clipboard API tidak tersedia
        }
    });
});
</script>
@endsection
