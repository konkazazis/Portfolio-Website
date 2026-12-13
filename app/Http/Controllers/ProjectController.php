<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Contracts\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::published()
            ->orderBy('order')
            ->get();

        $latestPosts = Post::published()
            ->with('category')
            ->latest('published_at')
            ->take(3)
            ->get(['id', 'category_id', 'title', 'slug', 'published_at']);

        return view('work', compact('projects', 'latestPosts'));
    }

    public function show(string $slug): View
    {
        $project = Project::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $siblings = Project::published()->orderBy('order')->get(['id', 'title', 'slug']);
        $index = $siblings->search(fn ($p) => $p->id === $project->id);
        $next = $siblings->count() > 1 ? $siblings[($index + 1) % $siblings->count()] : null;

        $latestPosts = Post::published()
            ->with('category')
            ->latest('published_at')
            ->take(3)
            ->get(['id', 'category_id', 'title', 'slug', 'published_at']);

        return view('project', compact('project', 'next', 'latestPosts'));
    }
}
