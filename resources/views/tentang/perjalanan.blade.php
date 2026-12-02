{{-- PERJALANAN ANGGOTA (Horizontal Scroll Driven by Vertical Scroll + Stacked Parallax Exit) --}}
<div data-journey-outer class="relative z-10 bg-white">
    <section data-journey-section class="relative z-10 overflow-hidden bg-white py-10 md:py-12 lg:sticky lg:top-0 lg:pt-20 lg:pb-10" aria-labelledby="perjalanan">
        <div data-journey-inner class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="h-1 w-10 rounded-full bg-[#FED804]" aria-hidden="true"></div>
                    <h2 id="perjalanan" class="mt-4 text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['journey']['title'] }}</h2>
                    <p class="mt-2.5 max-w-3xl leading-relaxed text-slate-600">{{ $about['journey']['lead'] }}</p>
                </div>

                <div class="hidden items-center gap-1.5 text-xs font-extrabold tracking-[0.18em] text-slate-400 lg:flex" aria-hidden="true">
                    <span data-journey-counter class="text-base text-[#101828] tabular-nums">01</span>
                    <span>/</span>
                    <span class="tabular-nums">{{ str_pad(count($about['journey']['steps']), 2, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>

            {{-- Mobile/Tablet: Comfortable Horizontal Swipe; Desktop: Sticky Horizontal Track --}}
            <div data-journey-viewport class="mt-8 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden lg:mt-10 lg:overflow-visible lg:pb-0">
                <ol data-journey-track class="relative flex w-max gap-8 snap-x snap-mandatory lg:gap-12">
                    {{-- Connecting Horizontal Track Line --}}
                    <div data-journey-line class="pointer-events-none absolute left-[22px] top-[22px] hidden h-[2px] bg-slate-200 lg:block" aria-hidden="true">
                        <div data-journey-progress class="h-full w-full origin-left scale-x-0 bg-[#FED804]"></div>
                    </div>

                    @foreach ($about['journey']['steps'] as $idx => $step)
                        @php $stepNum = str_pad($idx + 1, 2, '0', STR_PAD_LEFT); @endphp
                        <li data-journey-step="{{ $idx }}"
                            class="relative w-[76vw] shrink-0 snap-start sm:w-[46vw] lg:w-[360px] xl:w-[390px]">
                            <div class="relative z-10 flex items-center gap-4">
                                <span data-journey-dot
                                      class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border-2 text-xs font-extrabold tabular-nums transition-all duration-300 {{ $idx === 0 ? 'border-[#101828] bg-[#FED804] text-[#101828]' : 'border-slate-300 bg-white text-slate-500' }}">
                                    {{ $stepNum }}
                                </span>
                                <span class="h-[1px] flex-1 bg-slate-200 lg:hidden" aria-hidden="true"></span>
                            </div>

                            <div class="mt-5 border-t border-slate-200/80 pt-4 lg:border-t-0 lg:pt-0 lg:pr-6">
                                <h3 data-journey-title class="text-lg font-extrabold uppercase tracking-[0.14em] transition-colors duration-300 md:text-xl {{ $idx === 0 ? 'text-[#101828]' : 'text-slate-400' }}">
                                    {{ $step['title'] }}
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600 md:text-base">{{ $step['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- Scroll Space for Desktop Horizontal Movement --}}
    <div data-journey-spacer class="hidden lg:block" aria-hidden="true"></div>

    {{-- YANG DIBAWA PULANG ANGGOTA (Editorial Tanpa Card + Menumpuk Section Atasnya) --}}
    <section data-journey-next class="relative z-20 bg-[#F5F8FC] py-12 md:py-14 shadow-[0_-20px_50px_-12px_rgba(16,24,40,0.14)]" aria-labelledby="dibawa-pulang">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="h-1 w-10 rounded-full bg-[#FED804]" aria-hidden="true"></div>
            <h2 id="dibawa-pulang" class="mt-4 text-2xl font-extrabold text-[#101828] md:text-3xl lg:whitespace-nowrap">{{ $about['takeaways']['title'] }}</h2>
            <p class="mt-2.5 max-w-3xl leading-relaxed text-slate-600">{{ $about['takeaways']['lead'] }}</p>

            <div class="mt-8 grid grid-cols-1 gap-x-12 gap-y-8 sm:grid-cols-2">
                @php $takeawayIcons = ['mic', 'briefcase', 'globe', 'compass']; @endphp
                @foreach ($about['takeaways']['items'] as $idx => $item)
                    <div class="rise-editorial-item relative flex items-start gap-5 border-l border-slate-300 pl-6">
                        <span class="pointer-events-none absolute -left-[1px] top-0 h-8 w-[2px] bg-[#FED804]" aria-hidden="true"></span>
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#101828] text-[#FED804]">
                            <i data-lucide="{{ $takeawayIcons[$idx] ?? 'award' }}" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-[#101828]">{{ $item['title'] }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>

{{-- BUDAYA (Editorial Split Tanpa Card) --}}
<section class="relative z-20 bg-white py-12 md:py-14" aria-labelledby="budaya">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="h-1 w-10 rounded-full bg-[#FED804]" aria-hidden="true"></div>
        <h2 id="budaya" class="mt-4 text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['culture']['title'] }}</h2>
        <p class="mt-2.5 max-w-3xl leading-relaxed text-slate-600">{{ $about['culture']['lead'] }}</p>

        <div class="mt-8 grid gap-10 md:grid-cols-2 md:gap-14">
            <div class="border-t-2 border-[#FED804] pt-6">
                <h3 class="text-sm font-extrabold uppercase tracking-[0.14em] text-[#101828]">
                    {{ $about['culture']['we_title'] }}
                </h3>
                <ul data-aos-list class="mt-6 divide-y divide-slate-200/70">
                    @foreach ($about['culture']['we'] as $line)
                        <li class="flex items-start gap-3.5 py-3.5 first:pt-0 last:pb-0 text-slate-700">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#101828] text-[#FED804]">
                                <i data-lucide="check" class="h-3.5 w-3.5"></i>
                            </span>
                            <span class="text-sm font-medium leading-relaxed">{{ $line }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="border-t-2 border-[#101828] pt-6">
                <h3 class="text-sm font-extrabold uppercase tracking-[0.14em] text-[#101828]">
                    {{ $about['culture']['commit_title'] }}
                </h3>
                <ul data-aos-list class="mt-6 divide-y divide-slate-200/70">
                    @foreach ($about['culture']['commit'] as $line)
                        <li class="flex items-start gap-3.5 py-3.5 first:pt-0 last:pb-0 text-slate-700">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#101828] text-[#FED804]">
                                <i data-lucide="check" class="h-3.5 w-3.5"></i>
                            </span>
                            <span class="text-sm font-medium leading-relaxed">{{ $line }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
