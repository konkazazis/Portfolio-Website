<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StarterHomepageController;
use App\Livewire\Admin\Category\CategoryManager;
use App\Livewire\Admin\Contact\ContactManager;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\Lead\LeadManager;
use App\Livewire\Admin\Offer\OfferManager;
use App\Livewire\Admin\Post\PostManager;
use App\Livewire\Admin\Pricing\PricingManager;
use App\Livewire\Admin\Project\ProjectManager;
use App\Livewire\Admin\Settings\Appearance as SettingsAppearance;
use App\Livewire\Admin\Settings\Profile as SettingsProfile;
use App\Livewire\Admin\Settings\Security as SettingsSecurity;
use App\Livewire\Admin\Settings\Social as SettingsSocial;
use Illuminate\Support\Facades\Route;

// ─── SEO ──────────────────────────────────────────────────────────────────────

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');
Route::get('/feed.xml', [FeedController::class, 'index'])->name('feed');

// Old URLs Google may still know about
Route::permanentRedirect('/datenschutz', '/privacy');
Route::permanentRedirect('/posts/how-to-create-any-bootable-usb-ready-for-any-os-installation', '/posts/how-to-create-any-bootable-usb-ready-for-any-os-installation-1');

// ─── Public Routes ────────────────────────────────────────────────────────────

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/library', [LibraryController::class, 'index'])->name('library');
Route::get('/library/{slug}', [LibraryController::class, 'show'])->name('library.show');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::view('/website-finder', 'website-finder')->name('website-finder');
Route::get('/website-finder/homepage/{lead}', StarterHomepageController::class)->middleware('signed')->name('website-finder.homepage');
Route::get('/work', [ProjectController::class, 'index'])->name('work');
Route::get('/work/{slug}', [ProjectController::class, 'show'])->name('work.show');
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/impressum', [LegalController::class, 'impressum'])->name('impressum');
Route::get('/privacy', [LegalController::class, 'privacy'])->name('privacy');

// Post-login redirect: admins go to CMS, everyone else to home
Route::get('/dashboard', function () {
    return auth()->user()?->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// ─── Admin CMS ────────────────────────────────────────────────────────────────

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboard::class)->name('dashboard');
    Route::get('/posts', PostManager::class)->name('posts.index');
    Route::get('/projects', ProjectManager::class)->name('projects.index');
    Route::get('/categories', CategoryManager::class)->name('categories.index');
    Route::get('/messages', ContactManager::class)->name('messages.index');
    Route::get('/leads', LeadManager::class)->name('leads.index');
    Route::get('/offers', OfferManager::class)->name('offers.index');
    Route::get('/pricing', PricingManager::class)->name('pricing.index');
    Route::redirect('/settings', '/admin/settings/profile')->name('settings');
    Route::get('/settings/profile', SettingsProfile::class)->name('settings.profile');
    Route::get('/settings/security', SettingsSecurity::class)->name('settings.security');
    Route::get('/settings/appearance', SettingsAppearance::class)->name('settings.appearance');
    Route::get('/settings/social', SettingsSocial::class)->name('settings.social');
});
