<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Member;
use App\Models\NewsPost;
use App\Models\Program;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            'members' => Member::count(),
            'activities' => Gallery::count(),
            'programs' => Program::count(),
            'collaborations' => config('about.stats.collaborations', 0),
        ];

        $programs = Program::where('is_featured', true)
            ->orderBy('sort_order')
            ->latest()
            ->take(3)
            ->get();

        $activities = Gallery::latest()->take(5)->get();

        $teamMembers = Member::whereIn('jabatan', ['Pembina', 'Mentor'])
            ->orderByRaw("FIELD(jabatan, 'Pembina', 'Mentor')")
            ->orderBy('nama')
            ->get();

        $newsPosts = NewsPost::where('is_published', true)
            ->orderByDesc('published_at')
            ->latest()
            ->take(3)
            ->get();

        $divisions = [
            ['name' => 'Event Management', 'text' => 'Perencanaan dan pengelolaan seminar, workshop, dan kegiatan komunitas.'],
            ['name' => 'Creative Media & Content Creation', 'text' => 'Fotografi, videografi, desain grafis, dan produksi media digital.'],
            ['name' => 'Media & Journalism', 'text' => 'Penulisan berita, artikel, dan penyebaran informasi komunitas.'],
            ['name' => 'Technology & Development', 'text' => 'Pengembangan web dan aplikasi serta eksplorasi teknologi.'],
        ];

        $about = config('about');

        return view('beranda.home', compact(
            'about',
            'stats',
            'programs',
            'activities',
            'teamMembers',
            'newsPosts',
            'divisions'
        ));
    }
}
