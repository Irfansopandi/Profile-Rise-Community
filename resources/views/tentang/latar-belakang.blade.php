{{-- MENGAPA RISE HADIR --}}
<section class="py-16" aria-labelledby="mengapa">
    <div class="mx-auto w-5/6">
        <p class="text-sm font-bold uppercase tracking-wide text-blue-700">01 • The Context</p>
        <h2 id="mengapa" class="mt-1 text-2xl font-extrabold text-blue-950 md:text-4xl">{{ $about['why']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-gray-600">{{ $about['why']['lead'] }}</p>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach ($about['why']['items'] as $item)
                <article class="rounded-2xl border-t-4 border-yellow-400 bg-white p-6 shadow-md">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-yellow-400 font-bold text-blue-950">
                        {{ $loop->iteration }}
                    </span>
                    <h3 class="mt-4 text-lg font-bold text-blue-950">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $item['text'] }}</p>
                </article>
            @endforeach
        </div>

        <p class="mt-8 rounded-2xl bg-blue-950 p-6 text-lg font-semibold leading-relaxed text-white md:p-8">
            {{ $about['why']['highlight'] }}
        </p>
    </div>
</section>

{{-- APA ITU RISE --}}
<section class="bg-blue-50 py-16" aria-labelledby="apa-itu">
    <div class="mx-auto w-5/6">
        <p class="text-sm font-bold uppercase tracking-wide text-blue-700">02 • Our Identity</p>
        <h2 id="apa-itu" class="mt-1 text-2xl font-extrabold text-blue-950 md:text-4xl">{{ $about['what']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-gray-600">{{ $about['what']['lead'] }}</p>

        <div class="mt-8 border-l-4 border-yellow-400 pl-5">
            <p class="max-w-3xl text-xl font-bold leading-relaxed text-blue-950 md:text-2xl">
                {{ $about['what']['statement'] }}
            </p>
            <p class="mt-4 max-w-3xl text-gray-600">{{ $about['what']['note'] }}</p>
        </div>

        <ul class="mt-8 flex flex-wrap gap-3">
            @foreach ($about['what']['pillars'] as $pillar)
                <li class="rounded-full bg-blue-950 px-6 py-2 text-sm font-bold uppercase tracking-wide text-yellow-400">
                    {{ $pillar }}
                </li>
            @endforeach
        </ul>
    </div>
</section>