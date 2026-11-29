{{-- PERJALANAN ANGGOTA (Editorial Flow Tanpa Card) --}}
<section class="bg-white py-16" aria-labelledby="perjalanan">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 id="perjalanan" class="text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['journey']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-slate-600">{{ $about['journey']['lead'] }}</p>

        <ol class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($about['journey']['steps'] as $step)
                <li class="relative border-l-2 border-[#101828] pl-4 lg:border-l-0 lg:border-t-2 lg:pl-0 lg:pt-5">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-[0.14em] text-[#101828]">
                        {{ $step['title'] }}
                    </span>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- YANG DIBAWA PULANG ANGGOTA (Editorial Tanpa Card) --}}
<section class="bg-[#F5F8FC] py-16" aria-labelledby="dibawa-pulang">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 id="dibawa-pulang" class="text-2xl font-extrabold text-[#101828] md:text-3xl lg:whitespace-nowrap">{{ $about['takeaways']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-slate-600">{{ $about['takeaways']['lead'] }}</p>

        <div class="mt-8 grid grid-cols-1 gap-x-10 gap-y-8 sm:grid-cols-2">
                @php $takeawayIcons = ['mic', 'briefcase', 'globe', 'compass']; @endphp
                @foreach ($about['takeaways']['items'] as $idx => $item)
                    <div class="flex items-start gap-4 border-l-2 border-[#101828] pl-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#101828] text-[#FED804]">
                            <i data-lucide="{{ $takeawayIcons[$idx] ?? 'award' }}" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-[#101828]">{{ $item['title'] }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
        </div>
    </div>
</section>

{{-- BUDAYA (Editorial Split Tanpa Card) --}}
<section class="bg-white py-16" aria-labelledby="budaya">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 id="budaya" class="text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['culture']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-slate-600">{{ $about['culture']['lead'] }}</p>

        <div class="mt-10 grid gap-10 md:grid-cols-2">
            <div class="border-t-2 border-[#101828] pt-6">
                <h3 class="text-base font-extrabold uppercase tracking-wide text-[#101828]">
                    {{ $about['culture']['we_title'] }}
                </h3>
                <ul class="mt-5 space-y-3.5">
                    @foreach ($about['culture']['we'] as $line)
                        <li class="flex items-start gap-3 text-slate-700">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#101828] text-[#FED804]">
                                <i data-lucide="check" class="h-3.5 w-3.5"></i>
                            </span>
                            <span class="text-sm font-medium leading-relaxed">{{ $line }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="border-t-2 border-[#101828] pt-6">
                <h3 class="text-base font-extrabold uppercase tracking-wide text-[#101828]">
                    {{ $about['culture']['commit_title'] }}
                </h3>
                <ul class="mt-5 space-y-3.5">
                    @foreach ($about['culture']['commit'] as $line)
                        <li class="flex items-start gap-3 text-slate-700">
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
