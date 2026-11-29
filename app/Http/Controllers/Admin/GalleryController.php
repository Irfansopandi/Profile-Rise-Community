<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->get();
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'image'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'event_date' => 'nullable|date',
        ]);

        $imagePath = $request->file('image')->store('rise-community/gallery', 'public');

        Gallery::create([
            'title'       => $request->title,
            'description' => $request->description,
            'image'       => $imagePath,
            'event_date'  => $request->event_date,
        ]);

        return redirect()->route('admin.galleries.index')->with('success', 'Dokumentasi berhasil di-upload!');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'event_date'  => 'nullable|date',
        ]);

        $data = [
            'title'       => $request->title,
            'description' => $request->description,
            'event_date'  => $request->event_date,
        ];

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('rise-community/gallery', 'public');
            $oldImage = $gallery->image;
            $data['image'] = $newImage;
            $gallery->update($data);

            if ($oldImage && !Gallery::where('image', $oldImage)->exists()) {
                Storage::disk('public')->delete($oldImage);
            }
        } else {
            $gallery->update($data);
        }

        return redirect()->route('admin.galleries.index')->with('success', 'Dokumentasi berhasil diperbarui!');
    }

    public function destroy(Gallery $gallery)
    {
        $oldImage = $gallery->image;
        $gallery->delete();

        if ($oldImage && !Gallery::where('image', $oldImage)->exists()) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.galleries.index')->with('success', 'Dokumentasi berhasil dihapus!');
    }
}
