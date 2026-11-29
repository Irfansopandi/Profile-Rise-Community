{{-- HERO --}}
<section class="bg-blue-950 text-white">
    <div class="mx-auto w-5/6 py-16 md:py-24">
        <p class="inline-block rounded-full bg-yellow-400 px-4 py-1 text-xs font-bold uppercase tracking-wide text-blue-950">
            Introducing the community
        </p>
        <h1 class="mt-4 text-4xl font-extrabold md:text-6xl">RISE Community</h1>
        <p class="mt-3 text-xl font-bold text-yellow-400 md:text-2xl">{{ $about['tagline'] }}</p>
        <p class="mt-4 max-w-2xl text-lg leading-relaxed text-blue-100">{{ $about['intro'] }}</p>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('auth.join') }}"
               class="rounded-full bg-yellow-400 px-7 py-3 text-sm font-bold text-blue-950 transition hover:bg-yellow-300">
                Daftar Sekarang
            </a>
            <a href="#visi-misi"
               class="rounded-full border-2 border-white/60 px-7 py-3 text-sm font-bold text-white transition hover:bg-white hover:text-blue-950">
                Lihat Visi &amp; Misi
            </a>
        </div>
    </div>
</section>