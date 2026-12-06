<section data-filosofi-next class="rise-org-canvas relative z-20 py-16 md:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Header Atas: Judul Kiri, Link Lihat Semua Program Kanan --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-3xl font-extrabold leading-tight text-[#101828] sm:text-4xl">
                    Jelajahi Program Kami.
                </h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                    Temukan berbagai program dan inisiatif yang mempertemukan serta mengembangkan anggota komunitas.
                </p>
            </div>

            <a href="{{ route('programs.index') }}"
               class="group inline-flex shrink-0 items-center gap-2 text-sm font-bold text-[#101828]">
                <span>Lihat Semua Program</span>
                <i data-lucide="arrow-right" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1.5"></i>
            </a>
        </div>

        {{-- 3 Program Cards Full Width --}}
        <div data-programs-grid class="mt-10 grid grid-cols-1 items-stretch gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($programs as $program)
                <div data-program-slot
                     data-aos="fade-up"
                     data-aos-duration="1100"
                     data-aos-delay="{{ min($loop->index * 150, 300) }}"
                     class="h-full">
                    @include('programs.partials.card', ['program' => $program])
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">
                    Program komunitas sedang disiapkan. Kelola melalui Dashboard Admin.
                </div>
            @endforelse
        </div>
    </div>
</section>
