@extends('admin.adminlayout.admin')

@section('title', 'Rise Community - Anggota')

@section('content')
@if($errors->any())
    <div class="bg-red-100 border border-red-500 text-red-700 px-4 py-3 rounded-md mb-4">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="container-class flex">
    
        <div class="form-left w-2/6 p-3">
            <form action="{{ route('member.add') }}" method="POST" enctype="multipart/form-data" class="flex flex-col space-y-4">
                @csrf
                <label for="nama" class="block text-sm font-medium text-gray-700">Name: </label>
                <input type="text" name="nama" id="nama" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        
                <label for="nim" class="block text-sm font-medium text-gray-700">NIM: </label>
                <input type="text" name="nim" value="{{ old('nim') }}" class="w-full rounded-md border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nim') border-red-500 @else border-gray-300 @enderror">
                @error('nim')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
        
                <label for="kampus" class="block text-sm font-medium text-gray-700">Kampus: </label>
                <input type="string" name="kampus" id="kampus" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        
                <div>
                    <label for="divisi" class="block text-sm font-medium text-gray-700">Divisi:</label>
                    <select name="divisi" id="divisi" required class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="" disabled selected>-- Pilih Divisi --</option>
                        <option value="Umum">Umum</option>
                        <option value="RC News">RC News</option>
                        <option value="Event">Event</option>
                        <option value="Public Relations">Public Relations</option>
                        <option value="Community Development">Community Development</option>
                        <option value="Media Kreatif">Media Kreatif</option>
                        <option value="Fullstack Developer">Fullstack Developer</option>
                    </select>
                </div>

                <fieldset class="space-y-2">
                    <legend class="block text-sm font-medium text-gray-700">Jabatan:</legend>
                    <div class="flex items-center space-x-4">
                        <label class="inline-flex items-center space-x-2 cursor-pointer">
                            <input type="radio" name="jabatan" value="Mentor" class="text-indigo-600 focus:ring-indigo-500" required>
                            <span class="text-sm text-gray-700">Mentor</span>
                        </label>
                        <label class="inline-flex items-center space-x-2 cursor-pointer">
                            <input type="radio" name="jabatan" value="Koordinator" class="text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm text-gray-700">Koordinator</span>
                        </label>
                        <label class="inline-flex items-center space-x-2 cursor-pointer">
                            <input type="radio" name="jabatan" value="Anggota" class="text-indigo-600 focus:ring-indigo-500" checked>
                            <span class="text-sm text-gray-700">Anggota</span>
                        </label>
                    </div>
                </fieldset>
        
                <div>
                    <label for="photo" class="block text-sm font-medium text-gray-700">Foto Profil (Opsional):</label>
                    <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/jpg,image/webp" class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#003EC3]">
                </div>

                <div class="button-form flex justify-center mt-2">
                    <button type="submit" class="bg-green-500 px-3 py-2 rounded-lg w-1/3 cursor-pointer">Add</button>
                </div>
            </form>
        </div>
    
        
        <div class="table-right overflow-x-auto rounded-lg w-5/6 p-5 border border-gray-200 shadow-sm">
            <table class="w-full border-collapse table-auto text-left text-sm text-gray-700">
                <thead class="bg-gray-300 text-xs uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">NIM</th>
                        <th class="px-4 py-3">Kampus</th>
                        <th class="px-4 py-3">Divisi</th>
                        <th class="px-4 py-3">Jabatan</th>
                    </tr>
                </thead>
        
                <tbody>
                    @forelse($dataMem as $dm)
                        <tr class="hover:bg-gray-200">
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3">{{ $dm->nama }}</td>
                            <td class="px-4 py-3">{{ $dm->nim }}</td>
                            <td class="px-4 py-3">{{ $dm->kampus }}</td>
                            <td class="px-4 py-3">{{ $dm->divisi }}</td>
                            <td class="px-4 py-3">{{ $dm->jabatan }}</td>
                            <td class="px-4 py-3">
                                <form action="{{ route('member.delete', $dm->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
        
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus?')" class="text-red-500 px-2 hover:text-emerald-500 cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <h1>
                            Data belum terisi
                        </h1>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection