<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Destination;
use App\Models\FleetVehicle;
use App\Models\GalleryImage;
use App\Models\Media;
use App\Models\Post;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\TravelPackage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CrudController extends Controller
{
    private const MAP = [
        'blog' => ['label'=>'Blog Posts','model'=>Post::class,'fields'=>['title'=>'text','slug'=>'text','excerpt'=>'textarea','body'=>'richtext','category_id'=>'category','featured_image_id'=>'media','published_by'=>'text','author_image_id'=>'media','status'=>'select:draft,published','published_at'=>'datetime-local','meta_title'=>'text','meta_description'=>'textarea']],
        'categories' => ['label'=>'Categories','model'=>Category::class,'fields'=>['name'=>'text']],
        'media' => ['label'=>'Media Library','model'=>Media::class,'fields'=>['upload'=>'upload','title'=>'text','alt_text'=>'text','description'=>'textarea']],
        'fleet' => ['label'=>'Fleet Vehicles','model'=>FleetVehicle::class,'fields'=>['name'=>'text','badge'=>'text','image_id'=>'media','image_alt'=>'text','enquiry_label'=>'text','features'=>'textarea','is_active'=>'boolean']],
        'packages' => ['label'=>'Travel Packages','model'=>TravelPackage::class,'fields'=>['title'=>'text','description'=>'textarea','itinerary'=>'textarea','price'=>'text','image_id'=>'media','gallery_image_ids'=>'media-multiple','badge'=>'text','region'=>'text','duration'=>'text','group_size'=>'text','vehicle'=>'text','is_active'=>'boolean']],
        'destinations' => ['label'=>'Destinations','model'=>Destination::class,'fields'=>['name'=>'text','description'=>'textarea','image_id'=>'media','image_alt'=>'text','is_active'=>'boolean']],
        'services' => ['label'=>'Services','model'=>Service::class,'fields'=>['icon'=>'select:car,plane,road,mountain,case,users','title'=>'text','description'=>'textarea','position'=>'number','is_active'=>'boolean']],
        'gallery' => ['label'=>'Gallery Images','model'=>GalleryImage::class,'fields'=>['media_id'=>'media','title'=>'text','description'=>'textarea','is_active'=>'boolean']],
        'banners' => ['label'=>'Homepage Banners','model'=>Banner::class,'fields'=>['eyebrow'=>'text','title'=>'text','description'=>'textarea','image_id'=>'media','image_alt'=>'text','placement'=>'select:homepage,blog','button_label'=>'text','button_url'=>'text','position'=>'number','is_active'=>'boolean']],
        'testimonials' => ['label'=>'Testimonials','model'=>Testimonial::class,'fields'=>['name'=>'text','designation'=>'text','body'=>'textarea','rating'=>'select:1,2,3,4,5','image_id'=>'media','is_active'=>'boolean']],
        'users' => ['label'=>'Users','model'=>User::class,'fields'=>['name'=>'text','email'=>'email','password'=>'password','role'=>'select:admin,editor','is_active'=>'boolean']],
    ];

    private const REQUIRED_FIELDS = [
        'blog' => ['title', 'body'],
        'categories' => ['name'],
        'fleet' => ['name'],
        'packages' => ['title', 'description', 'price', 'image_id'],
        'destinations' => ['name', 'description'],
        'services' => ['icon', 'title', 'description'],
        'gallery' => ['media_id'],
        'testimonials' => ['name', 'body'],
        'users' => ['name', 'email', 'password', 'role'],
    ];

    public function create(Request $request, string $module) { return view('admin.crud.form', $this->payload($request, $module)); }
    public function edit(Request $request, string $module, int $id) { return view('admin.crud.form', $this->payload($request, $module, $id)); }

    public function store(Request $request, string $module)
    {
        [$definition, $model] = $this->definition($request, $module);
        $data = $this->validated($request, $module, false);
        if ($module === 'media') $model::create($this->mediaData($request, $data));
        else {
            $record = $model::create($this->prepare($data, $module));
            if ($module === 'packages') $record->images()->sync($data['gallery_image_ids'] ?? []);
            if ($module === 'fleet') $this->syncFleetFeatures($record, $data['features'] ?? '');
        }
        $this->clearPublicCache();
        return redirect()->route('admin.module.index', $module)->with('status', $definition['label'].' created.');
    }

    public function update(Request $request, string $module, int $id)
    {
        [$definition, $model] = $this->definition($request, $module);
        $record = $model::findOrFail($id);
        $data = $this->validated($request, $module, true, $record);
        if ($module === 'media') $record->update($this->mediaData($request, $data, $record));
        else {
            $record->update($this->prepare($data, $module));
            if ($module === 'packages') $record->images()->sync($data['gallery_image_ids'] ?? []);
            if ($module === 'fleet') $this->syncFleetFeatures($record, $data['features'] ?? '');
        }
        $this->clearPublicCache();
        return redirect()->route('admin.module.index', $module)->with('status', $definition['label'].' updated.');
    }

    public function uploadMedia(Request $request)
    {
        $data = $request->validate([
            'upload' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $media = Media::create($this->mediaData($request, $data));
        $this->clearPublicCache();

        return response()->json([
            'id' => $media->id,
            'url' => $media->url(),
            'original_name' => $media->original_name,
            'mime_type' => $media->mime_type,
        ], 201);
    }

    public function destroy(Request $request, string $module, int $id)
    {
        [, $model] = $this->definition($request, $module);
        $record = $model::findOrFail($id);
        abort_if($module === 'users' && $record->is(auth()->user()), 422, 'You cannot delete your own account.');
        $record->delete(); $this->clearPublicCache();
        return back()->with('status', 'Record deleted.');
    }

    private function payload(Request $request, string $module, ?int $id = null): array
    {
        [$definition, $model] = $this->definition($request, $module);
        return ['module'=>$module, 'definition'=>$definition, 'record'=>$id ? $model::findOrFail($id) : new $model, 'media'=>Media::query()->latest()->limit(300)->get(), 'categories'=>$module === 'blog' ? Category::query()->orderBy('name')->get() : collect()];
    }

    private function definition(Request $request, string $module): array
    {
        abort_unless(isset(self::MAP[$module]), 404);
        abort_if($module === 'users' && ! $request->user()->isAdmin(), 403);
        return [self::MAP[$module], self::MAP[$module]['model']];
    }

    private function validated(Request $request, string $module, bool $updating, mixed $record = null): array
    {
        $rules = [];
        foreach (self::MAP[$module]['fields'] as $field=>$type) {
            $required = in_array($field, self::REQUIRED_FIELDS[$module] ?? [], true)
                && ! ($updating && $module === 'users' && $field === 'password');
            $rules[$field] = match (true) {
                $module === 'packages' && $field === 'image_id' => ['required', 'integer', 'exists:media,id'],
                $module === 'packages' && in_array($field, ['title', 'description', 'price'], true) => ['required', 'string', 'max:'.($type === 'textarea' ? 50000 : 255)],
                $module === 'packages' && $field === 'gallery_image_ids' => ['nullable', 'array'],
                $module === 'packages' && $field === 'gallery_image_ids.*' => ['integer', 'exists:media,id'],
                $module === 'packages' && $field === 'itinerary' => ['nullable', 'string', 'max:10000'],
                $module === 'fleet' && $field === 'features' => ['nullable', 'string', 'max:5000'],
                $module === 'categories' && $field === 'slug' => ['nullable','string','max:255','unique:categories,slug'.($updating ? ','.$record->id : '')],
                $module === 'categories' && $field === 'name' => ['required','string','max:255','unique:categories,name'.($updating ? ','.$record->id : '')],
                $type === 'upload' => [$updating ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                $type === 'email' => ['required','email','max:255', 'unique:users,email'.($updating ? ','.$record->id : '')],
                $type === 'password' => [$updating ? 'nullable' : 'required', 'string','min:12'],
                $type === 'number' => ['nullable','integer','min:0'],
                $type === 'boolean' => ['nullable','boolean'],
                $type === 'datetime-local' => ['nullable','date'],
                $module === 'blog' && $field === 'category_id' => ['nullable','integer','exists:categories,id'],
                str_starts_with($type, 'select:') => ['required','string','in:'.substr($type, 7)],
                $type === 'media' => [$required ? 'required' : 'nullable','integer','exists:media,id'],
                $module === 'blog' && $field === 'body' => ['required','string'],
                $required => ['required','string','max:'.($type === 'textarea' ? 50000 : 255)],
                default => ['nullable','string','max:'.($type === 'textarea' ? 50000 : 255)],
            };
        }
        if ($module === 'packages') $rules['gallery_image_ids.*'] = ['integer', 'exists:media,id'];
        return $request->validate($rules);
    }

    private function prepare(array $data, string $module): array
    {
        foreach (self::MAP[$module]['fields'] as $field=>$type) if ($type === 'boolean') $data[$field] = array_key_exists($field, $data);
        if ($module === 'packages') {
            unset($data['gallery_image_ids']);
            $data['itinerary'] = $this->parseItinerary($data['itinerary'] ?? '');
        }
        if ($module === 'fleet') unset($data['features']);
        if ($module === 'blog') { $data['slug'] = Str::slug($data['slug'] ?: $data['title']); if (($data['status'] ?? '') === 'published' && empty($data['published_at'])) $data['published_at'] = now(); }
        if ($module === 'categories') $data['slug'] = Str::slug(($data['slug'] ?? '') ?: $data['name']);
        if ($module === 'users') { if (empty($data['password'])) unset($data['password']); else $data['password'] = Hash::make($data['password']); }
        return $data;
    }

    private function syncFleetFeatures(FleetVehicle $vehicle, string $features): void
    {
        $vehicle->features()->delete();

        foreach (array_values(array_filter(array_map('trim', preg_split('/\\r\\n|\\r|\\n/', $features) ?: []))) as $position => $text) {
            $vehicle->features()->create(['icon' => 'check', 'text' => $text, 'position' => $position + 1]);
        }
    }

    private function parseItinerary(string $itinerary): array
    {
        $entries = [];
        $current = null;

        foreach (preg_split('/\r\n|\r|\n/', trim($itinerary)) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') continue;

            if (preg_match('/^Day\s+\d+\s*:/i', $line)) {
                if ($current !== null) $entries[] = $current;
                $current = $line;
            } elseif ($current !== null) {
                $current .= "\n".$line;
            } else {
                $current = $line;
            }
        }

        if ($current !== null) $entries[] = $current;
        return $entries;
    }

    private function mediaData(Request $request, array $data, ?Media $media = null): array
    {
        unset($data['upload']);
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $path = $file->store('media/'.now()->format('Y/m'), 'public');
            if ($media && $media->path && Storage::disk($media->disk)->exists($media->path)) Storage::disk($media->disk)->delete($media->path);
            $dimensions = @getimagesize($file->getRealPath()) ?: [null, null];
            $data += ['disk'=>'public','path'=>$path,'original_name'=>$file->getClientOriginalName(),'mime_type'=>$file->getMimeType(),'size'=>$file->getSize(),'width'=>$dimensions[0],'height'=>$dimensions[1],'uploaded_by'=>auth()->id()];
        }
        return $data;
    }

    private function clearPublicCache(): void { Cache::forget('public.home'); }
}
