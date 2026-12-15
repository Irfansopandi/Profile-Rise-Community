@extends('admin.adminlayout.admin')

@section('title', 'Rise Community | Anggota')

@section('content')
@php
    // Gaya badge per jabatan: hierarki terlihat dari warna (Mentor > Koordinator > Anggota)
    $jabatanStyle = [
        'Mentor'      => ['badge' => 'bg-[#101828] text-[#FED804]',            'label' => 'Mentor'],
        'Koordinator' => ['badge' => 'bg-[#FED804] text-[#101828]',            'label' => 'Koordinator'],
        'Anggota'     => ['badge' => 'bg-[#EAF0F8] text-[#475467]',            'label' => 'Anggota'],
    ];

    // Warna titik per divisi
    $divisiColor = [
        'Umum'                  => 'bg-slate-400',
        'RC News'               => 'bg-sky-500',
        'Event'                 => 'bg-orange-500',
        'Public Relations'      => 'bg-pink-500',
        'Community Development' => 'bg-emerald-500',
        'Media Kreatif'         => 'bg-purple-500',
        'Fullstack Developer'   => 'bg-blue-600',
    ];

    $jabatanCount = $dataMem->groupBy('jabatan')->map->count();
    $divisiCount  = $dataMem->groupBy('divisi')->map->count();

    $inputClass = 'mt-1 block w-full rounded-xl border border-[#D0D5DD] bg-white px-3 py-2.5 text-sm text-[#101828] shadow-sm placeholder:text-[#98A2B3] focus:border-[#FED804] focus:outline-none focus:ring-2 focus:ring-[#FED804]/50';
@endphp

<div class="min-h-screen bg-[#F5F8FC] px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- Header + ringkasan jabatan --}}
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-[#101828]">Anggota</h1>
                <p class="text-sm text-[#667085]">Kelola anggota berdasarkan divisi dan jabatan.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="rounded-full border border-[#E4EAF2] bg-white px-4 py-1.5 text-sm font-semibold text-[#101828]">
                    Total {{ $dataMem->count() }}
                </span>
                @foreach ($jabatanStyle as $nama => $s)
                    <span class="rounded-full px-4 py-1.5 text-sm font-semibold {{ $s['badge'] }}">
                        {{ $nama }} {{ $jabatanCount[$nama] ?? 0 }}
                    </span>
                @endforeach
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-col gap-6 lg:flex-row lg:items-start">

            {{-- FORM TAMBAH --}}
            <div class="w-full shrink-0 lg:sticky lg:top-6 lg:w-80">
                <form action="{{ route('member.add') }}" method="POST" enctype="multipart/form-data"
                      class="space-y-4 rounded-2xl border border-[#E4EAF2] bg-white p-5 shadow-sm">
                    @csrf
                    <h2 class="font-bold text-[#101828]">Tambah Anggota</h2>

                    <div>
                        <label for="nama" class="text-sm font-medium text-[#344054]">Nama</label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label for="nim" class="text-sm font-medium text-[#344054]">NIM</label>
                        <input type="text" name="nim" id="nim" value="{{ old('nim') }}"
                               class="{{ $inputClass }} @error('nim') !border-red-500 @enderror">
                        @error('nim')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kampus" class="text-sm font-medium text-[#344054]">Kampus</label>
                        <input type="text" name="kampus" id="kampus" value="{{ old('kampus') }}" class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label for="divisi" class="text-sm font-medium text-[#344054]">Divisi</label>
                        <select name="divisi" id="divisi" required class="{{ $inputClass }}">
                            <option value="" disabled {{ old('divisi') ? '' : 'selected' }}>-- Pilih Divisi --</option>
                            @foreach (array_keys($divisiColor) as $d)
                                <option value="{{ $d }}" @selected(old('divisi') === $d)>{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>

                    <fieldset>
                        <legend class="text-sm font-medium text-[#344054]">Jabatan</legend>
                        <div class="mt-2 grid grid-cols-3 gap-2">
                            @foreach ($jabatanStyle as $nama => $s)
                                <label class="cursor-pointer">
                                    <input type="radio" name="jabatan" value="{{ $nama }}" class="peer sr-only" required
                                           @checked(old('jabatan', 'Anggota') === $nama)>
                                    <span class="block rounded-lg border border-[#D0D5DD] px-2 py-2 text-center text-xs font-semibold text-[#475467] transition peer-checked:border-[#101828] peer-checked:bg-[#101828] peer-checked:text-[#FED804]">
                                        {{ $nama }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <div>
                        <label for="photo" class="text-sm font-medium text-[#344054]">Foto Profil (opsional)</label>
                        <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/jpg,image/webp"
                               class="mt-1 block w-full text-sm text-[#475467] file:mr-3 file:rounded-full file:border-0 file:bg-[#FED804] file:px-4 file:py-2 file:text-xs file:font-bold file:text-[#101828]">
                    </div>

                    <button type="submit"
                            class="w-full rounded-full bg-[#FED804] px-4 py-2.5 text-sm font-bold text-[#101828] transition hover:bg-[#ffe135]">
                        Tambah Anggota
                    </button>
                </form>
            </div>

            {{-- DAFTAR ANGGOTA --}}
            <div class="min-w-0 flex-1 space-y-4">

                {{-- Filter --}}
                <div class="flex flex-col gap-3 rounded-2xl border border-[#E4EAF2] bg-white p-4 shadow-sm sm:flex-row">
                    <input type="search" id="memberSearch" placeholder="Cari nama, NIM, atau kampus..."
                           class="{{ $inputClass }} !mt-0 sm:flex-1">
                    <select id="filterDivisi" class="{{ $inputClass }} !mt-0 sm:w-56">
                        <option value="">Semua Divisi</option>
                        @foreach (array_keys($divisiColor) as $d)
                            <option value="{{ $d }}">{{ $d }} ({{ $divisiCount[$d] ?? 0 }})</option>
                        @endforeach
                    </select>
                    <select id="filterJabatan" class="{{ $inputClass }} !mt-0 sm:w-44">
                        <option value="">Semua Jabatan</option>
                        @foreach (array_keys($jabatanStyle) as $j)
                            <option value="{{ $j }}">{{ $j }}</option>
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
                                    <th class="px-4 py-3">Anggota</th>
                                    <th class="px-4 py-3">Kampus</th>
                                    <th class="px-4 py-3">Divisi</th>
                                    <th class="px-4 py-3">Jabatan</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E4EAF2]" id="memberBody">
                                @foreach ($dataMem as $dm)
                                    @php
                                        $js = $jabatanStyle[$dm->jabatan]['badge'] ?? $jabatanStyle['Anggota']['badge'];
                                        $dc = $divisiColor[$dm->divisi] ?? 'bg-slate-400';
                                    @endphp
                                    <tr class="member-row transition hover:bg-[#F5F8FC]"
                                        data-search="{{ strtolower($dm->nama.' '.$dm->nim.' '.$dm->kampus) }}"
                                        data-divisi="{{ $dm->divisi }}"
                                        data-jabatan="{{ $dm->jabatan }}">
                                        <td class="px-4 py-3 text-[#667085]">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-3">
                                                @if (!empty($dm->photo))
                                                    <img src="{{ Storage::url($dm->photo) }}" alt="{{ $dm->nama }}"
                                                         class="h-10 w-10 shrink-0 rounded-full object-cover">
                                                @else
                                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#101828] text-sm font-bold text-[#FED804]">
                                                        {{ strtoupper(mb_substr($dm->nama, 0, 1)) }}
                                                    </span>
                                                @endif
                                                <div class="min-w-0">
                                                    <p class="truncate font-semibold text-[#101828]">{{ $dm->nama }}</p>
                                                    <p class="text-xs text-[#667085]">{{ $dm->nim }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-[#475467]">{{ $dm->kampus }}</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center gap-2 whitespace-nowrap text-[#344054]">
                                                <span class="h-2.5 w-2.5 rounded-full {{ $dc }}"></span>{{ $dm->divisi }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="inline-block rounded-full px-3 py-1 text-xs font-bold {{ $js }}">{{ $dm->jabatan }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <form action="{{ route('member.delete', $dm->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Yakin ingin menghapus {{ e($dm->nama) }}?')"
                                                        class="rounded-full px-3 py-1 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <p id="memberEmpty" class="{{ $dataMem->isEmpty() ? '' : 'hidden' }} px-4 py-12 text-center text-sm text-[#667085]">
                        {{ $dataMem->isEmpty() ? 'Data belum terisi.' : 'Tidak ada anggota yang cocok dengan filter.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const search = document.getElementById('memberSearch');
        const divisi = document.getElementById('filterDivisi');
        const jabatan = document.getElementById('filterJabatan');
        const rows = document.querySelectorAll('.member-row');
        const empty = document.getElementById('memberEmpty');

        function apply() {
            const q = search.value.trim().toLowerCase();
            let shown = 0;
            rows.forEach(function (row) {
                const ok =
                    (!q || row.dataset.search.includes(q)) &&
                    (!divisi.value || row.dataset.divisi === divisi.value) &&
                    (!jabatan.value || row.dataset.jabatan === jabatan.value);
                row.classList.toggle('hidden', !ok);
                if (ok) shown++;
            });
            if (rows.length) {
                empty.textContent = 'Tidak ada anggota yang cocok dengan filter.';
                empty.classList.toggle('hidden', shown > 0);
            }
        }

        [search, divisi, jabatan].forEach(function (el) {
            el.addEventListener('input', apply);
            el.addEventListener('change', apply);
        });
    })();
</script>
@endsection
