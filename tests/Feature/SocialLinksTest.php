<?php

use App\Livewire\Admin\Settings\Social;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function socialAdmin(): User
{
    return tap(User::factory()->create(), fn (User $user) => $user->forceFill(['is_admin' => true])->save());
}

test('the homepage shows the configured social links in the footer and hero', function () {
    Setting::store('social.github', 'https://github.com/example');
    Setting::store('social.x', 'https://x.com/example');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('https://github.com/example', false)
        ->assertSee('https://x.com/example', false)
        ->assertSee('aria-label="GitHub"', false)
        ->assertSee('aria-label="X"', false)
        ->assertDontSee('aria-label="Instagram"', false);
});

test('no social buttons render when nothing is configured', function () {
    foreach (['github', 'linkedin', 'instagram', 'x'] as $network) {
        Setting::store("social.{$network}", null);
    }

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('aria-label="GitHub"', false)
        ->assertDontSee('aria-label="LinkedIn"', false)
        ->assertDontSee('aria-label="Instagram"', false)
        ->assertDontSee('aria-label="X"', false);
});

test('the structured data lists the configured profiles', function () {
    Setting::store('social.instagram', 'https://instagram.com/example');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('https://instagram.com/example', false);
});

test('an admin can edit the social links from the CMS', function () {
    Livewire::actingAs(socialAdmin())
        ->test(Social::class)
        ->set('links.github', 'https://github.com/new')
        ->set('links.x', 'https://x.com/new')
        ->set('links.linkedin', 'not-a-url')
        ->call('save')
        ->assertHasErrors(['links.linkedin'])
        ->set('links.linkedin', 'https://www.linkedin.com/in/new')
        ->call('save')
        ->assertHasNoErrors();

    expect(Setting::many(['social.github', 'social.linkedin', 'social.x', 'social.instagram']))
        ->toBe([
            'social.github' => 'https://github.com/new',
            'social.linkedin' => 'https://www.linkedin.com/in/new',
            'social.x' => 'https://x.com/new',
            'social.instagram' => null,
        ]);
});

test('clearing a link hides it again', function () {
    Setting::store('social.github', 'https://github.com/example');

    Livewire::actingAs(socialAdmin())
        ->test(Social::class)
        ->set('links.github', '')
        ->call('save')
        ->assertHasNoErrors();

    expect(Setting::many(['social.github']))->toBe(['social.github' => null]);

    $this->get(route('home'))->assertDontSee('aria-label="GitHub"', false);
});

test('blog posts show the social links next to the author byline', function () {
    Setting::store('social.github', 'https://github.com/example');
    Setting::store('social.x', 'https://x.com/example');

    $post = Post::create([
        'user_id' => socialAdmin()->id,
        'title' => 'A published post',
        'content' => 'Body',
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);

    $this->get(route('posts.show', $post->slug))
        ->assertOk()
        ->assertSee('Konstantinos Kazazis')
        ->assertSee('https://github.com/example', false)
        ->assertSee('https://x.com/example', false)
        ->assertDontSee('aria-label="Instagram"', false);
});

test('the form keeps the links in the fields after submission and reload', function () {
    $admin = socialAdmin();

    Livewire::actingAs($admin)
        ->test(Social::class)
        ->set('links.github', 'https://github.com/new')
        ->set('links.x', 'https://x.com/new')
        ->call('save')
        ->assertHasNoErrors()
        ->assertSet('links.github', 'https://github.com/new')
        ->assertSet('links.x', 'https://x.com/new');

    // A fresh page load must show the saved links in the fields again.
    Livewire::actingAs($admin)
        ->test(Social::class)
        ->assertSet('links.github', 'https://github.com/new')
        ->assertSet('links.x', 'https://x.com/new')
        ->assertSet('links.linkedin', 'https://www.linkedin.com/in/konstantinos-kazazis-32a470228/')
        ->assertSet('links.instagram', '');
});

test('blog posts show share buttons pointing at the post', function () {
    $post = Post::create([
        'user_id' => socialAdmin()->id,
        'title' => 'A published post',
        'content' => 'Body',
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);

    $url = rawurlencode(route('posts.show', $post->slug));

    $this->get(route('posts.show', $post->slug))
        ->assertOk()
        ->assertSee('aria-label="Share on X"', false)
        ->assertSee('aria-label="Share on LinkedIn"', false)
        ->assertSee('aria-label="Copy link"', false)
        ->assertSee('https://twitter.com/intent/tweet?url='.$url, false)
        ->assertSee('https://www.linkedin.com/sharing/share-offsite/?url='.$url, false);
});

test('the CMS page requires an admin', function () {
    $this->get(route('admin.settings.social'))->assertRedirect();

    $this->actingAs(User::factory()->create())
        ->get(route('admin.settings.social'))
        ->assertForbidden();

    $this->actingAs(socialAdmin())
        ->get(route('admin.settings.social'))
        ->assertOk();
});
