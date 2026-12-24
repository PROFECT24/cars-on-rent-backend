<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Post;
use App\Models\NavigationMenu;
use App\Models\WebsiteSetting;

class BlogController extends Controller
{
    public function index()
    {
        return view('site.blog.index', [
            'posts' => Post::query()->with(['featuredImage', 'category'])->where('status', 'published')->whereNotNull('published_at')->latest('published_at')->paginate(6),
            'blogBanner' => Banner::query()->with('image')->where('placement', 'blog')->where('is_active', true)->orderBy('position')->first(),
            'menu' => NavigationMenu::query()->with('items.children')->where('location', 'header')->first(),
            'settings' => WebsiteSetting::query()->pluck('value', 'key')->all(),
        ]);
    }

    public function show(string $slug)
    {
        $data = [
            'post' => Post::query()->with(['featuredImage', 'category', 'tags', 'author'])->where('slug', $slug)->where('status', 'published')->firstOrFail(),
            'menu' => NavigationMenu::query()->with('items.children')->where('location', 'header')->first(),
            'settings' => WebsiteSetting::query()->pluck('value', 'key')->all(),
        ];

        return view('site.blog.show', $data);
    }
}
