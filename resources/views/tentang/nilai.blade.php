{{-- NILAI (Editorial Layout Tanpa Card + Indikator Progres Scroll) --}}
<section data-values-section class="rise-org-canvas relative z-20 py-14 md:py-16" aria-labelledby="nilai">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-start lg:gap-14">
            <div class="lg:sticky lg:top-28 lg:col-span-4">
                <div class="h-1 w-10 rounded-full bg-[#FED804]" aria-hidden="true"></div>
                <h2 id="nilai" class="mt-4 text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['values']['title'] }}</h2>
                <p class="mt-3 leading-relaxed text-slate-600">{{ $about['values']['lead'] }}</p>
                <p class="mt-4 border-l-2 border-[#FED804] pl-3.5 text-sm font-medium leading-relaxed text-[#101828]/80">
                    Nilai ini menjadi cara kami tumbuh, bekerja, dan saling mendukung.
                </p>
            </div>

            <div data-values-list class="divide-y divide-slate-200/80 border-y border-slate-200/80 lg:col-span-8">
                @php $valIcons = ['trending-up', 'handshake', 'shield-check', 'rocket', 'heart-handshake']; @endphp
                @foreach ($about['values']['items'] as $idx => $item)
                    @php $num = str_pad($idx + 1, 2, '0', STR_PAD_LEFT); @endphp
                    <div data-value-item="{{ $idx }}" class="rise-editorial-item flex items-start gap-4 py-6 sm:gap-6 sm:py-7 first:pt-5 last:pb-5">
                        <span data-value-num
                              class="mt-2.5 w-8 shrink-0 border-l-2 pl-2.5 text-xs font-extrabold tracking-wider tabular-nums transition-colors duration-300 {{ $idx === 0 ? 'border-[#FED804] text-[#D99B06]' : 'border-slate-200 text-[#101828]/60' }}">
                            {{ $num }}
                        </span>
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#101828] text-[#FED804]">
                            <i data-lucide="{{ $valIcons[$idx] ?? 'check' }}" class="h-5 w-5"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base font-extrabold tracking-wide text-[#101828] uppercase">{{ $item['title'] }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- KEMAMPUAN YANG DIKEMBANGKAN (Editorial Grid Tanpa Card) --}}
<section class="rise-org-canvas relative z-20 py-10 md:py-12" aria-labelledby="kemampuan">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="h-1 w-10 rounded-full bg-[#FED804]" aria-hidden="true"></div>
        <h2 id="kemampuan" class="mt-4 text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['skills']['title'] }}</h2>
        <p class="mt-2.5 max-w-3xl leading-relaxed text-slate-600">{{ $about['skills']['lead'] }}</p>

        <div class="mt-8 grid gap-x-10 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
            @php $skillIcons = ['message-square', 'compass', 'users', 'brain', 'laptop', 'palette']; @endphp
            @foreach ($about['skills']['items'] as $idx => $item)
                <div class="rise-editorial-item relative flex items-start gap-4 border-t border-slate-200/90 pt-6">
                    <span class="pointer-events-none absolute left-0 top-0 h-[2px] w-8 bg-[#FED804]" aria-hidden="true"></span>
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#101828] text-[#FED804]">
                        <i data-lucide="{{ $skillIcons[$idx] ?? 'layers' }}" class="h-4 w-4"></i>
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
