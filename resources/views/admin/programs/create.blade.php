@extends('admin.adminlayout.admin')

@section('title', 'Tambah Program — Rise Admin')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-xl border border-slate-200 shadow-sm">
    <h1 class="text-2xl font-bold mb-6">Tambah Program</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-md mb-4 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.programs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-semibold mb-1">Judul Program</label>
            <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Kategori</label>
            <input type="text" name="category" value="{{ old('category') }}" placeholder="Contoh: Workshop, Social, Creative" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', 0) }}" min="0" placeholder="0" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <p class="mt-1 text-xs text-slate-500">Isi 0 untuk program gratis (Rp.0).</p>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Harga Sebelum Diskon (Rp, Opsional)</label>
                <input type="number" name="original_price" value="{{ old('original_price') }}" min="0" placeholder="Contoh: 100000" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <p class="mt-1 text-xs text-slate-500">Isi lebih besar dari harga untuk menampilkan harga coret & diskon.</p>
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Deskripsi Singkat</label>
            <textarea name="description" rows="2" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Konten Lengkap (Opsional)</label>
            <textarea name="content" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('content') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Gambar Program (JPEG/PNG/WebP, maks. 2MB)</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full text-sm">
        </div>
        <div class="flex items-center gap-6">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_featured" value="1" checked>
                <span>Tampilkan di Homepage</span>
            </label>
            <div class="flex items-center gap-2">
                <label class="text-sm font-semibold">Urutan:</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="w-20 rounded-lg border border-slate-300 px-2 py-1 text-sm">
            </div>
        </div>
        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-[#003EC3] px-5 py-2 text-sm font-bold text-white cursor-pointer">Simpan</button>
            <a href="{{ route('admin.programs.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
</div>
@endsection
