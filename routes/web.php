<?php

use App\Http\Controllers\Admin\AdSlotController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DatabaseBackupController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Public Magazine Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/categories', [HomeController::class, 'categories'])->name('categories.index');
Route::get('/category/{slug}', [HomeController::class, 'category'])->name('category.show');
Route::get('/article/{slug}', [HomeController::class, 'article'])->name('article.show');
Route::post('/contact', [HomeController::class, 'storeContact'])->name('contact.store');

// Redirect Breeze /dashboard to /admin for admins or home otherwise
Route::get('/dashboard', function () {
    return auth()->user()?->is_admin
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Panel Routes
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Site Settings
        Route::get('/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::post('/settings', [SiteSettingController::class, 'update'])->name('settings.update');

        // Database SQL Backup
        Route::get('/backup/download', [DatabaseBackupController::class, 'download'])->name('backup.download');

        // Media Upload (Rich Text Editor -> ImageKit)
        Route::post('/media/upload', [MediaController::class, 'upload'])->name('media.upload');

        // Navbar / Menu Builder
        Route::get('/menu', [MenuItemController::class, 'index'])->name('menu.index');
        Route::post('/menu', [MenuItemController::class, 'store'])->name('menu.store');
        Route::put('/menu/{menuItem}', [MenuItemController::class, 'update'])->name('menu.update');
        Route::delete('/menu/{menuItem}', [MenuItemController::class, 'destroy'])->name('menu.destroy');
        Route::post('/menu/reorder', [MenuItemController::class, 'reorder'])->name('menu.reorder');

        // Articles CRUD
        Route::resource('articles', ArticleController::class)->except(['show']);

        // Categories CRUD
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Static Pages CRUD
        Route::resource('pages', PageController::class)->except(['show']);

        // Ad Slots Manager
        Route::get('/ads', [AdSlotController::class, 'index'])->name('ads.index');
        Route::put('/ads/{adSlot}', [AdSlotController::class, 'update'])->name('ads.update');

        // Contact Messages Inbox
        Route::get('/messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::patch('/messages/{message}/toggle-read', [ContactMessageController::class, 'toggleRead'])->name('messages.toggle-read');
        Route::delete('/messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');
    });

require __DIR__.'/auth.php';

// Dynamic Static Pages Catch-All (must remain last)
Route::get('/{slug}', [HomeController::class, 'page'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('page.show');
