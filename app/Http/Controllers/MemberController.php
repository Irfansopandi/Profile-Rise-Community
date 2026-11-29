<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index()
    {
        $dataMem = Member::orderByRaw("FIELD(divisi, 'Umum') DESC")
            ->orderByRaw("FIELD(jabatan, 'Ketua', 'Koordinator', 'Mentor', 'Anggota')")
            ->orderBy('nama', 'asc')
            ->get();

        return view('admin.anggota', compact('dataMem'));
    }

    public function addMember(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|numeric|digits:8|unique:members,nim',
            'kampus' => 'required|string|max:255',
            'divisi' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('rise-community/team', 'public')
            : null;

        Member::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'kampus' => $request->kampus,
            'divisi' => $request->divisi,
            'jabatan' => $request->jabatan,
            'photo' => $photoPath,
        ]);

        return redirect()->route('member.index')->with('Succes', 'Data berhasil ditambahkan');
    }

    public function deleteMember($id)
    {
        $dataMem = Member::findOrFail($id);
        $photoPath = $dataMem->photo;
        $dataMem->delete();

        if ($photoPath && !Member::where('photo', $photoPath)->exists()) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('member.index')->with('succes', 'Data berhasil dihapus');
    }
}
