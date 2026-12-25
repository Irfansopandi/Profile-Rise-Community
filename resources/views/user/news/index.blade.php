@extends('layouts.app')

@section('title', 'Berita Saya | RISE Community')

@section('content')
<div class="rise-org-canvas min-h-screen py-8 pt-28">
    <div class="mx-auto max-w-5xl px-4 sm:px-6">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#003EC3]">News & Artikel</p>
                <h1 class="mt-1 text-2xl font-extrabold text-[#101828]">Berita Saya</h1>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('profile.edit', ['tab' => 'naskah']) }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-[#101828]">Halaman News</a>
                <a href="{{ route('admin.news.create') }}" class="rounded-full bg-[#FED804] px-4 py-2 text-sm font-bold text-[#101828]">+ Buat Berita</a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-800">{{ session('success') }}</div>
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            @forelse($posts as $post)
                @php
                    $status = match ($post->moderation_status ?? 'published') {
                        'pending' => ['Menunggu Verifikasi', 'bg-amber-100 text-amber-800'],
                        'deletion_pending' => ['Menunggu Persetujuan Hapus', 'bg-red-100 text-red-800'],
                        'rejected' => ['Ditolak', 'bg-red-100 text-red-800'],
                        'draft' => ['Draft', 'bg-slate-100 text-slate-700'],
                        default => ['Dipublikasikan', 'bg-green-100 text-green-800'],
                    };
                @endphp
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    @if($post->image)
                        <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="h-44 w-full object-cover">
                    @else
                        <div class="h-44 bg-gradient-to-br from-[#0B2559] to-[#003EC3]"></div>
                    @endif
                    <div class="p-5">
                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $status[1] }}">{{ $status[0] }}</span>
                        <h2 class="mt-3 font-extrabold text-[#101828]">{{ $post->title }}</h2>
                        <p class="mt-2 line-clamp-2 text-sm text-slate-600">{{ $post->excerpt }}</p>
                        @if($post->rejection_reason)
                            <p class="mt-3 rounded-lg bg-red-50 p-3 text-xs text-red-700">Alasan: {{ $post->rejection_reason }}</p>
                        @endif
                        <div class="mt-4 flex items-center gap-3 border-t border-slate-100 pt-4">
                            @if(($post->moderation_status ?? 'published') !== 'deletion_pending')
                                <a href="{{ route('admin.news.edit', $post->id) }}" class="text-sm font-bold text-[#003EC3]">Edit</a>
                                <form action="{{ route('admin.news.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Ajukan penghapusan berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-bold text-red-600">Ajukan Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="sm:col-span-2 rounded-2xl border border-dashed border-slate-300 bg-white py-12 text-center">
                    <p class="font-bold text-[#101828]">Belum ada berita</p>
                    <p class="mt-1 text-sm text-slate-500">Mulai dengan membuat berita pertama Anda.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
