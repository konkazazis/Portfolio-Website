<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

class LibraryController extends Controller
{
    public function index(): View
    {
        $components = collect(config()->array('library'));
        $latestPosts = $this->latestPosts();

        return view('library', compact('components', 'latestPosts'));
    }

    public function show(string $slug): View
    {
        $component = config("library.{$slug}");
        abort_unless($component, 404);

        $code = trim(File::get(static::componentPath($slug)));
        $updatedAt = static::updatedAt($slug);

        $slugs = array_keys(config('library'));
        $index = array_search($slug, $slugs, true);
        $nextSlug = $slugs[($index + 1) % count($slugs)];
        $next = [...config("library.{$nextSlug}"), 'slug' => $nextSlug];
        $latestPosts = $this->latestPosts();

        return view('library-component', compact('slug', 'component', 'code', 'updatedAt', 'next', 'latestPosts'));
    }

    private function latestPosts(): Collection
    {
        return Post::published()
            ->with('category')
            ->latest('published_at')
            ->take(3)
            ->get(['id', 'category_id', 'title', 'slug', 'published_at']);
    }

    public static function componentPath(string $slug): string
    {
        return resource_path("views/library/components/{$slug}.blade.php");
    }

    public static function updatedAt(string $slug): Carbon
    {
        return Carbon::createFromTimestamp(File::lastModified(static::componentPath($slug)));
    }
}
