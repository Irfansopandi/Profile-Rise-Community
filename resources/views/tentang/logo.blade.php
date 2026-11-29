{{-- FILOSOFI LOGO --}}
<section class="py-16" aria-labelledby="logo">
    <div class="mx-auto w-5/6">
        <p class="text-sm font-bold uppercase tracking-wide text-blue-700">03 • Filosofi Logo</p>
        <h2 id="logo" class="mt-1 text-2xl font-extrabold text-blue-950 md:text-4xl">{{ $about['logo']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-gray-600">{{ $about['logo']['lead'] }}</p>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach ($about['logo']['items'] as $item)
                <article class="rounded-2xl bg-white p-6 shadow-md">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-yellow-400 text-lg font-extrabold text-blue-950">
                        {{ $loop->iteration }}
                    </span>
                    <h3 class="mt-4 text-lg font-bold text-blue-950">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $item['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>