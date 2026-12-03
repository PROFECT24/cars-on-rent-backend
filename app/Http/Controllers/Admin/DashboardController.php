<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\GalleryImage;
use App\Models\Media;
use App\Models\Page;
use App\Models\Post;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                'posts'        => Post::where('status', 'published')->count(),
                'media'        => Media::count(),
                'banners'      => Banner::where('is_active', true)->count(),
                'gallery'      => GalleryImage::where('is_active', true)->count(),
                'testimonials' => Testimonial::where('is_active', true)->count(),
            ],
            'recentMedia'   => Media::latest()->take(2)->get(),
            'recentPosts'   => Post::latest('updated_at')->take(2)->get(),
            'recentBanners' => Banner::latest('updated_at')->take(1)->get(),
        ]);
    }
}
