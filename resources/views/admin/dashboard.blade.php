@extends('admin.adminlayout.admin')

@section('title', 'Rise Community | Beranda')

@section('content')
@php
    // Data bisa dikirim dari controller. Kalau belum ada, dipakai nilai default.
    $stats = $stats ?? [
        'pendaftar'      => 0,
        'pendaftar_baru' => 0,
        'galeri'         => 0,
        'event'          => 0,
    ];
    $latestRegistrants = $latestRegistrants ?? collect();
    $latestGalleries   = $latestGalleries ?? collect();

    $link = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
@endphp

<div class="min-h-screen bg-[#F5F8FC] px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-8">

        {{-- Welcome Banner --}}
        <section class="relative overflow-hidden rounded-3xl bg-[#101828] px-6 py-10 sm:px-10 sm:py-12">
            <div class="relative z-10 max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#8FB0FF]">Grow • Inspire • Empower</span>
                <h1 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl">
                    Selamat datang di dashboard <span class="text-[#8FB0FF]">admin!</span>
                </h1>
                <p class="mt-3 text-sm leading-relaxed text-white/80 sm:text-base">
                    Kelola pendaftar, dokumentasi event, dan konten Rise Community dari satu tempat.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('admin.galleries.index') }}"
                       class="inline-flex items-center gap-2 rounded-full bg-[#003EC3] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#0034A3]">
                        Kelola Galeri
                    </a>
                    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:border-white/85">
                        Lihat Website
                    </a>
                </div>
            </div>

            {{-- Aksen kurva brand --}}
            <svg viewBox="0 0 400 120" fill="none" xmlns="http://www.w3.org/2000/svg"
                 class="pointer-events-none absolute -bottom-1 right-0 w-64 sm:w-96">
                <path d="M40 120C140 110 260 65 400 0V120H40Z" fill="#1d2939"/>
                <path d="M0 120C130 95 255 55 400 22V65C265 88 155 112 75 120H0Z" fill="#003EC3"/>
            </svg>
        </section>

        {{-- Statistik --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['label' => 'Total Pendaftar',  'value' => $stats['pendaftar'],      'note' => 'Seluruh anggota yang mendaftar'],
                ['label' => 'Pendaftar Baru',   'value' => $stats['pendaftar_baru'], 'note' => '7 hari terakhir'],
                ['label' => 'Dokumentasi',      'value' => $stats['galeri'],         'note' => 'Foto di galeri'],
                ['label' => 'Event',            'value' => $stats['event'],          'note' => 'Event terdokumentasi'],
                ['label' => 'Verifikasi Berita', 'value' => $stats['news_pending'] ?? 0, 'note' => 'Konten dan penghapusan'],
            ] as $i => $card)
                <div class="group rounded-2xl border border-[#E4EAF2] bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#475467]">{{ $card['label'] }}</p>
                        <span class="h-2.5 w-2.5 rounded-full {{ $i % 2 === 0 ? 'bg-[#003EC3]' : 'bg-[#101828]' }}"></span>
                    </div>
                    <p class="mt-3 text-3xl font-extrabold text-[#101828]">{{ number_format($card['value']) }}</p>
                    <p class="mt-1 text-xs text-[#667085]">{{ $card['note'] }}</p>
                </div>
            @endforeach
        </section>

        {{-- Aksi Cepat --}}
        <section>
            <h2 class="mb-4 text-lg font-bold text-[#101828]">Aksi Cepat</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                @foreach ([
                    ['title' => 'Galeri Dokumentasi', 'desc' => 'Tambah atau ubah foto dan detail event.', 'route' => 'admin.galleries'],
                    ['title' => 'Data Pendaftar',     'desc' => 'Lihat dan kelola anggota yang bergabung.', 'route' => 'admin.registrants'],
                    ['title' => 'Halaman Website',    'desc' => 'Periksa tampilan publik Rise Community.', 'route' => null],
                ] as $action)
                    <a href="{{ $action['route'] ? $link($action['route']) : url('/') }}"
                       class="rounded-2xl border border-[#E4EAF2] bg-white p-5 transition hover:border-[#003EC3] hover:shadow-md">
                        <h3 class="font-bold text-[#101828]">{{ $action['title'] }}</h3>
                        <p class="mt-1 text-sm text-[#667085]">{{ $action['desc'] }}</p>
                        <span class="mt-4 inline-block text-sm font-semibold text-[#101828] underline decoration-[#003EC3] decoration-2 underline-offset-4">Buka &rarr;</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Tabel & Galeri Terbaru --}}
        <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Pendaftar terbaru --}}
            <div class="overflow-hidden rounded-2xl border border-[#E4EAF2] bg-white lg:col-span-2">
                <div class="flex items-center justify-between border-b border-[#E4EAF2] px-5 py-4">
                    <h2 class="font-bold text-[#101828]">Pendaftar Terbaru</h2>
                    <a href="{{ $link('admin.registrants') }}" class="text-sm font-semibold text-[#101828] hover:underline">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#F5F8FC] text-xs uppercase tracking-wider text-[#667085]">
                            <tr>
                                <th class="px-5 py-3">Nama</th>
                                <th class="px-5 py-3">NIM</th>
                                <th class="px-5 py-3">Kampus</th>
                                <th class="px-5 py-3">Divisi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4EAF2]">
                            @forelse ($latestRegistrants as $r)
                                <tr class="hover:bg-[#F5F8FC]/60">
                                    <td class="px-5 py-3 font-medium text-[#101828]">{{ $r->nama }}</td>
                                    <td class="px-5 py-3 text-[#475467]">{{ $r->nim }}</td>
                                    <td class="px-5 py-3 text-[#475467]">{{ $r->kampus }}</td>
                                    <td class="px-5 py-3">
                                        <span class="rounded-full bg-[#003EC3]/10 px-3 py-1 text-xs font-semibold text-[#003EC3]">{{ $r->divisi }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-10 text-center text-[#667085]">Belum ada pendaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Galeri terbaru --}}
            <div class="rounded-2xl border border-[#E4EAF2] bg-white">
                <div class="flex items-center justify-between border-b border-[#E4EAF2] px-5 py-4">
                    <h2 class="font-bold text-[#101828]">Galeri Terbaru</h2>
                    <a href="{{ $link('admin.galleries') }}" class="text-sm font-semibold text-[#101828] hover:underline">Kelola</a>
                </div>
                <ul class="divide-y divide-[#E4EAF2]">
                    @forelse ($latestGalleries as $g)
                        <li class="flex items-center gap-3 px-5 py-3">
                            <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-[#101828]">
                                @if (!empty($g->image))
                                    <img src="{{ Storage::url($g->image) }}" alt="{{ $g->title ?? 'Galeri' }}" class="h-full w-full object-cover">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#101828]">{{ $g->title ?? 'Tanpa judul' }}</p>
                                <p class="text-xs text-[#667085]">{{ optional($g->created_at)->diffForHumans() }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="px-5 py-10 text-center text-sm text-[#667085]">Belum ada dokumentasi.</li>
                    @endforelse
                </ul>
            </div>
        </section>

    </div>
</div>
@endsection