<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Media;
use App\Models\TravelPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TravelPackagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_cms_content_returns_active_packages_with_prices(): void
    {
        Page::create(['title' => 'Home', 'slug' => 'home', 'status' => 'published']);

        TravelPackage::create([
            'title' => 'Earlier Package',
            'description' => 'An older option.',
            'price' => '9000',
            'is_active' => true,
        ]);
        TravelPackage::create([
            'title' => 'Highland Escape',
            'description' => 'A scenic three-day trip.',
            'price' => '12000',
            'badge' => 'MOUNTAIN RETREAT',
            'region' => 'Arunachal Pradesh',
            'duration' => '5 Days / 4 Nights',
            'group_size' => '2-6 People',
            'vehicle' => 'SUV / Tempo',
            'itinerary' => ['Day 1: Guwahati → Dirang | Pickup and scenic drive'],
            'is_active' => true,
        ]);
        TravelPackage::create([
            'title' => 'Hidden Package',
            'description' => 'Not currently available.',
            'price' => '8000',
            'is_active' => false,
        ]);

        $this->getJson('/cms-content')
            ->assertOk()
            ->assertJsonCount(2, 'packages')
            ->assertJsonPath('packages.0.title', 'Highland Escape')
            ->assertJsonPath('packages.0.price', '12000')
            ->assertJsonPath('packages.0.badge', 'MOUNTAIN RETREAT')
            ->assertJsonPath('packages.0.region', 'Arunachal Pradesh')
            ->assertJsonPath('packages.1.title', 'Earlier Package');
    }

    public function test_cms_content_includes_package_inclusions_and_gallery_images(): void
    {
        Page::create(['title' => 'Home', 'slug' => 'home', 'status' => 'published']);
        $mainImage = Media::create(['path' => 'packages/main.jpg', 'original_name' => 'main.jpg', 'mime_type' => 'image/jpeg', 'size' => 100]);
        $galleryImage = Media::create(['path' => 'packages/gallery.jpg', 'original_name' => 'gallery.jpg', 'mime_type' => 'image/jpeg', 'size' => 100]);
        $package = TravelPackage::create([
            'title' => 'Highland Escape',
            'description' => 'A scenic trip.',
            'price' => '15000',
            'image_id' => $mainImage->id,
            'inclusions' => ['Private vehicle', 'Driver & fuel'],
            'itinerary' => ['Day 1: Guwahati → Dirang | Pickup and scenic drive'],
        ]);
        $package->images()->attach($galleryImage->id);

        $this->getJson('/cms-content')
            ->assertOk()
            ->assertJsonPath('packages.0.inclusions.0', 'Private vehicle')
            ->assertJsonPath('packages.0.itinerary.0', 'Day 1: Guwahati → Dirang | Pickup and scenic drive')
            ->assertJsonPath('packages.0.images.0.id', $galleryImage->id)
            ->assertJsonPath('packages.0.image.id', $mainImage->id);
    }

    public function test_admin_can_save_package_inclusions_and_gallery_images(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        $mainImage = Media::create(['path' => 'packages/main.jpg', 'original_name' => 'main.jpg', 'mime_type' => 'image/jpeg', 'size' => 100]);
        $galleryImage = Media::create(['path' => 'packages/gallery.jpg', 'original_name' => 'gallery.jpg', 'mime_type' => 'image/jpeg', 'size' => 100]);

        $this->post('/admin/packages', [
            'title' => 'Highland Escape',
            'description' => 'A scenic trip.',
            'price' => '15000',
            'image_id' => $mainImage->id,
            'gallery_image_ids' => [$galleryImage->id],
            'inclusions' => "Private vehicle\nDriver & fuel",
            'itinerary' => "Day 1: Guwahati → Dirang | Pickup and scenic drive\nDay 2: Dirang → Tawang | Cross Sela Pass",
            'is_active' => '1',
        ])->assertRedirect('/admin/packages');

        $package = TravelPackage::query()->firstOrFail();
        $this->assertSame(['Private vehicle', 'Driver & fuel'], $package->inclusions);
        $this->assertSame([
            'Day 1: Guwahati → Dirang | Pickup and scenic drive',
            'Day 2: Dirang → Tawang | Cross Sela Pass',
        ], $package->itinerary);
        $this->assertSame([$galleryImage->id], $package->images()->pluck('media.id')->all());
    }

    public function test_package_edit_form_renders_array_inclusions_and_selected_gallery_previews(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        $mainImage = Media::create(['path' => 'packages/main.jpg', 'original_name' => 'main.jpg', 'mime_type' => 'image/jpeg', 'size' => 100]);
        $galleryImage = Media::create(['path' => 'packages/gallery.jpg', 'original_name' => 'gallery.jpg', 'mime_type' => 'image/jpeg', 'size' => 100]);
        $package = TravelPackage::create([
            'title' => 'Highland Escape',
            'description' => 'A scenic trip.',
            'price' => '15000',
            'image_id' => $mainImage->id,
            'inclusions' => ['Private vehicle', 'Driver & fuel'],
            'itinerary' => ['Day 1: Guwahati → Dirang | Pickup and scenic drive'],
        ]);
        $package->images()->attach($galleryImage->id);

        $response = $this->get("/admin/packages/{$package->id}/edit")
            ->assertOk();
        $html = $response->getContent();

        $this->assertSame(1, substr_count($html, 'Browse Main Image'));
        $this->assertSame(1, substr_count($html, 'Browse Gallery Images'));
        $response
            ->assertSee('Private vehicle', false)
            ->assertSee('Driver &amp; fuel', false)
            ->assertSee('Day 1: Guwahati → Dirang | Pickup and scenic drive', false)
            ->assertSee('name="gallery_image_ids[]" value="'.$galleryImage->id.'"', false)
            ->assertSee('class="package-gallery-option is-selected"', false);

        $createHtml = $this->get('/admin/packages/create')->assertOk()->getContent();
        $this->assertSame(1, substr_count($createHtml, 'Browse Main Image'));
        $this->assertSame(1, substr_count($createHtml, 'Browse Gallery Images'));
    }
}
