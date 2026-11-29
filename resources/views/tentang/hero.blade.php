@component('partials.page-hero', [
    'eyebrow' => 'About Us',
    'title' => 'RISE Community',
    'highlight' => $about['tagline'],
    'highlightBreak' => true,
    'description' => $about['intro'],
])
    <div class="flex flex-wrap gap-4">
        <a href="{{ route('auth.join') }}"
           class="inline-flex items-center gap-2 rounded-full bg-[#FED804] px-6 py-3 text-sm font-bold text-[#101828] transition hover:bg-[#ffe135]">
            <span>Daftar Sekarang</span>
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </a>
        <a href="#visi-misi"
           class="inline-flex items-center gap-2 rounded-full border border-white/60 bg-white/10 px-6 py-3 text-sm font-semibold text-white backdrop-blur-xs transition hover:bg-white hover:text-[#101828]">
            <span>Lihat Visi &amp; Misi</span>
        </a>
    </div>
@endcomponent
