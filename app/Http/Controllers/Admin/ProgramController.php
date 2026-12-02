<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::orderBy('sort_order')->latest()->get();

        return view('admin.programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'nullable|integer|min:0',
            'original_price' => 'nullable|integer|min:0',
            'description' => 'required|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $slug = Str::slug($validated['title']);
        if (Program::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(5));
        }

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('rise-community/programs', 'public')
            : null;

        Program::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'price' => $validated['price'] ?? 0,
            'original_price' => $validated['original_price'] ?? null,
            'description' => $validated['description'],
            'content' => $validated['content'] ?? null,
            'image' => $imagePath,
            'is_featured' => $request->boolean('is_featured', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'nullable|integer|min:0',
            'original_price' => 'nullable|integer|min:0',
            'description' => 'required|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'price' => $validated['price'] ?? 0,
            'original_price' => $validated['original_price'] ?? null,
            'description' => $validated['description'],
            'content' => $validated['content'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ];

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('rise-community/programs', 'public');
            $oldImagePath = $program->image;
            $data['image'] = $newImagePath;
            $program->update($data);

            if ($oldImagePath && !Program::where('image', $oldImagePath)->exists()) {
                Storage::disk('public')->delete($oldImagePath);
            }
        } else {
            $program->update($data);
        }

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $imagePath = $program->image;
        $program->delete();

        if ($imagePath && !Program::where('image', $imagePath)->exists()) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil dihapus.');
    }
}
