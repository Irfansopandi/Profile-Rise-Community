@extends('admin.adminlayout.admin')

@section('title', 'Kelola Programs | Rise Admin')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-[#101828]">Kelola Programs</h1>
        <a href="{{ route('admin.programs.create') }}" class="rounded-lg bg-[#003EC3] px-4 py-2 text-sm font-bold text-white hover:bg-blue-800">+ Tambah Program</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($programs as $program)
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                <img src="{{ $program->image ? Storage::url($program->image) : Storage::url('rise-community/about/about-workshop.jpg') }}"
                     alt="{{ $program->title }}" class="w-full h-44 object-cover">
                <div class="p-4">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="rounded-full bg-[#EBF3FE] px-2.5 py-0.5 font-semibold text-[#003EC3]">{{ $program->category }}</span>
                        <span class="text-slate-500">{{ $program->is_featured ? 'Featured' : 'Standard' }}</span>
                    </div>
                    <h3 class="font-bold text-base text-[#101828]">{{ $program->title }}</h3>
                    <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $program->description }}</p>
                    <div class="mt-2.5 flex items-center gap-2 text-xs">
                        @if($program->hasDiscount())
                            <span class="text-slate-400 line-through">{{ $program->formattedOriginalPrice() }}</span>
                            <span class="rounded bg-[#FED804]/35 px-1.5 py-0.5 font-bold text-[#101828]">-{{ $program->discountPercent() }}%</span>
                        @endif
                        <span class="font-extrabold text-[#101828]">{{ $program->formattedPrice() }}</span>
                    </div>

                    <div class="mt-4 flex items-center gap-4 pt-3 border-t border-slate-100">
                        <a href="{{ route('admin.programs.edit', $program->id) }}" class="text-sm font-semibold text-[#003EC3] hover:underline">Edit</a>
                        <form action="{{ route('admin.programs.destroy', $program->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus program ini?')" class="text-sm font-semibold text-red-600 cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-3 text-center text-slate-500 py-8">Belum ada program.</p>
        @endforelse
    </div>
</div>
@endsection
