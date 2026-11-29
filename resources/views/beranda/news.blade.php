<section class="bg-[#F5F8FC] py-16 md:py-20 reveal-section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12">
            {{-- Left Column --}}
            <div class="lg:col-span-4">
                <h2 class="text-3xl font-extrabold leading-tight text-[#101828]">
                    Stay Updated
                </h2>

                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    Get the latest news, stories, and announcements from Rise Community.
                </p>

                <div class="mt-6">
                    <a href="{{ route('news.index') }}"
                       class="inline-flex items-center gap-2 rounded-full bg-[#FED804] px-6 py-2.5 text-sm font-bold text-[#101828] transition hover:bg-[#ffe135]">
                        <span>View All News</span>
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>

            {{-- Right Column: 3 News Articles --}}
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3 lg:col-span-8">
                @forelse($newsPosts as $post)
                    <article class="flex flex-col overflow-hidden rounded-xl border border-slate-200/80 bg-white transition hover:-translate-y-1">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
                            <img src="{{ $post->image ? Storage::url($post->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                                 alt="{{ $post->title }}"
                                 class="h-full w-full object-cover">
                            <span class="absolute left-3 top-3 rounded-full bg-[#003EC3] px-2.5 py-0.5 text-[10px] font-bold text-white">
                                {{ $post->category }}
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <p class="text-[11px] font-medium text-slate-400">
                                    {{ $post->published_at?->format('M d, Y') ?? $post->created_at->format('M d, Y') }}
                                </p>
                                <h3 class="mt-1.5 text-sm font-bold leading-snug text-[#101828] line-clamp-2">
                                    {{ $post->title }}
                                </h3>
                                <p class="mt-2 text-xs leading-relaxed text-slate-600 line-clamp-2">
                                    {{ $post->excerpt }}
                                </p>
                            </div>
                            <div class="mt-4 pt-2">
                                <a href="{{ route('news.show', $post->slug) }}"
                                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#003EC3] hover:text-[#101828]">
                                    <span>Read More</span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">
                        Belum ada berita terbaru. Tambahkan melalui Dashboard Admin.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
