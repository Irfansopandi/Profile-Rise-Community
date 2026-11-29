{{-- NILAI (Editorial Layout Tanpa Card) --}}
<section class="bg-white py-16" aria-labelledby="nilai">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-start">
            <div class="lg:col-span-4">
                <h2 id="nilai" class="text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['values']['title'] }}</h2>
                <p class="mt-3 text-slate-600">{{ $about['values']['lead'] }}</p>
            </div>

            <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2 lg:col-span-8">
                @php $valIcons = ['trending-up', 'handshake', 'shield-check', 'rocket', 'heart-handshake']; @endphp
                @foreach ($about['values']['items'] as $idx => $item)
                    <div class="flex items-start gap-4 border-l-2 border-[#101828] pl-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#101828] text-[#FED804]">
                            <i data-lucide="{{ $valIcons[$idx] ?? 'check' }}" class="h-5 w-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold tracking-wide text-[#101828] uppercase">{{ $item['title'] }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- KEMAMPUAN YANG DIKEMBANGKAN (Editorial Grid Tanpa Card) --}}
<section class="bg-[#F5F8FC] py-16" aria-labelledby="kemampuan">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 id="kemampuan" class="text-2xl font-extrabold text-[#101828] md:text-4xl">{{ $about['skills']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-slate-600">{{ $about['skills']['lead'] }}</p>

        <div class="mt-10 grid gap-x-10 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
            @php $skillIcons = ['message-square', 'compass', 'users', 'brain', 'laptop', 'palette']; @endphp
            @foreach ($about['skills']['items'] as $idx => $item)
                <div class="flex items-start gap-4 border-b border-slate-200/80 pb-6">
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
