<?php

namespace App\Livewire\Admin\Post;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class PostManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';

    public string $filterStatus = '';

    public string $mode = 'list'; // list | create | edit

    public ?int $editingId = null;

    public string $title = '';

    public string $excerpt = '';

    public string $content = '';

    public string $status = 'draft';

    public ?int $category_id = null;

    public ?int $deletingId = null;

    /** @var TemporaryUploadedFile|null */
    public $contentImage;

    /** @var TemporaryUploadedFile|null */
    public $cover;

    public ?string $cover_image = null;

    public function updatedContentImage(): void
    {
        if (! $this->contentImage) {
            return;
        }

        $this->validate([
            'contentImage' => ['image', 'max:5120'],
        ]);

        $folder = $this->editingId
            ? Post::findOrFail($this->editingId)->slug
            : (Str::slug($this->title) ?: 'untitled');

        try {
            $path = $this->contentImage->store("posts/content/{$folder}", 'r2');

            if ($path === false) {
                throw new \RuntimeException('The r2 disk did not store the file.');
            }

            $this->dispatch('content-image-uploaded', url: Storage::disk('r2')->url($path));
        } catch (\Throwable $e) {
            Log::error('Failed to upload post content image: '.$e->getMessage());
            $this->dispatch('content-image-upload-failed');
        } finally {
            $this->contentImage = null;
        }
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'cover' => ['nullable', 'image', 'max:5120'],
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'title', 'excerpt', 'content', 'category_id', 'cover', 'cover_image']);
        $this->status = 'draft';
        $this->mode = 'create';
        $this->dispatch('post-loaded', content: '');
    }

    public function openEdit(int $id): void
    {
        $post = Post::findOrFail($id);

        $this->editingId = $post->id;
        $this->title = $post->title;
        $this->excerpt = $post->excerpt ?? '';
        $this->content = $post->content;
        $this->cover_image = $post->cover_image;
        $this->status = $post->status;
        $this->category_id = $post->category_id;
        $this->mode = 'edit';
        $this->dispatch('post-loaded', content: $post->content);
    }

    public function saveContent(string $html): void
    {
        $this->content = $html;
        if ($this->editingId) {
            Post::where('id', $this->editingId)->update(['content' => $html]);
        }
    }

    public function cancel(): void
    {
        $this->reset(['editingId', 'title', 'excerpt', 'content', 'category_id', 'cover', 'cover_image']);
        $this->status = 'draft';
        $this->mode = 'list';
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'slug' => $this->editingId
                ? Post::findOrFail($this->editingId)->slug
                : Post::generateSlug($this->title),
            'excerpt' => $this->excerpt ?: null,
            'content' => $this->content,
            'status' => $this->status,
            'category_id' => $this->category_id ?: null,
            'user_id' => auth()->id(),
        ];

        if ($this->cover) {
            if ($this->editingId) {
                $old = Post::findOrFail($this->editingId)->cover_image;
                if ($old) {
                    Storage::disk('r2')->delete($old);
                }
            }

            $data['cover_image'] = $this->cover->store('posts/covers', 'r2');
        }

        if ($this->editingId) {
            $post = Post::findOrFail($this->editingId);

            // Keep the original publish date; only stamp it on first publish.
            if ($this->status === 'published' && $post->published_at === null) {
                $data['published_at'] = now();
            }

            $post->update($data);
        } else {
            $data['published_at'] = $this->status === 'published' ? now() : null;
            Post::create($data);
        }

        $this->reset(['editingId', 'title', 'excerpt', 'content', 'category_id', 'cover', 'cover_image']);
        $this->status = 'draft';
        $this->mode = 'list';
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
    }

    public function cancelDelete(): void
    {
        $this->deletingId = null;
    }

    public function delete(): void
    {
        if ($this->deletingId) {
            $post = Post::findOrFail($this->deletingId);

            if ($post->cover_image) {
                Storage::disk('r2')->delete($post->cover_image);
            }

            $post->delete();
            $this->deletingId = null;
        }
    }

    public function render(): View
    {
        $posts = Post::query()
            ->with('category')
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->latest()
            ->paginate(15);

        $categories = Category::orderBy('name')->get();
        $recentPosts = Post::latest()->limit(40)->get(['id', 'title', 'status']);

        return view('livewire.admin.post.post-manager', compact('posts', 'categories', 'recentPosts'))
            ->layout('app', ['title' => 'Posts']);
    }
}
