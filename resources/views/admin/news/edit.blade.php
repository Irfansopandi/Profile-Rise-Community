@extends('admin.adminlayout.admin')

@section('title', 'Edit Berita | Rise Admin')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-xl border border-slate-200 shadow-sm">
    <h1 class="text-2xl font-bold mb-6">Edit Berita</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-md mb-4 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-semibold mb-1">Judul Berita</label>
            <input type="text" name="title" value="{{ old('title', $news->title) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-sm font-semibold mb-1">Kategori</label>
                <input type="text" name="category" value="{{ old('category', $news->category) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Pembuat / Penulis</label>
                <input type="text" name="author_name" value="{{ old('author_name', $news->author_name) }}" placeholder="Tim Redaksi RISE" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Tanggal Publikasi</label>
                <input type="date" name="published_at" value="{{ old('published_at', $news->published_at?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Ringkasan (Excerpt)</label>
            <textarea name="excerpt" rows="2" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('excerpt', $news->excerpt) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Isi Berita</label>
            <textarea name="content" rows="5" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('content', $news->content) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Thumbnail</label>
            @if($news->image)
                <img src="{{ Storage::url($news->image) }}" alt="{{ $news->title }}" class="h-32 w-52 object-cover rounded-lg mb-2 border">
            @endif
            <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full text-sm">
        </div>
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_published" value="1" {{ old('is_published', $news->is_published) ? 'checked' : '' }}>
            <span>Publikasikan</span>
        </label>
        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-[#003EC3] px-5 py-2 text-sm font-bold text-white cursor-pointer">Perbarui</button>
            <a href="{{ route('admin.news.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
</div>
@endsection
