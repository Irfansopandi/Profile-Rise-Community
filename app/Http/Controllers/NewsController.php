<?php

namespace App\Http\Controllers;

use App\Models\NewsPost;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $posts = NewsPost::where('is_published', true)
            ->orderByDesc('published_at')
            ->latest()
            ->get();

        return view('news.index', compact('posts'));
    }

    public function show(NewsPost $news): View
    {
        abort_unless($news->is_published, 404);

        $latestPosts = NewsPost::where('is_published', true)
            ->where('id', '!=', $news->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('news.show', compact('news', 'latestPosts'));
    }
}
