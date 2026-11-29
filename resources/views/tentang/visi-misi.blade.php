{{-- VISI DAN MISI --}}
<section id="visi-misi" class="bg-blue-50 py-16" aria-labelledby="visi-misi-title">
    <div class="mx-auto w-5/6">
        <p class="text-sm font-bold uppercase tracking-wide text-blue-700">04 • Our Direction</p>
        <h2 id="visi-misi-title" class="mt-1 text-2xl font-extrabold text-blue-950 md:text-4xl">{{ $about['direction']['title'] }}</h2>
        <p class="mt-3 max-w-3xl text-gray-600">{{ $about['direction']['lead'] }}</p>

        <div class="mt-8 grid gap-8 lg:grid-cols-2">
            <div class="rounded-2xl bg-blue-950 p-8 text-white">
                <span class="inline-block rounded-full bg-yellow-400 px-4 py-1 text-xs font-bold uppercase tracking-wide text-blue-950">Visi</span>
                <p class="mt-5 text-xl font-bold leading-relaxed md:text-2xl">{{ $about['direction']['vision'] }}</p>
            </div>

            <div>
                <h3 class="text-xl font-extrabold text-blue-950">Misi RISE Community</h3>
                <ol class="mt-4 space-y-3">
                    @foreach ($about['direction']['missions'] as $mission)
                        <li class="flex items-center gap-4 rounded-2xl bg-white p-4 shadow-md">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-yellow-400 font-bold text-blue-950">
                                {{ $loop->iteration }}
                            </span>
                            <span class="text-sm font-semibold leading-relaxed text-blue-950">{{ $mission }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>