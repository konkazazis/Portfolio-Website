<?php

use App\Livewire\Admin\Post\PostManager;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function makePost(array $attributes = []): Post
{
    return Post::create(array_merge([
        'user_id' => User::factory()->create()->id,
        'title' => 'Original title',
        'content' => 'Original content',
        'status' => 'published',
        'published_at' => now()->subWeek(),
    ], $attributes));
}

test('editing a published post keeps the original published date', function () {
    $post = makePost();
    $originalPublishedAt = $post->published_at;

    Livewire::actingAs($post->user)
        ->test(PostManager::class)
        ->call('openEdit', $post->id)
        ->set('title', 'Reworked title')
        ->set('status', 'published')
        ->call('save');

    $post->refresh();

    expect($post->title)->toBe('Reworked title')
        ->and($post->published_at->toDateTimeString())->toBe($originalPublishedAt->toDateTimeString())
        ->and($post->updated_at->greaterThan($post->created_at))->toBeTrue();
});

test('publishing a draft stamps published_at only on first publish', function () {
    $post = makePost(['status' => 'draft', 'published_at' => null]);

    Livewire::actingAs($post->user)
        ->test(PostManager::class)
        ->call('openEdit', $post->id)
        ->set('status', 'published')
        ->call('save');

    $post->refresh();
    expect($post->published_at)->not->toBeNull();
    $firstPublishedAt = $post->published_at->toDateTimeString();

    Livewire::actingAs($post->user)
        ->test(PostManager::class)
        ->call('openEdit', $post->id)
        ->set('content', 'Reworked content')
        ->set('status', 'published')
        ->call('save');

    expect($post->refresh()->published_at->toDateTimeString())->toBe($firstPublishedAt);
});

test('creating a published post sets published_at', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(PostManager::class)
        ->call('openCreate')
        ->set('title', 'New post')
        ->set('content', 'Body')
        ->set('status', 'published')
        ->call('save');

    $post = Post::where('title', 'New post')->firstOrFail();

    expect($post->status)->toBe('published')
        ->and($post->published_at)->not->toBeNull();
});

test('unpublishing keeps the original published date so republishing restores it', function () {
    $post = makePost();
    $originalPublishedAt = $post->published_at->toDateTimeString();

    Livewire::actingAs($post->user)
        ->test(PostManager::class)
        ->call('openEdit', $post->id)
        ->set('status', 'draft')
        ->call('save');

    $post->refresh();
    expect($post->status)->toBe('draft')
        ->and($post->published_at->toDateTimeString())->toBe($originalPublishedAt);

    Livewire::actingAs($post->user)
        ->test(PostManager::class)
        ->call('openEdit', $post->id)
        ->set('status', 'published')
        ->call('save');

    expect($post->refresh()->published_at->toDateTimeString())->toBe($originalPublishedAt);
});
