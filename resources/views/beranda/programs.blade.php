<section class="bg-white pb-16 md:pb-20 reveal-section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-[#003EC3] px-6 py-12 text-white sm:px-10 lg:px-12">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                {{-- Left Column --}}
                <div class="lg:col-span-4">
                    <h2 class="text-3xl font-extrabold leading-tight text-white sm:text-4xl">
                        Explore What<br>
                        We Do.
                    </h2>

                    <p class="mt-4 text-sm leading-relaxed text-white/80">
                        Discover programs and initiatives that bring our community together.
                    </p>

                    <div class="mt-7">
                        <a href="{{ route('programs.index') }}"
                           class="inline-flex items-center gap-2 rounded-full bg-[#FED804] px-6 py-2.5 text-sm font-bold text-[#101828] transition hover:bg-[#ffe135]">
                            <span>View All Programs</span>
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                {{-- Right Column: 3 Program Cards --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 lg:col-span-8">
                    @forelse($programs as $program)
                        <article class="flex flex-col overflow-hidden rounded-xl bg-white text-[#101828] transition hover:-translate-y-1">
                            <div class="aspect-[16/10] w-full overflow-hidden bg-slate-100">
                                <img src="{{ $program->image ? Storage::url($program->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                                     alt="{{ $program->title }}"
                                     class="h-full w-full object-cover">
                            </div>
                            <div class="flex flex-1 flex-col justify-between p-5">
                                <div>
                                    <h3 class="text-base font-bold text-[#101828]">{{ $program->title }}</h3>
                                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 line-clamp-2">
                                        {{ $program->description }}
                                    </p>
                                </div>
                                <div class="mt-4 flex items-center justify-between pt-2">
                                    <span class="rounded-full bg-[#EBF3FE] px-3 py-1 text-[11px] font-semibold text-[#003EC3]">
                                        {{ $program->category }}
                                    </span>
                                    <a href="{{ route('programs.show', $program->slug) }}"
                                       aria-label="Detail {{ $program->title }}"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-[#003EC3] transition hover:bg-[#003EC3] hover:text-white">
                                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-3 rounded-xl border border-white/20 bg-white/10 p-8 text-center text-sm text-white/85">
                            Program komunitas sedang disiapkan. Kelola melalui Dashboard Admin.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
