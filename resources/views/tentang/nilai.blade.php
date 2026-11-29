{{-- NILAI --}}
<section class="py-16" aria-labelledby="nilai">
    <div class="mx-auto w-5/6">
        <p class="text-sm font-bold uppercase tracking-wide text-blue-700">05 • Our Values</p>
        <h2 id="nilai" class="mt-1 text-2xl font-extrabold text-blue-950 md:text-4xl">{{ $about['values']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-gray-600">{{ $about['values']['lead'] }}</p>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($about['values']['items'] as $item)
                <article class="rounded-2xl border-t-4 border-yellow-400 bg-white p-6 shadow-md">
                    <h3 class="text-lg font-extrabold text-blue-950">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $item['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- KEMAMPUAN YANG DIKEMBANGKAN --}}
<section class="bg-blue-50 py-16" aria-labelledby="kemampuan">
    <div class="mx-auto w-5/6">
        <p class="text-sm font-bold uppercase tracking-wide text-blue-700">06 • Development Areas</p>
        <h2 id="kemampuan" class="mt-1 text-2xl font-extrabold text-blue-950 md:text-4xl">{{ $about['skills']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-gray-600">{{ $about['skills']['lead'] }}</p>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($about['skills']['items'] as $item)
                <article class="rounded-2xl bg-white p-6 shadow-md">
                    <span class="inline-block rounded-full bg-yellow-400 px-3 py-1 text-xs font-bold text-blue-950">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <h3 class="mt-3 text-lg font-bold text-blue-950">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $item['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>