<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Post;
use App\Models\WebsiteSetting;

class BlogController extends Controller
{
    public function index()
    {
        return view('site.blog.index', [
            'posts' => Post::query()->with(['featuredImage', 'category'])->where('status', 'published')->whereNotNull('published_at')->latest('published_at')->paginate(9),
            'blogBanner' => Banner::query()->with('image')->where('placement', 'blog')->where('is_active', true)->orderBy('position')->first(),
            'settings' => WebsiteSetting::query()->pluck('value', 'key')->all(),
        ]);
    }

    public function show(string $slug)
    {
        $data = [
            'post' => Post::query()->with(['featuredImage', 'category', 'tags', 'author'])->where('slug', $slug)->where('status', 'published')->firstOrFail(),
            'settings' => WebsiteSetting::query()->pluck('value', 'key')->all(),
        ];

        $html = view('site.blog.show', $data)->render();
        $footer = view('site.partials.footer', $data)->render();

        return response(str_replace('</body>', $footer.'</body>', $html));
    }
}
