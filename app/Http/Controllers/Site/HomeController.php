<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\FleetVehicle;
use App\Models\GalleryImage;
use App\Models\NavigationMenu;
use App\Models\Page;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __invoke()
    {
        $content = Cache::remember('public.home', now()->addHour(), function (): array {
            $page = Page::query()->with(['sections', 'seo.ogImage'])->where('slug', 'home')->where('status', 'published')->firstOrFail();

            return [
                'page' => $page,
                'sections' => $page->sections->keyBy('type'),
                'settings' => WebsiteSetting::query()->pluck('value', 'key')->all(),
                'menu' => NavigationMenu::query()->with('items.children')->where('location', 'header')->first(),
                'fleet' => FleetVehicle::query()->with('features', 'image')->where('is_active', true)->orderBy('position')->get(),
                'destinations' => Destination::query()->with('image')->where('is_active', true)->orderBy('position')->get(),
                'services' => Service::query()->where('is_active', true)->orderBy('position')->get(),
                'gallery' => GalleryImage::query()->with('media')->where('is_active', true)->orderBy('position')->get(),
                'testimonials' => Testimonial::with('image')->where('is_active', true)->latest()->orderByDesc('id')->get(),
            ];
        });

        return view('site.home', $content);
    }
}
