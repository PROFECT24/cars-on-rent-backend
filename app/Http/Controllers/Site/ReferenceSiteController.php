<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\FleetVehicle;
use App\Models\GalleryImage;
use App\Models\NavigationMenu;
use App\Models\Page;
use App\Models\Banner;
use App\Models\Testimonial;
use App\Models\Service;
use App\Models\TravelPackage;
use App\Models\WebsiteSetting;
use Illuminate\Http\Response;

class ReferenceSiteController extends Controller
{
    public function home(): Response
    {
        $html = file_get_contents(resource_path('site/reference-home.html'));
        $html = str_replace(['css/style.css', 'js/script.js', 'images/'], ['/site/css/style.css?v=20261215-mobile-price-align', '/site/reference.js?v=20261121-gallery-modal-click', '/site/images/'], $html);
        $footer = view('site.partials.footer', [
            'settings' => WebsiteSetting::query()->pluck('value', 'key')->all(),
            'menu' => NavigationMenu::query()->with('items.children')->where('location', 'header')->first(),
        ])->render();
        $html = preg_replace('/<footer class="footer">.*?<\/footer>/s', $footer, $html, 1);
        $html = str_replace(['href="blog.html"', 'href="index.html#'], ['href="/blog"', 'href="/#'], $html);
        $html = str_replace('</body>', '<script src="/site/cms-content.js?v=20261215-inclusions-start" defer></script></body>', $html);

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    public function script(): Response
    {
        return response()->file(public_path('site/reference.js'), ['Content-Type' => 'application/javascript; charset=UTF-8']);
    }

    public function content()
    {
        $page = Page::query()->with('sections')->where('slug', 'home')->firstOrFail();
        return response()->json([
            'settings' => WebsiteSetting::query()->pluck('value', 'key'),
            'sections' => $page->sections->keyBy('type')->map(fn ($section) => $section->content),
            'fleet' => FleetVehicle::query()->with(['image', 'features'])->where('is_active', true)->orderBy('position')->get(),
            'packages' => TravelPackage::query()->with(['image', 'images'])->where('is_active', true)->orderByDesc('id')->get(),
            'destinations' => Destination::query()->with('image')->where('is_active', true)->orderBy('position')->get(),
            'services' => Service::query()->where('is_active', true)->orderBy('position')->get(),
            'gallery' => GalleryImage::query()->with('media')->where('is_active', true)->orderBy('position')->get(),
            'banners' => Banner::query()->with('image')->where('placement', 'homepage')->where('is_active', true)->orderBy('position')->get(),
            'testimonials' => Testimonial::query()->with('image')->where('is_active', true)->latest()->orderByDesc('id')->get(),
            'menu' => NavigationMenu::query()->with('items')->where('location', 'header')->first(),
        ]);
    }
}
