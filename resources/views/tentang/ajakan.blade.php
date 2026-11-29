{{-- PENUTUP / AJAKAN BERGABUNG --}}
<section class="bg-blue-950 py-16 text-white">
    <div class="mx-auto w-5/6">
        <p class="inline-block rounded-full bg-yellow-400 px-4 py-1 text-xs font-bold uppercase tracking-wide text-blue-950">
            {{ $about['closing']['eyebrow'] }}
        </p>
        <h2 class="mt-4 text-3xl font-extrabold md:text-5xl">{{ $about['closing']['title'] }}</h2>
        <p class="mt-3 text-xl font-bold text-yellow-400">{{ $about['tagline'] }}</p>
        <p class="mt-3 max-w-2xl text-blue-100">{{ $about['closing']['text'] }}</p>

        <div class="mt-8 rounded-2xl bg-white/10 p-6">
            <h3 class="font-extrabold uppercase tracking-wide text-yellow-400">{{ $about['closing']['join_title'] }}</h3>
            <ul class="mt-3 space-y-1 text-sm text-blue-50">
                <li>Instagram &amp; TikTok: <span class="font-semibold">{{ $about['closing']['instagram_tiktok'] }}</span></li>
                <li>Email:
                    <a href="mailto:{{ $about['closing']['email'] }}" class="font-semibold underline hover:text-yellow-400">
                        {{ $about['closing']['email'] }}
                    </a>
                </li>
            </ul>
            <p class="mt-4 text-sm italic text-blue-200">{{ $about['closing']['invite'] }}</p>
        </div>

        <a href="{{ route('auth.join') }}"
           class="mt-8 inline-block rounded-full bg-yellow-400 px-8 py-3 text-sm font-bold text-blue-950 transition hover:bg-yellow-300">
            Daftar Sekarang
        </a>
    </div>
</section>