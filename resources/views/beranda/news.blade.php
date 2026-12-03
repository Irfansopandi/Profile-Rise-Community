<section class="rise-org-canvas relative z-20 py-16 md:py-20 reveal-section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Top Header: Judul Kiri, Link Lihat Semua Berita Kanan --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-3xl font-extrabold leading-tight text-[#101828] sm:text-4xl">
                    Berita &amp; Kabar Terbaru
                </h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                    Dapatkan berita, cerita, dan pengumuman terbaru dari Rise Community.
                </p>
            </div>

            <a href="{{ route('news.index') }}"
               class="group inline-flex shrink-0 items-center gap-2 text-sm font-bold text-[#101828]">
                <span>Lihat Semua Berita</span>
                <i data-lucide="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1.5"></i>
            </a>
        </div>

        {{-- 3 News Articles Full Width --}}
        <div data-news-grid class="mt-10 grid grid-cols-1 items-stretch gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($newsPosts as $post)
                <div data-news-slot
                     data-aos="fade-up"
                     data-aos-duration="1100"
                     data-aos-delay="{{ min($loop->index * 150, 300) }}"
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
                                    {{ $post->published_at?->format('M d, Y') ?? $post->created_at->format('M d, Y') }}
                                </p>
                                <h3 class="mt-1.5 text-base font-bold leading-snug text-[#101828] line-clamp-2">
                                    {{ $post->title }}
                                </h3>
                                <p class="mt-2 min-h-[2.5rem] text-sm leading-relaxed text-slate-600 line-clamp-2">
                                    {{ $post->excerpt }}
                                </p>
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
                <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">
                    Belum ada berita terbaru. Tambahkan artikel melalui Dashboard Admin.
                </div>
            @endforelse
        </div>
    </div>
</section>
