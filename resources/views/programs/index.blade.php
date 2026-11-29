@extends('layouts.app')

@section('title', 'Programs — Rise Community')

@section('content')
<section class="bg-white pt-28 pb-10 border-b border-slate-200/80">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-[#101828] sm:text-4xl">Explore What We Do</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
            Berbagai program pengembangan diri, aksi sosial, dan ruang kolaborasi kreatif di Rise Community.
        </p>

        @if($categories->isNotEmpty())
            <div class="mt-6 flex flex-wrap gap-2">
                <a href="{{ route('programs.index') }}"
                   class="rounded-full px-4 py-2 text-xs font-bold transition {{ !$category ? 'bg-[#101828] text-[#FED804]' : 'bg-[#F5F8FC] text-slate-600 hover:text-[#101828]' }}">
                    All Programs
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('programs.index', ['category' => $cat]) }}"
                       class="rounded-full px-4 py-2 text-xs font-bold transition {{ $category === $cat ? 'bg-[#101828] text-[#FED804]' : 'bg-[#F5F8FC] text-slate-600 hover:text-[#101828]' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="bg-[#F5F8FC] py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
            @forelse($programs as $program)
                <article class="flex flex-col overflow-hidden rounded-xl border border-slate-200/80 bg-white transition hover:-translate-y-1">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-slate-100">
                        <img src="{{ $program->image ? Storage::url($program->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                             alt="{{ $program->title }}"
                             class="h-full w-full object-cover">
                    </div>
                    <div class="flex flex-1 flex-col justify-between p-6">
                        <div>
                            <span class="inline-block rounded-full bg-[#EBF3FE] px-3 py-1 text-xs font-semibold text-[#003EC3]">
                                {{ $program->category }}
                            </span>
                            <h2 class="mt-3 text-xl font-bold text-[#101828]">{{ $program->title }}</h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $program->description }}</p>
                        </div>
                        <div class="mt-6 pt-3 border-t border-slate-100">
                            <a href="{{ route('programs.show', $program->slug) }}"
                               class="inline-flex items-center gap-2 text-sm font-bold text-[#003EC3] hover:text-[#101828]">
                                <span>Lihat Detail Program</span>
                                <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-3 rounded-xl border border-slate-200 bg-white p-12 text-center text-slate-500">
                    Belum ada program yang tersedia.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
