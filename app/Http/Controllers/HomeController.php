<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Sementara. Nama divisi mengikuti bidang di AGENTS.md dan harus
        // diganti sesuai keputusan tim. Nantinya diambil dari database.
        $divisions = [
            ['name' => 'Event Management', 'text' => 'Perencanaan dan pengelolaan seminar, workshop, dan kegiatan komunitas.'],
            ['name' => 'Creative Media & Content Creation', 'text' => 'Fotografi, videografi, desain grafis, dan produksi media digital.'],
            ['name' => 'Media & Journalism', 'text' => 'Penulisan berita, artikel, dan penyebaran informasi komunitas.'],
            ['name' => 'Technology & Development', 'text' => 'Pengembangan web dan aplikasi serta eksplorasi teknologi.'],
        ];

        return view('beranda.home', compact('divisions'));
    }
}