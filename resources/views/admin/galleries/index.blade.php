
@extends('admin.adminlayout.admin')

@section('title', 'Kelola Dokumentasi | Rise Admin')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Galeri Dokumentasi RISE</h1>
            <a href="{{ route('admin.galleries.create') }}" class="bg-blue-rise text-white px-4 py-2 rounded-md">+ Tambah Foto</a>
        </div>
    
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded-md mb-4">
                {{ session('success') }}
            </div>
        @endif
    
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($galleries as $item)
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="font-bold text-lg">{{ $item->title }}</h3>
                        <p class="text-xs text-gray-500 mb-2">{{ $item->event_date }}</p>
                        <p class="text-sm text-gray-700">{{ $item->description }}</p>

                        <div class="mt-4 flex items-center gap-4">
                            <a href="{{ route('admin.galleries.edit', $item->id) }}" class="text-[#003EC3] text-sm font-semibold hover:underline">Edit</a>
                            <form action="{{ route('admin.galleries.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus foto ini?')" class="text-red-600 text-sm font-semibold cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-3 text-gray-500 text-center py-8">Belum ada foto dokumentasi yang di-upload.</p>
            @endforelse
        </div>
    </div>
@endsection