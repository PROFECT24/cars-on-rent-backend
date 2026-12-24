<?php

use App\Http\Controllers\Site\BlogController;
use App\Http\Controllers\Site\ReferenceSiteController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\CrudController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ReferenceSiteController::class, 'home'])->name('home');
Route::get('/site/reference.js', [ReferenceSiteController::class, 'script'])->name('site.reference-script');
Route::get('/cms-content', [ReferenceSiteController::class, 'content'])->name('site.content');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::redirect('/blog.html', '/blog', 301);
Route::get('/post.html', function () {
    $post = \App\Models\Post::query()->where('legacy_id', request('id'))->firstOrFail();
    return redirect()->route('blog.show', $post->slug, 301);
});
Route::redirect('/login', '/admin/login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/setup', [AuthController::class, 'setup'])->name('setup');
    Route::post('/setup', [AuthController::class, 'storeSetup'])->name('setup.store');
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:6,1')->name('authenticate');
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::post('/media/upload', [CrudController::class, 'uploadMedia'])->name('media.upload');
        Route::get('/{module}', [ModuleController::class, 'index'])->whereIn('module', ['pages','sections','blog','categories','media','fleet','packages','destinations','services','gallery','banners','testimonials','navigation','users'])->name('module.index');
        Route::get('/{module}/create', [CrudController::class, 'create'])->whereIn('module', ['blog','categories','media','fleet','packages','destinations','services','gallery','banners','testimonials','users'])->name('crud.create');
        Route::post('/{module}', [CrudController::class, 'store'])->whereIn('module', ['blog','categories','media','fleet','packages','destinations','services','gallery','banners','testimonials','users'])->name('crud.store');
        Route::get('/{module}/{id}/edit', [CrudController::class, 'edit'])->whereIn('module', ['blog','categories','media','fleet','packages','destinations','services','gallery','banners','testimonials','users'])->name('crud.edit');
        Route::put('/{module}/{id}', [CrudController::class, 'update'])->whereIn('module', ['blog','categories','media','fleet','packages','destinations','services','gallery','banners','testimonials','users'])->name('crud.update');
        Route::delete('/{module}/{id}', [CrudController::class, 'destroy'])->whereIn('module', ['blog','categories','media','fleet','packages','destinations','services','gallery','banners','testimonials','users'])->name('crud.destroy');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});
