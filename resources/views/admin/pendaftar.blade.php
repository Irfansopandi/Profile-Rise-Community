
@extends('admin.adminlayout.admin')

@section('title', 'Rise Community | Pendaftar')

@section('content')
    <div class="table-right overflow-x-auto rounded-lg w-full p-5 border border-gray-200 shadow-sm">
        <table class="w-full border-collapse table-auto text-left text-sm text-gray-700">
            <thead class="bg-gray-300 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">NIM</th>
                    <th class="px-4 py-3">Kampus</th>
                    <th class="px-4 py-3">Divisi</th>
                    <th class="px-4 py-3">No Hp</th>
                    <th class="px-4 py-3">Detail</th>
                </tr>
            </thead>
        
            <tbody>
                @forelse($dataJoin as $dj)
                    <tr>
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">{{ $dj->nama }}</td>
                        <td class="px-4 py-3">{{ $dj->nim }}</td>
                        <td class="px-4 py-3">{{ $dj->kampus }}</td>
                        <td class="px-4 py-3">{{ $dj->divisi }}</td>
                        <td class="px-4 py-3">{{ $dj->no_hp }}</td>
                        <td class="px-4 py-3">{{ $dj->detail }}</td>
                    </tr>
                @empty
                    <h1>
                        Belum ada pendafar
                    </h1>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection