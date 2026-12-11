<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class PostController extends Controller
{
    public function show(string $slug): View
    {
        $post = Post::published()
            ->with(['user', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        $next = Post::published()
            ->where('published_at', '<', $post->published_at)
            ->latest('published_at')
            ->first(['id', 'title', 'slug', 'published_at'])
            ?? Post::published()
                ->whereKeyNot($post->id)
                ->latest('published_at')
                ->first(['id', 'title', 'slug', 'published_at']);

        $related = Post::published()
            ->whereKeyNot($post->id)
            ->orderByRaw('case when category_id = ? then 0 else 1 end', [$post->category_id ?? 0])
            ->latest('published_at')
            ->take(3)
            ->get(['id', 'category_id', 'title', 'slug', 'published_at']);

        return view('blog-post', compact('post', 'next', 'related'));
    }
}
