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
        $posts = NewsPost::with(['submittedBy', 'reviewedBy', 'deletionRequestedBy'])
            ->orderByRaw("CASE moderation_status WHEN 'deletion_pending' THEN 1 WHEN 'pending' THEN 2 ELSE 3 END")
            ->latest()
            ->get();

        return view('admin.news.index', compact('posts'));
    }

    public function mine(): View
    {
        $posts = NewsPost::where('submitted_by', auth()->id())
            ->latest()
            ->get();

        return view('user.news.index', compact('posts'));
    }

    public function create(): View
    {
        if (auth()->user()?->role !== 'admin') {
            return view('user.news.create');
        }

        return view('admin.news.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $isAdmin = auth()->user()?->role === 'admin';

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
                : (auth()->user()?->nama ?? 'Tim Redaksi RISE'),
            'excerpt' => $validated['excerpt'],
            'content' => $this->cleanContent($validated['content']), // <- dibersihkan
            'image' => $imagePath,
            'published_at' => $validated['published_at'] ?? now()->toDateString(),
            'is_published' => $isAdmin,
            'moderation_status' => $isAdmin ? 'published' : 'pending',
            'submitted_by' => auth()->id(),
            'reviewed_by' => $isAdmin ? auth()->id() : null,
            'reviewed_at' => $isAdmin ? now() : null,
        ]);

        return redirect()
            ->route($isAdmin ? 'admin.news.index' : 'admin.news.mine')
            ->with('success', $isAdmin
                ? 'Berita berhasil ditambahkan dan dipublikasikan.'
                : 'Berita dikirim dan menunggu persetujuan admin.');
    }

    public function edit(NewsPost $news): View
    {
        $this->authorizeNewsOwner($news);

        if (auth()->user()?->role !== 'admin') {
            return view('user.news.edit', compact('news'));
        }

        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, NewsPost $news): RedirectResponse
    {
        $this->authorizeNewsOwner($news);
        $validated = $request->validate($this->rules());
        $isAdmin = auth()->user()?->role === 'admin';

        $data = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'author_name' => filled($validated['author_name'] ?? null)
                ? $validated['author_name']
                : ($news->author_name ?: (auth()->user()?->nama ?? 'Tim Redaksi RISE')),
            'excerpt' => $validated['excerpt'],
            'content' => $this->cleanContent($validated['content']), // <- dibersihkan
            'published_at' => $validated['published_at'] ?? $news->published_at,
            'is_published' => $isAdmin
                ? $request->boolean('is_published')
                : false,
        ];

        if (! $isAdmin) {
            $data['moderation_status'] = 'pending';
            $data['submitted_by'] = auth()->id();
            $data['reviewed_by'] = null;
            $data['reviewed_at'] = null;
            $data['rejection_reason'] = null;
            $data['deletion_requested_at'] = null;
            $data['deletion_requested_by'] = null;
        }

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

        return redirect()
            ->route($isAdmin ? 'admin.news.index' : 'admin.news.mine')
            ->with('success', $isAdmin
                ? 'Berita berhasil diperbarui.'
                : 'Perubahan berita dikirim dan menunggu persetujuan admin.');
    }

    public function destroy(NewsPost $news): RedirectResponse
    {
        $this->authorizeNewsOwner($news);

        if (auth()->user()?->role !== 'admin') {
            $news->update([
                'is_published' => false,
                'moderation_status' => 'deletion_pending',
                'deletion_requested_at' => now(),
                'deletion_requested_by' => auth()->id(),
            ]);

            return redirect()
                ->route('admin.news.mine')
                ->with('success', 'Permintaan hapus dikirim dan menunggu persetujuan admin.');
        }

        $imagePath = $news->image;
        $news->delete();

        if ($imagePath && !NewsPost::where('image', $imagePath)->exists()) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    public function approve(NewsPost $news): RedirectResponse
    {
        $news->update([
            'moderation_status' => 'published',
            'is_published' => true,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => null,
            'deletion_requested_at' => null,
            'deletion_requested_by' => null,
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita disunting dan disetujui.');
    }

    public function reject(Request $request, NewsPost $news): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $news->update([
            'moderation_status' => 'rejected',
            'is_published' => false,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_reason' => $validated['rejection_reason'] ?? null,
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita ditolak.');
    }

    public function approveDelete(NewsPost $news): RedirectResponse
    {
        $imagePath = $news->image;
        $news->delete();

        if ($imagePath && !NewsPost::where('image', $imagePath)->exists()) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('admin.news.index')->with('success', 'Permintaan hapus disetujui.');
    }

    public function rejectDelete(NewsPost $news): RedirectResponse
    {
        $news->update([
            'moderation_status' => 'published',
            'is_published' => true,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'deletion_requested_at' => null,
            'deletion_requested_by' => null,
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Permintaan hapus ditolak.');
    }

    private function authorizeNewsOwner(NewsPost $news): void
    {
        abort_unless(
            auth()->user()?->role === 'admin'
                || (int) $news->submitted_by === (int) auth()->id(),
            403
        );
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