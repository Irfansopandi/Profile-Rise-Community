<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Page | RISE Community</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F8FC] text-slate-700 antialiased">

    <section id="join" class="py-16" aria-labelledby="join-title">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 id="join-title" class="text-2xl font-extrabold text-[#101828] md:text-4xl">Bergabung dengan RISE Community</h2>
            <p class="mt-3 max-w-3xl text-slate-600">Isi data diri kamu di bawah ini untuk mendaftar sebagai anggota RISE Community.</p>

            <div class="mt-8 grid items-stretch gap-8 lg:grid-cols-12">
                {{-- Panel kiri --}}
                <div class="flex flex-col justify-between rounded-2xl bg-[#101828] p-8 text-white lg:col-span-5">
                    <div>
                        <span class="inline-block rounded-full bg-[#FED804] px-4 py-1 text-xs font-bold uppercase tracking-wide text-[#101828]">Join</span>
                        <p class="mt-6 text-xl font-bold leading-relaxed md:text-2xl">
                            “Tumbuh, berkarya, dan berdampak bersama RISE Community.”
                        </p>
                    </div>
                    <p class="mt-8 border-t border-white/15 pt-4 text-xs font-semibold tracking-wider text-[#FED804] uppercase">
                        Grow • Inspire • Empower
                    </p>
                </div>

                {{-- Form --}}
                <div class="rounded-2xl border border-slate-200/80 bg-white p-8 lg:col-span-7">
                    <h3 class="text-lg font-extrabold text-[#101828]">Form Pendaftaran</h3>

                    @if ($errors->any())
                        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            <ul class="list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('auth.add') }}" method="post" class="mt-5 space-y-5">
                        @csrf

                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="nama" class="mb-1.5 block text-sm font-semibold text-[#101828]">Nama</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                                    placeholder="Nama lengkap"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 placeholder:text-slate-400 focus:border-[#101828] focus:outline-none focus:ring-2 focus:ring-[#FED804]">
                            </div>

                            <div>
                                <label for="nim" class="mb-1.5 block text-sm font-semibold text-[#101828]">NIM</label>
                                <input type="number" id="nim" name="nim" value="{{ old('nim') }}" required
                                    placeholder="Nomor induk mahasiswa"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 placeholder:text-slate-400 focus:border-[#101828] focus:outline-none focus:ring-2 focus:ring-[#FED804]">
                            </div>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="kampus" class="mb-1.5 block text-sm font-semibold text-[#101828]">Kampus</label>
                                <input type="text" id="kampus" name="kampus" value="{{ old('kampus') }}" required
                                    placeholder="Asal kampus"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 placeholder:text-slate-400 focus:border-[#101828] focus:outline-none focus:ring-2 focus:ring-[#FED804]">
                            </div>

                            <div>
                                <label for="divisi" class="mb-1.5 block text-sm font-semibold text-[#101828]">Divisi</label>
                                <input type="text" id="divisi" name="divisi" value="{{ old('divisi') }}" required
                                    placeholder="Divisi yang diminati"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 placeholder:text-slate-400 focus:border-[#101828] focus:outline-none focus:ring-2 focus:ring-[#FED804]">
                            </div>
                        </div>

                        <div>
                            <label for="no_hp" class="mb-1.5 block text-sm font-semibold text-[#101828]">No. HP</label>
                            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required
                                placeholder="08xxxxxxxxxx"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 placeholder:text-slate-400 focus:border-[#101828] focus:outline-none focus:ring-2 focus:ring-[#FED804]">
                        </div>

                        <div>
                            <label for="detail" class="mb-1.5 block text-sm font-semibold text-[#101828]">Detail</label>
                            <textarea id="detail" name="detail" rows="4"
                                placeholder="Ceritakan singkat motivasi atau pengalamanmu"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 placeholder:text-slate-400 focus:border-[#101828] focus:outline-none focus:ring-2 focus:ring-[#FED804]">{{ old('detail') }}</textarea>
                        </div>

                        <button type="submit"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-[#101828] px-6 py-3 text-sm font-bold text-[#FED804] transition hover:bg-[#1d2939] focus:outline-none focus:ring-2 focus:ring-[#FED804] focus:ring-offset-2 md:w-auto">
                            Daftar!
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

</body>
</html>