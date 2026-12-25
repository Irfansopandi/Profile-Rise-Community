@extends('admin.adminlayout.admin')

@section('title', 'Kelola News & Updates | Rise Admin')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-[#101828]">Kelola News &amp; Updates</h1>
        <a href="{{ route('admin.news.create') }}" class="rounded-lg bg-[#003EC3] px-4 py-2 text-sm font-bold text-white hover:bg-blue-800">+ Tambah Berita</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
    @endif
    @if(auth()->user()?->role === 'admin')
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                <p class="text-xs font-bold uppercase text-amber-700">Verifikasi Konten</p>
                <p class="mt-1 text-2xl font-extrabold">{{ $posts->where('moderation_status', 'pending')->count() }}</p>
            </div>
            <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="text-xs font-bold uppercase text-red-700">Permintaan Hapus</p>
                <p class="mt-1 text-2xl font-extrabold">{{ $posts->where('moderation_status', 'deletion_pending')->count() }}</p>
            </div>
            <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                <p class="text-xs font-bold uppercase text-green-700">Sudah Terpublikasi</p>
                <p class="mt-1 text-2xl font-extrabold">{{ $posts->where('moderation_status', 'published')->count() }}</p>
            </div>
        </div>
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
                    @php
                        $statusLabel = match ($post->moderation_status ?? 'published') {
                            'pending' => ['Menunggu Verifikasi', 'bg-amber-100 text-amber-800'],
                            'deletion_pending' => ['Menunggu Persetujuan Hapus', 'bg-red-100 text-red-800'],
                            'rejected' => ['Ditolak', 'bg-red-100 text-red-800'],
                            'draft' => ['Draft', 'bg-slate-100 text-slate-700'],
                            default => ['Publik', 'bg-green-100 text-green-800'],
                        };
                    @endphp
                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $statusLabel[1] }}">{{ $statusLabel[0] }}</span>
                    <h3 class="font-bold text-base text-[#101828] line-clamp-2">{{ $post->title }}</h3>
                    <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $post->excerpt }}</p>

                    <div class="mt-4 flex items-center gap-4 pt-3 border-t border-slate-100">
                        <a href="{{ route('admin.news.edit', $post->id) }}" class="text-sm font-semibold text-[#003EC3] hover:underline">Edit</a>
                        @if(auth()->user()?->role === 'admin' && $post->moderation_status === 'pending')
                            <form action="{{ route('admin.news.approve', $post->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-sm font-semibold text-green-700">Setujui</button>
                            </form>
                            <form action="{{ route('admin.news.reject', $post->id) }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Tolak berita ini?')" class="text-sm font-semibold text-red-600">Tolak</button>
                            </form>
                        @elseif(auth()->user()?->role === 'admin' && $post->moderation_status === 'deletion_pending')
                            <form action="{{ route('admin.news.approve-delete', $post->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-sm font-semibold text-green-700">Setujui Hapus</button>
                            </form>
                            <form action="{{ route('admin.news.reject-delete', $post->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-sm font-semibold text-blue-700">Tolak Hapus</button>
                            </form>
                        @else
                            <form action="{{ route('admin.news.destroy', $post->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Ajukan penghapusan berita ini?')" class="text-sm font-semibold text-red-600 cursor-pointer">
                                    {{ auth()->user()?->role === 'admin' ? 'Hapus' : 'Ajukan Hapus' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-3 text-center text-slate-500 py-8">Belum ada berita.</p>
        @endforelse
    </div>
</div>
@endsection
