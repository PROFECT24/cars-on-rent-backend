<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Destination;
use App\Models\FleetVehicle;
use App\Models\GalleryImage;
use App\Models\Media;
use App\Models\NavigationMenu;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\TravelPackage;
use App\Models\User;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    private const MODULES = [
        'pages' => ['label' => 'Website Pages', 'model' => Page::class, 'columns' => ['title', 'slug', 'template', 'status']],
        'sections' => ['label' => 'Section Management', 'model' => Page::class, 'columns' => ['title', 'slug', 'status']],
        'blog' => ['label' => 'Blog Management', 'model' => Post::class, 'columns' => ['title', 'slug', 'status', 'published_at']],
        'categories' => ['label' => 'Categories', 'model' => Category::class, 'columns' => ['name', 'slug']],
        'media' => ['label' => 'Media Library', 'model' => Media::class, 'columns' => ['original_name', 'mime_type', 'size', 'alt_text']],
        'fleet' => ['label' => 'Fleet Management', 'model' => FleetVehicle::class, 'columns' => ['name', 'badge', 'position', 'is_active']],
        'packages' => ['label' => 'Travel Packages', 'model' => TravelPackage::class, 'columns' => ['title', 'price', 'is_active']],
        'destinations' => ['label' => 'Destination Management', 'model' => Destination::class, 'columns' => ['name', 'position', 'is_active']],
        'services' => ['label' => 'Service Management', 'model' => Service::class, 'columns' => ['title', 'icon', 'position', 'is_active']],
        'gallery' => ['label' => 'Gallery Management', 'model' => GalleryImage::class, 'columns' => ['title', 'position', 'is_active']],
        'banners' => ['label' => 'Homepage Banners', 'model' => Banner::class, 'columns' => ['title', 'placement', 'button_label', 'position', 'is_active']],
        'testimonials' => ['label' => 'Testimonials', 'model' => Testimonial::class, 'columns' => ['name', 'designation', 'rating', 'is_active']],
        'navigation' => ['label' => 'Navigation Management', 'model' => NavigationMenu::class, 'columns' => ['name', 'location']],
        'users' => ['label' => 'User Management', 'model' => User::class, 'columns' => ['name', 'email', 'role', 'is_active']],
    ];

    public function index(Request $request, string $module)
    {
        abort_unless(isset(self::MODULES[$module]), 404);
        $definition = self::MODULES[$module];
        abort_if($module === 'users' && ! $request->user()->isAdmin(), 403);
        $model = $definition['model'];
        $query = $model::query();
        if (in_array($module, ['fleet', 'packages', 'destinations', 'banners', 'testimonials'], true)) $query->with('image');
        if ($module === 'gallery') $query->with('media');
        if ($request->filled('q')) {
            $query->where($definition['columns'][0], 'like', '%'.$request->string('q').'%');
        }
        return view('admin.module.index', ['module' => $module, 'definition' => $definition, 'records' => $query->latest()->paginate(20)->withQueryString()]);
    }
}
