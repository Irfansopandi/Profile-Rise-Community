@extends('admin.adminlayout.admin')

@section('title', 'Rise Community | Pendaftar')

@section('content')
@php
    // Warna titik per divisi (sama dengan halaman Anggota)
    $divisiColor = [
        'Umum'                  => 'bg-slate-400',
        'RC News'               => 'bg-sky-500',
        'Event'                 => 'bg-orange-500',
        'Public Relations'      => 'bg-pink-500',
        'Community Development' => 'bg-emerald-500',
        'Media Kreatif'         => 'bg-purple-500',
        'Fullstack Developer'   => 'bg-blue-600',
    ];

    $divisiCount = $dataJoin->groupBy('divisi')->map->count();

    $inputClass = 'mt-1 block w-full rounded-xl border border-[#D0D5DD] bg-white px-3 py-2.5 text-sm text-[#101828] shadow-sm placeholder:text-[#98A2B3] focus:border-[#003EC3] focus:outline-none focus:ring-2 focus:ring-[#003EC3]/50';
@endphp

<div class="min-h-screen bg-[#F5F8FC] px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-[#101828]">Pendaftar</h1>
                <p class="text-sm text-[#667085]">Daftar calon anggota yang mengisi form bergabung.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="rounded-full bg-[#003EC3] px-4 py-1.5 text-sm font-semibold text-white">
                    Total {{ $dataJoin->count() }}
                </span>
            </div>
        </div>

        {{-- Filter --}}
        <div class="flex flex-col gap-3 rounded-2xl border border-[#E4EAF2] bg-white p-4 shadow-sm sm:flex-row">
            <input type="search" id="joinSearch" placeholder="Cari nama, NIM, kampus, atau no HP..."
                   class="{{ $inputClass }} !mt-0 sm:flex-1">
            <select id="joinDivisi" class="{{ $inputClass }} !mt-0 sm:w-56">
                <option value="">Semua Divisi</option>
                @foreach (array_keys($divisiColor) as $d)
                    <option value="{{ $d }}">{{ $d }} ({{ $divisiCount[$d] ?? 0 }})</option>
                @endforeach
            </select>
        </div>

        {{-- Tabel --}}
        <div class="overflow-hidden rounded-2xl border border-[#E4EAF2] bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#101828] text-xs uppercase tracking-wider text-white/80">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">NIM</th>
                            <th class="px-4 py-3">Kampus</th>
                            <th class="px-4 py-3">Divisi</th>
                            <th class="px-4 py-3">No HP</th>
                            <th class="px-4 py-3">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4EAF2]">
                        @foreach ($dataJoin as $dj)
                            @php $dc = $divisiColor[$dj->divisi] ?? 'bg-slate-400'; @endphp
                            <tr class="join-row transition hover:bg-[#F5F8FC]"
                                data-search="{{ strtolower($dj->nama.' '.$dj->nim.' '.$dj->kampus.' '.$dj->no_hp) }}"
                                data-divisi="{{ $dj->divisi }}">
                                <td class="px-4 py-3 text-[#667085]">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-semibold text-[#101828]">{{ $dj->nama }}</td>
                                <td class="px-4 py-3 text-[#475467]">{{ $dj->nim }}</td>
                                <td class="px-4 py-3 text-[#475467]">{{ $dj->kampus }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-2 whitespace-nowrap text-[#344054]">
                                        <span class="h-2.5 w-2.5 rounded-full {{ $dc }}"></span>{{ $dj->divisi }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-[#475467]">{{ $dj->no_hp }}</td>
                                <td class="min-w-[200px] max-w-xs px-4 py-3 text-[#475467]">{{ $dj->detail }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p id="joinEmpty" class="{{ $dataJoin->isEmpty() ? '' : 'hidden' }} px-4 py-12 text-center text-sm text-[#667085]">
                {{ $dataJoin->isEmpty() ? 'Belum ada pendaftar.' : 'Tidak ada pendaftar yang cocok dengan filter.' }}
            </p>
        </div>

    </div>
</div>

<script>
    (function () {
        const search = document.getElementById('joinSearch');
        const divisi = document.getElementById('joinDivisi');
        const rows = document.querySelectorAll('.join-row');
        const empty = document.getElementById('joinEmpty');

        function apply() {
            const q = search.value.trim().toLowerCase();
            let shown = 0;
            rows.forEach(function (row) {
                const ok =
                    (!q || row.dataset.search.includes(q)) &&
                    (!divisi.value || row.dataset.divisi === divisi.value);
                row.classList.toggle('hidden', !ok);
                if (ok) shown++;
            });
            if (rows.length) {
                empty.textContent = 'Tidak ada pendaftar yang cocok dengan filter.';
                empty.classList.toggle('hidden', shown > 0);
            }
        }

        [search, divisi].forEach(function (el) {
            el.addEventListener('input', apply);
            el.addEventListener('change', apply);
        });
    })();
</script>
@endsection