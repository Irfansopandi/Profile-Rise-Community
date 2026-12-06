@extends('layouts.app')

@section('title', 'Jelajahi Program Kami — Rise Community')

@section('content')
<div class="rise-org-canvas relative overflow-x-clip">
@include('team.partials.org-backdrop')
<div class="relative z-10">
<section class="pt-28 pb-6">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="inline-flex items-center gap-2">
            <span class="h-3.5 w-1 rounded-full bg-[#FED804]" aria-hidden="true"></span>
            <span class="text-xs font-extrabold tracking-[0.16em] text-[#0B2559] uppercase">PROGRAM</span>
        </div>
        <h1 class="mt-3 text-3xl font-extrabold text-[#101828] sm:text-4xl">Jelajahi Program Kami</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
            Temukan berbagai program pengembangan diri, aksi sosial, dan ruang kolaborasi kreatif di Rise Community sesuai minat dan kebutuhanmu.
        </p>
    </div>
</section>

<section class="pt-6 pb-14 md:pt-8 md:pb-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start lg:gap-10">
            {{-- Sebelah Kiri: Daftar Kategori Vertikal --}}
            <aside class="lg:sticky lg:top-28 lg:col-span-3" aria-label="Filter kategori program">
                <div class="rounded-2xl border border-[#E2E8F0] bg-[#F1F5F9]/90 p-4 shadow-xs">
                    <div class="flex items-center gap-2 px-1">
                        <span class="h-3.5 w-1 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                        <h2 class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#0B2559]">
                            Kategori Program
                        </h2>
                    </div>

                    @if($categories->isNotEmpty())
                        <nav class="mt-3 flex flex-col gap-1.5" data-program-categories>
                            <a href="{{ route('programs.index') }}"
                               data-no-swup
                               data-program-cat-link
                               data-category-value=""
                               class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm transition-all duration-200 {{ !$category ? 'bg-[#0B2559] font-bold text-white shadow-sm' : 'font-semibold text-slate-600 hover:bg-white/80 hover:text-[#101828]' }}">
                                <span>Semua Program</span>
                                <span class="h-2 w-2 rounded-full bg-[#FED804] {{ !$category ? '' : 'hidden' }}" data-cat-dot aria-hidden="true"></span>
                            </a>

                            @foreach($categories as $cat)
                                @php $isActive = $category === $cat; @endphp
                                <a href="{{ route('programs.index', ['category' => $cat]) }}"
                                   data-no-swup
                                   data-program-cat-link
                                   data-category-value="{{ $cat }}"
                                   class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm transition-all duration-200 {{ $isActive ? 'bg-[#0B2559] font-bold text-white shadow-sm' : 'font-semibold text-slate-600 hover:bg-white/80 hover:text-[#101828]' }}">
                                    <span>{{ $cat }}</span>
                                    <span class="h-2 w-2 rounded-full bg-[#FED804] {{ $isActive ? '' : 'hidden' }}" data-cat-dot aria-hidden="true"></span>
                                </a>
                            @endforeach
                        </nav>
                    @else
                        <p class="mt-3 px-1 text-sm text-slate-500">Belum ada kategori tersedia.</p>
                    @endif
                </div>
            </aside>

            {{-- Sebelah Kanan: Pencarian + Card Program --}}
            <div class="lg:col-span-9">
                {{-- Baris Pencarian --}}
                <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="relative w-full sm:max-w-md">
                        <i data-lucide="search" class="pointer-events-none absolute left-4 top-1/2 z-10 h-4 w-4 -translate-y-1/2 text-[#0B2559]/60"></i>
                        <input type="search"
                               data-program-search
                               placeholder="{{ $category ? 'Cari program di kategori ' . $category . '...' : 'Cari program...' }}"
                               aria-label="Cari program"
                               class="relative z-0 w-full rounded-2xl border border-[#E2E8F0] bg-white py-3 pl-11 pr-4 text-sm font-medium text-[#101828] placeholder:text-slate-400 shadow-xs transition-[border-color,box-shadow] duration-200 focus:border-[#0B2559] focus:ring-4 focus:ring-[#0B2559]/10 focus:outline-none">
                    </div>

                    <p class="inline-flex items-center gap-2 self-start rounded-full bg-[#0B2559]/[0.08] px-3.5 py-1.5 text-xs font-bold text-[#0B2559] sm:self-auto">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#FED804]" aria-hidden="true"></span>
                        <span><span data-program-count>{{ $programs->count() }}</span> program tersedia</span>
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
                                            @include('programs.partials.card', ['program' => $program])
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
</div>
</div>
@endsection
