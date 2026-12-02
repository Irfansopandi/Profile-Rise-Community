@extends('layouts.app')

@section('title', 'Jelajahi Program Kami — Rise Community')

@section('content')
<section class="bg-white pt-28 pb-10 border-b border-slate-200/80">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-[#101828] sm:text-4xl">Jelajahi Program Kami</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
            Temukan berbagai program pengembangan diri, aksi sosial, dan ruang kolaborasi kreatif di Rise Community sesuai minat dan kebutuhanmu.
        </p>
    </div>
</section>

<section class="bg-[#F5F8FC] py-12 md:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start lg:gap-10">
            {{-- Sebelah Kiri: Daftar Kategori Vertikal --}}
            <aside class="lg:sticky lg:top-28 lg:col-span-3" aria-label="Filter kategori program">
                <h2 class="text-xs font-extrabold uppercase tracking-[0.14em] text-slate-500">
                    Kategori Program
                </h2>

                @if($categories->isNotEmpty())
                    <nav class="mt-3 flex flex-col gap-1.5 border-l border-slate-200/90" data-program-categories>
                        <a href="{{ route('programs.index') }}"
                           data-no-swup
                           data-program-cat-link
                           data-category-value=""
                           class="flex items-center justify-between rounded-r-xl border-l-2 px-4 py-2.5 text-sm transition-colors duration-200 {{ !$category ? 'border-[#FED804] bg-white font-bold text-[#101828] shadow-xs' : 'border-transparent font-medium text-slate-600 hover:border-slate-300 hover:bg-white/70 hover:text-[#101828]' }}">
                            <span>Semua Program</span>
                            <span class="h-2 w-2 rounded-full bg-[#FED804] {{ !$category ? '' : 'hidden' }}" data-cat-dot aria-hidden="true"></span>
                        </a>

                        @foreach($categories as $cat)
                            @php $isActive = $category === $cat; @endphp
                            <a href="{{ route('programs.index', ['category' => $cat]) }}"
                               data-no-swup
                               data-program-cat-link
                               data-category-value="{{ $cat }}"
                               class="flex items-center justify-between rounded-r-xl border-l-2 px-4 py-2.5 text-sm transition-colors duration-200 {{ $isActive ? 'border-[#FED804] bg-white font-bold text-[#101828] shadow-xs' : 'border-transparent font-medium text-slate-600 hover:border-slate-300 hover:bg-white/70 hover:text-[#101828]' }}">
                                <span>{{ $cat }}</span>
                                <span class="h-2 w-2 rounded-full bg-[#FED804] {{ $isActive ? '' : 'hidden' }}" data-cat-dot aria-hidden="true"></span>
                            </a>
                        @endforeach
                    </nav>
                @else
                    <p class="mt-3 text-sm text-slate-500">Belum ada kategori tersedia.</p>
                @endif
            </aside>

            {{-- Sebelah Kanan: Pencarian + Card Program --}}
            <div class="lg:col-span-9">
                {{-- Baris Pencarian --}}
                <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="relative w-full sm:max-w-md">
                        <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                        <input type="search"
                               data-program-search
                               placeholder="{{ $category ? 'Cari program di kategori ' . $category . '...' : 'Cari program...' }}"
                               aria-label="Cari program"
                               class="w-full rounded-xl border border-[#E2E8F0] bg-white py-2.5 pl-10 pr-4 text-sm text-[#101828] placeholder:text-slate-400 shadow-xs transition focus:border-[#101828] focus:outline-none">
                    </div>

                    <p class="text-xs font-semibold text-slate-500">
                        <span data-program-count>{{ $programs->count() }}</span> program tersedia
                    </p>
                </div>

                {{-- Area Hasil Card (Maks. 5 Card per Baris dengan Scroll Samping, Card ke-6 dst Turun ke Baris Baru) --}}
                <div data-program-results>
                    @if($programs->isNotEmpty())
                        <div data-programs-grid class="space-y-6">
                            @foreach($programs->chunk(5) as $rowIndex => $programRow)
                                <div data-program-row
                                     class="flex items-stretch gap-5 overflow-x-auto pb-2 snap-x snap-mandatory scroll-smooth [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                                    @foreach($programRow as $program)
                                        <div data-program-slot
                                             data-search-text="{{ strtolower($program->title . ' ' . $program->description . ' ' . $program->category) }}"
                                             data-aos="fade-up"
                                             data-aos-duration="1100"
                                             data-aos-delay="{{ min($loop->index * 100, 300) }}"
                                             class="w-[85%] shrink-0 snap-start sm:w-[320px] lg:w-[350px] xl:w-[389px]">
                                            <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E8F0] bg-[#F1F5F9] text-[#101828] shadow-xs transition-[transform,box-shadow,border-color,background-color] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1 hover:border-[#CBD5E1] hover:bg-[#EAF0F6] hover:shadow-[0_20px_40px_-16px_rgba(16,24,40,0.12)]">
                                                <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
                                                    <img src="{{ $program->image ? Storage::url($program->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                                                         alt="{{ $program->title }}"
                                                         class="h-full w-full object-cover transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.035]">
                                                    @if(filled($program->category))
                                                        <span class="absolute left-3 top-3 z-10 rounded-full border-0 bg-white/75 px-3 py-1 text-[11px] font-bold text-[#101828] shadow-xs backdrop-blur-md">
                                                            {{ $program->category }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="flex flex-1 flex-col justify-between p-5">
                                                    <div>
                                                        <h3 class="text-base font-bold text-[#101828] line-clamp-1">{{ $program->title }}</h3>
                                                        <p class="mt-2 min-h-[2.5rem] text-sm leading-relaxed text-slate-600 line-clamp-2">{{ $program->description }}</p>
                                                    </div>
                                                    <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-200/70 pt-3.5">
                                                        <div class="min-w-0">
                                                            @if($program->hasDiscount())
                                                                <div class="flex items-center gap-1.5">
                                                                    <span class="text-xs font-medium text-slate-400 line-through">
                                                                        {{ $program->formattedOriginalPrice() }}
                                                                    </span>
                                                                    <span class="rounded bg-[#FED804]/35 px-1.5 py-0.5 text-[10px] font-extrabold text-[#101828]">
                                                                        -{{ $program->discountPercent() }}%
                                                                    </span>
                                                                </div>
                                                            @endif
                                                            <span class="block text-base font-extrabold tracking-tight text-[#101828]">
                                                                {{ $program->formattedPrice() }}
                                                            </span>
                                                        </div>
                                                        <a href="{{ route('programs.show', $program->slug) }}"
                                                           aria-label="Daftar {{ $program->title }}"
                                                           class="group/btn inline-flex shrink-0 items-center gap-2 rounded-lg bg-[#FED804] px-4 py-2 text-xs font-bold text-[#101828] transition-[background-color,box-shadow,transform] duration-300 ease-out hover:bg-[#ffe135] hover:shadow-[0_8px_18px_-8px_rgba(220,159,0,0.55)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#101828] active:scale-[0.98]">
                                                            <span>Daftar</span>
                                                            <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-300 ease-out group-hover/btn:translate-x-1"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </article>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>

                        <div data-program-empty-search class="hidden rounded-2xl border border-[#E2E8F0] bg-white p-10 text-center text-sm text-slate-500">
                            Tidak ada program yang cocok dengan pencarian Anda pada kategori ini.
                        </div>
                    @else
                        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-12 text-center text-sm text-slate-500">
                            Belum ada program yang tersedia{{ $category ? ' pada kategori ' . $category : '' }}.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
