<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function publishedPost(?Category $category = null): Post
{
    return Post::create([
        'user_id' => User::factory()->create()->id,
        'category_id' => $category?->id,
        'title' => 'A published post',
        'content' => 'Body',
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);
}

test('the blog index stays indexable', function () {
    publishedPost();

    $this->get(route('blog'))
        ->assertOk()
        ->assertDontSee('name="robots"', false);
});

test('category listings are noindexed and left out of the sitemap', function () {
    $category = Category::create(['name' => 'Laravel', 'slug' => 'laravel']);
    publishedPost($category);

    $this->get(route('blog', ['category' => 'laravel']))
        ->assertOk()
        ->assertSee('<meta name="robots" content="noindex, follow">', false);

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertDontSee('category=');
});

test('an unknown category is a 404', function () {
    publishedPost();

    $this->get(route('blog', ['category' => 'nonexistent']))->assertNotFound();
});

test('a page past the end of the blog is a 404', function () {
    publishedPost();

    $this->get(route('blog', ['page' => 2]))->assertNotFound();
});

test('an empty blog still renders', function () {
    $this->get(route('blog'))->assertOk();
});

test('sitemap uses the original published date for posts, not the modification date', function () {
    $post = publishedPost();
    $post->update(['title' => 'A published post (edited)']);

    $publishedAt = $post->published_at->toAtomString();
    $updatedAt = $post->updated_at->toAtomString();

    expect($updatedAt)->not->toBe($publishedAt);

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertSee($publishedAt)
        ->assertDontSee($updatedAt);
});

test('old urls redirect permanently', function (string $from, string $to) {
    $this->get($from)->assertMovedPermanently()->assertRedirect($to);
})->with([
    ['/datenschutz', '/privacy'],
    ['/posts/how-to-create-any-bootable-usb-ready-for-any-os-installation', '/posts/how-to-create-any-bootable-usb-ready-for-any-os-installation-1'],
]);

test('a post with a cover image uses it for the link preview and article header', function () {
    config(['filesystems.disks.r2.url' => 'https://cdn.example.com']);

    $post = publishedPost();
    $post->update(['cover_image' => 'posts/covers/my-cover.jpg']);

    $this->get(route('posts.show', $post->slug))
        ->assertOk()
        ->assertSee('https://cdn.example.com/posts/covers/my-cover.jpg')
        ->assertSee('property="og:image"', false)
        ->assertSee('name="twitter:image"', false);
});

test('a post without a cover image falls back to the default og image', function () {
    $post = publishedPost();

    $this->get(route('posts.show', $post->slug))
        ->assertOk()
        ->assertSee(asset('images/og-default.jpg'))
        ->assertDontSee('posts/covers');
});

test('the homepage targets its search terms', function () {
    $response = $this->get(route('home'))
        ->assertOk()
        ->assertSee('<title>Kazazis - Web Developer in Düsseldorf for Small Businesses</title>', false)
        ->assertSee('Web developer in Düsseldorf')
        ->assertSee('"@type": "ProfessionalService"', false);

    expect(substr_count($response->getContent(), '<h1'))->toBe(1);

    preg_match('/name="description"\s+content="([^"]*)"/', $response->getContent(), $description);

    expect(mb_strlen($description[1]))->toBeLessThanOrEqual(160);
});
