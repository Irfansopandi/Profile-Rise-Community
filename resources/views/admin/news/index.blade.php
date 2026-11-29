@extends('admin.adminlayout.admin')

@section('title', 'Kelola News & Updates — Rise Admin')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-[#101828]">Kelola News &amp; Updates</h1>
        <a href="{{ route('admin.news.create') }}" class="rounded-lg bg-[#003EC3] px-4 py-2 text-sm font-bold text-white hover:bg-blue-800">+ Tambah Berita</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($posts as $post)
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                <img src="{{ $post->image ? Storage::url($post->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                     alt="{{ $post->title }}" class="w-full h-44 object-cover">
                <div class="p-4">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="rounded-full bg-[#003EC3] px-2.5 py-0.5 font-semibold text-white">{{ $post->category }}</span>
                        <span class="text-slate-500">{{ $post->published_at?->format('d M Y') }}</span>
                    </div>
                    <h3 class="font-bold text-base text-[#101828] line-clamp-2">{{ $post->title }}</h3>
                    <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $post->excerpt }}</p>

                    <div class="mt-4 flex items-center gap-4 pt-3 border-t border-slate-100">
                        <a href="{{ route('admin.news.edit', $post->id) }}" class="text-sm font-semibold text-[#003EC3] hover:underline">Edit</a>
                        <form action="{{ route('admin.news.destroy', $post->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus berita ini?')" class="text-sm font-semibold text-red-600 cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-3 text-center text-slate-500 py-8">Belum ada berita.</p>
        @endforelse
    </div>
</div>
@endsection
