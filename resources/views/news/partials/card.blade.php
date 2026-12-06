@php
    $publishedLabel = $post->published_at?->translatedFormat('d M Y') ?? $post->created_at->translatedFormat('d M Y');
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E8F0] bg-[#F1F5F9] text-[#101828] shadow-xs transition-[transform,box-shadow,border-color,background-color] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1 hover:border-[#CBD5E1] hover:bg-[#EAF0F6] hover:shadow-[0_20px_40px_-16px_rgba(16,24,40,0.12)]">
    {{-- Gambar Berita Bersih --}}
    <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
        <img src="{{ $post->image ? Storage::url($post->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
             alt="{{ $post->title }}"
             loading="lazy"
             class="h-full w-full object-cover transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.035]">
    </div>

    {{-- Konten Card Modern --}}
    <div class="flex flex-1 flex-col justify-between p-5">
        <div>
            {{-- Baris Atas: Kategori di Bawah Gambar + Tanggal & Jumlah Pembaca --}}
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                @if(filled($post->category))
                    <span class="inline-flex items-center rounded-full bg-[#0B2559]/[0.08] px-3 py-1 text-[11px] font-bold tracking-wide text-[#0B2559] uppercase">
                        {{ $post->category }}
                    </span>
                @endif

                <div class="flex items-center gap-3 text-[11px] font-semibold text-slate-500">
                    <span class="inline-flex items-center gap-1">
                        <i data-lucide="calendar" class="h-3.5 w-3.5 text-[#0B2559]/70" aria-hidden="true"></i>
                        <span>{{ $publishedLabel }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1 tabular-nums" title="Jumlah pembaca">
                        <i data-lucide="eye" class="h-3.5 w-3.5 text-[#0B2559]/70" aria-hidden="true"></i>
                        <span>{{ number_format($post->viewsDisplay()) }}</span>
                    </span>
                </div>
            </div>

            <h3 class="text-base font-extrabold leading-snug text-[#101828] line-clamp-2">
                {{ $post->title }}
            </h3>
            <p class="mt-2 min-h-[2.5rem] text-sm leading-relaxed text-slate-600 line-clamp-2">
                {{ $post->excerpt }}
            </p>
        </div>

        {{-- Footer: Pembuat di Kiri + Aksi Baca Tanpa Border di Kanan --}}
        <div class="mt-5 flex items-center justify-between gap-3 border-t border-dashed border-slate-300/80 pt-3.5">
            <div class="flex min-w-0 items-center gap-2">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#0B2559]/[0.08] text-[#0B2559]">
                    <i data-lucide="user" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </span>
                <span class="truncate text-xs text-slate-600">
                    Oleh <span class="font-bold text-[#101828]">{{ $post->authorDisplay() }}</span>
                </span>
            </div>

            <a href="{{ route('news.show', $post->slug) }}"
               class="group/btn inline-flex shrink-0 items-center gap-1.5 text-xs font-extrabold text-[#0B2559] transition-colors duration-200 hover:text-[#003EC3] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828]">
                <span>Baca</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-300 ease-out group-hover:translate-x-0.5 group-hover/btn:translate-x-1.5" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</article>
