<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Mews\Purifier\Facades\Purifier;

class NewsController extends Controller
{
    public function index(): View
    {
        $posts = NewsPost::orderByDesc('published_at')->latest()->get();

        return view('admin.news.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.news.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $slug = Str::slug($validated['title']) ?: Str::lower(Str::random(8));
        if (NewsPost::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::lower(Str::random(5));
        }

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('rise-community/news', 'public')
            : null;

        NewsPost::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'author_name' => filled($validated['author_name'] ?? null)
                ? $validated['author_name']
                : (auth()->user()?->name ?? 'Tim Redaksi RISE'),
            'excerpt' => $validated['excerpt'],
            'content' => $this->cleanContent($validated['content']), // <- dibersihkan
            'image' => $imagePath,
            'published_at' => $validated['published_at'] ?? now()->toDateString(),
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(NewsPost $news): View
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, NewsPost $news): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $data = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'author_name' => filled($validated['author_name'] ?? null)
                ? $validated['author_name']
                : ($news->author_name ?: (auth()->user()?->name ?? 'Tim Redaksi RISE')),
            'excerpt' => $validated['excerpt'],
            'content' => $this->cleanContent($validated['content']), // <- dibersihkan
            'published_at' => $validated['published_at'] ?? $news->published_at,
            'is_published' => $request->boolean('is_published'),
        ];

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('rise-community/news', 'public');
            $oldImagePath = $news->image;
            $data['image'] = $newImagePath;
            $news->update($data);

            if ($oldImagePath && !NewsPost::where('image', $oldImagePath)->exists()) {
                Storage::disk('public')->delete($oldImagePath);
            }
        } else {
            $news->update($data);
        }

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(NewsPost $news): RedirectResponse
    {
        $imagePath = $news->image;
        $news->delete();

        if ($imagePath && !NewsPost::where('image', $imagePath)->exists()) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Aturan validasi dipakai bersama oleh store() dan update().
     */
    private function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'author_name' => 'nullable|string|max:120',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'published_at' => 'nullable|date',
            'is_published' => 'nullable|boolean',
        ];
    }

    /**
     * Bersihkan HTML isi berita dengan profil "news" (daftar putih tag),
     * lalu tolak jika hasilnya kosong.
     */
    private function cleanContent(string $html): string
    {
        $clean = Purifier::clean($html, 'news');

        if (trim(strip_tags($clean)) === '') {
            throw ValidationException::withMessages([
                'content' => 'Isi berita kosong atau tidak valid.',
            ]);
        }

        return $clean;
    }
}