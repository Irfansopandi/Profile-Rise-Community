{{-- VISI DAN MISI --}}
<section id="visi-misi" data-filosofi-next class="relative z-20 bg-[#F5F8FC] py-16 shadow-[0_-18px_45px_-12px_rgba(16,24,40,0.12)]" aria-labelledby="visi-misi-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 id="visi-misi-title" class="text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['direction']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-slate-600">{{ $about['direction']['lead'] }}</p>

        <div class="mt-8 grid items-stretch gap-8 lg:grid-cols-12">
            {{-- Visi --}}
            <div class="flex flex-col justify-between rounded-2xl bg-[#101828] p-8 text-white lg:col-span-5">
                <div>
                    <span class="inline-block rounded-full bg-[#FED804] px-4 py-1 text-xs font-bold uppercase tracking-wide text-[#101828]">Visi</span>
                    <p class="mt-6 text-xl font-bold leading-relaxed md:text-2xl">
                        “{{ $about['direction']['vision'] }}”
                    </p>
                </div>
                <p class="mt-8 border-t border-white/15 pt-4 text-xs font-semibold tracking-wider text-[#FED804] uppercase">
                    {{ $about['tagline'] ?? 'Grow • Inspire • Empower' }}
                </p>
            </div>

            {{-- Misi --}}
            <div class="flex flex-col justify-center rounded-2xl border border-slate-200/80 bg-white p-8 lg:col-span-7">
                <h3 class="text-lg font-extrabold text-[#101828]">Misi RISE Community</h3>
                <ul class="mt-5 divide-y divide-slate-100">
                    @foreach ($about['direction']['missions'] as $mission)
                        <li class="flex items-start gap-3.5 py-3.5 first:pt-0 last:pb-0">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#101828] text-[#FED804]">
                                <i data-lucide="check" class="h-3.5 w-3.5"></i>
                            </span>
                            <span class="text-sm font-medium leading-relaxed text-slate-700">{{ $mission }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
