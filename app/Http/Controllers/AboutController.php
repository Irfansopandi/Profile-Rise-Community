<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    /**
     * Halaman Tentang Kami.
     * Kontennya dibaca dari config/about.php.
     */
    public function index(): View
    {
        return view('tentang.index', ['about' => config('about')]);
    }
}