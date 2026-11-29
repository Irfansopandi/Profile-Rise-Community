@extends('layouts.app')

@section('title', 'Our Team — Rise Community')

@section('content')
<section class="bg-white pt-28 pb-10 border-b border-slate-200/80">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-[#101828] sm:text-4xl">Meet The Team</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
            Struktur pengurus, koordinator, mentor, dan anggota divisi di balik Rise Community.
        </p>
    </div>
</section>

<section class="bg-[#F5F8FC] py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-14">
        @forelse($groupedMembers as $division => $divisionMembers)
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <span class="h-6 w-1.5 rounded-full bg-[#FED804]"></span>
                    <h2 class="text-2xl font-extrabold text-[#101828]">{{ $division }}</h2>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    @foreach($divisionMembers as $member)
                        <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white p-4 text-center transition hover:-translate-y-1">
                            <div class="aspect-[3/4] w-full overflow-hidden rounded-lg bg-[#EBF3FE]">
                                @if($member->photo)
                                    <img src="{{ Storage::url($member->photo) }}"
                                         alt="{{ $member->nama }}"
                                         class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-3xl font-extrabold text-[#003EC3]">
                                        {{ strtoupper(substr($member->nama, 0, 2)) }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="mt-4 text-base font-bold text-[#101828]">{{ $member->nama }}</h3>
                            <p class="mt-1 text-xs font-semibold text-[#003EC3]">{{ $member->jabatan }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $member->kampus }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="rounded-xl border border-slate-200 bg-white p-12 text-center text-slate-500">
                Belum ada data anggota yang terdaftar di database. Tambahkan melalui Dashboard Admin.
            </div>
        @endforelse
    </div>
</section>
@endsection
