{{-- DIVISI --}}
<section id="divisi" class="bg-gray-100 py-16">
    <div class="mx-auto w-5/6">
        <div class="mx-auto mb-10 max-w-2xl text-center">
            <h2 class="text-2xl font-extrabold text-gray-900 md:text-3xl">Divisi Kami</h2>
            <p class="mt-3 text-gray-600">Pilih bidang yang sesuai dengan minat dan tujuanmu.</p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($divisions as $division)
                <article class="flex flex-col rounded-lg border-t-4 border-yellow-500 bg-white p-6 shadow-md transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="text-3xl font-extrabold text-yellow-500">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <h3 class="mt-2 text-lg font-bold text-gray-900">{{ $division['name'] }}</h3>
                    <p class="mt-2 mb-4 text-sm leading-relaxed text-gray-600">{{ $division['text'] }}</p>
                    <a href="#" class="mt-auto text-sm font-bold text-gray-900 hover:text-yellow-700">
                        Lihat detail &rarr;
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>