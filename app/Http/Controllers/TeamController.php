<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Contracts\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $members = Member::orderByRaw("FIELD(divisi, 'Umum') DESC")
            ->orderByRaw("FIELD(jabatan, 'Ketua', 'Koordinator', 'Mentor', 'Anggota')")
            ->orderBy('nama')
            ->get();

        $groupedMembers = $members->groupBy('divisi');

        return view('team.index', compact('members', 'groupedMembers'));
    }
}
