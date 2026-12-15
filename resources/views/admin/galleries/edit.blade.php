@extends('admin.adminlayout.admin')

@section('title', 'Edit Dokumentasi | Rise Admin')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-xl border border-slate-200 shadow-sm">
    <h1 class="text-2xl font-bold mb-6">Edit Dokumentasi</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-md mb-4 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold mb-1">Judul Dokumentasi</label>
            <input type="text" name="title" value="{{ old('title', $gallery->title) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Tanggal Kegiatan</label>
            <input type="date" name="event_date" value="{{ old('event_date', $gallery->event_date) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $gallery->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Foto Saat Ini</label>
            @if($gallery->image)
                <img src="{{ Storage::url($gallery->image) }}" alt="{{ $gallery->title }}" class="h-36 w-56 object-cover rounded-lg mb-2 border">
            @endif
            <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full text-sm">
            <p class="text-xs text-slate-500 mt-1">Kosongkan jika tidak ingin mengganti foto (maks. 2MB, JPEG/PNG/WebP).</p>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-[#003EC3] px-5 py-2 text-sm font-bold text-white cursor-pointer">Simpan Perubahan</button>
            <a href="{{ route('admin.galleries.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
</div>
@endsection
