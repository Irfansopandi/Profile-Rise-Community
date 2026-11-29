<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $closing = config('about.closing');

        return view('contact.index', compact('closing'));
    }
}
