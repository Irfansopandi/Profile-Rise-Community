<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category');
        $categories = Program::query()->select('category')->distinct()->pluck('category');

        $programs = Program::query()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view('programs.index', compact('programs', 'categories', 'category'));
    }

    public function show(Program $program): View
    {
        $relatedPrograms = Program::where('id', '!=', $program->id)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('programs.show', compact('program', 'relatedPrograms'));
    }
}
