{{-- PERJALANAN ANGGOTA --}}
<section class="py-16" aria-labelledby="perjalanan">
    <div class="mx-auto w-5/6">
        <p class="text-sm font-bold uppercase tracking-wide text-blue-700">07 • Member Journey</p>
        <h2 id="perjalanan" class="mt-1 text-2xl font-extrabold text-blue-950 md:text-4xl">{{ $about['journey']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-gray-600">{{ $about['journey']['lead'] }}</p>

        <ol class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($about['journey']['steps'] as $step)
                <li class="rounded-2xl bg-white p-5 shadow-md">
                    <span class="inline-block rounded-full bg-blue-950 px-4 py-1 text-xs font-bold uppercase tracking-wide text-yellow-400">
                        {{ $loop->iteration }}. {{ $step['title'] }}
                    </span>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>

        <p class="mt-6 rounded-2xl bg-yellow-100 p-4 text-center font-semibold text-blue-950">
            {{ $about['journey']['note'] }}
        </p>
    </div>
</section>

{{-- YANG DIBAWA PULANG ANGGOTA --}}
<section class="bg-blue-50 py-16" aria-labelledby="dibawa-pulang">
    <div class="mx-auto w-5/6">
        <p class="text-sm font-bold uppercase tracking-wide text-blue-700">08 • Member Experience</p>
        <h2 id="dibawa-pulang" class="mt-1 text-2xl font-extrabold text-blue-950 md:text-4xl">{{ $about['takeaways']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-gray-600">{{ $about['takeaways']['lead'] }}</p>

        <div class="mt-8 grid gap-6 sm:grid-cols-2">
            @foreach ($about['takeaways']['items'] as $item)
                <article class="rounded-2xl border-l-4 border-yellow-400 bg-white p-6 shadow-md">
                    <h3 class="text-lg font-bold text-blue-950">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $item['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- BUDAYA --}}
<section class="py-16" aria-labelledby="budaya">
    <div class="mx-auto w-5/6">
        <p class="text-sm font-bold uppercase tracking-wide text-blue-700">09 • Our Culture</p>
        <h2 id="budaya" class="mt-1 text-2xl font-extrabold text-blue-950 md:text-4xl">{{ $about['culture']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-gray-600">{{ $about['culture']['lead'] }}</p>

        <div class="mt-8 grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl bg-white p-6 shadow-md">
                <h3 class="inline-block rounded-full bg-yellow-400 px-4 py-1 text-sm font-extrabold uppercase text-blue-950">{{ $about['culture']['we_title'] }}</h3>
                <ul class="mt-4 space-y-3">
                    @foreach ($about['culture']['we'] as $line)
                        <li class="flex gap-3 text-blue-950">
                            <span class="font-bold text-yellow-600" aria-hidden="true">&#10003;</span>
                            <span class="font-semibold">{{ $line }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-md">
                <h3 class="inline-block rounded-full bg-blue-100 px-4 py-1 text-sm font-extrabold uppercase text-blue-950">{{ $about['culture']['commit_title'] }}</h3>
                <ul class="mt-4 space-y-3">
                    @foreach ($about['culture']['commit'] as $line)
                        <li class="flex gap-3 text-blue-950">
                            <span class="font-bold text-blue-600" aria-hidden="true">&#10003;</span>
                            <span class="font-semibold">{{ $line }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <p class="mt-6 rounded-2xl bg-yellow-100 p-5 text-center text-lg font-semibold text-blue-950">
            {{ $about['culture']['note'] }}
        </p>
    </div>
</section>