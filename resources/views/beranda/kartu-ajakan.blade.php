{{-- KARTU AJAKAN (menimpa bagian bawah hero) --}}
<section class="relative z-10 mx-auto -mt-20 grid w-5/6 md:grid-cols-3" aria-label="Aksi cepat">
    <article class="flex flex-col items-center gap-3 bg-gray-100 p-8 text-center text-gray-900">
        <h2 class="text-xl font-bold">Bergabung</h2>
        <p class="max-w-xs text-sm text-gray-600">Jadi bagian dari komunitas dan kembangkan potensimu.</p>
        <a href="{{ route('auth.join') }}"
           class="mt-auto rounded-full bg-yellow-500 px-6 py-2.5 text-sm font-bold text-gray-900 transition hover:bg-yellow-400">
            Daftar Sekarang
        </a>
    </article>

    <article class="flex flex-col items-center gap-3 bg-gray-900 p-8 text-center text-white">
        <h2 class="text-xl font-bold">Jelajahi Divisi</h2>
        <p class="max-w-xs text-sm text-gray-300">Kenali bidang, mentor, dan anggota di setiap divisi.</p>
        <a href="#divisi"
           class="mt-auto rounded-full bg-white px-6 py-2.5 text-sm font-bold text-gray-900 transition hover:bg-gray-100">
            Lihat Divisi
        </a>
    </article>

    <article class="flex flex-col items-center gap-3 bg-yellow-500 p-8 text-center text-gray-900">
        <h2 class="text-xl font-bold">Lihat Kegiatan</h2>
        <p class="max-w-xs text-sm">Dokumentasi seminar, workshop, dan aktivitas komunitas.</p>
        <a href="#"
           class="mt-auto rounded-full bg-white px-6 py-2.5 text-sm font-bold text-gray-900 transition hover:bg-gray-100">
            Buka Galeri
        </a>
    </article>
</section>