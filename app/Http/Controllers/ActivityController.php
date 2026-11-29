<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Contracts\View\View;

class ActivityController extends Controller
{
    public function index(): View
    {
        $activities = Gallery::latest()->get();

        return view('activities.index', compact('activities'));
    }
}
