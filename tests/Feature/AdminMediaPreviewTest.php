<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMediaPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_library_images_have_an_admin_preview_viewer(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]));

        Media::create([
            'path' => 'uploads/trip.jpg',
            'original_name' => 'trip.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 1024,
        ]);

        $this->get('/admin/media')
            ->assertOk()
            ->assertSee('data-admin-image-preview', false)
            ->assertSee('id="adminImagePreview"', false)
            ->assertSee('/user.png', false)
            ->assertSee('/storage/uploads/trip.jpg', false);
    }

    public function test_sidebar_uses_the_website_settings_logo_when_configured(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]));
        WebsiteSetting::create([
            'key' => 'logo_path',
            'value' => 'uploads/logo.png',
            'type' => 'text',
        ]);

        $this->get('/admin/media')
            ->assertOk()
            ->assertSee('class="side-brand-icon side-brand-logo"', false)
            ->assertSee('/storage/uploads/logo.png', false)
            ->assertDontSee('<div class="side-brand-icon">CR</div>', false);
    }

    public function test_media_picker_images_select_without_opening_the_preview(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]));

        $image = Media::create([
            'path' => 'uploads/fleet.jpg',
            'original_name' => 'fleet.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 1024,
        ]);

        $response = $this->get('/admin/fleet/create')->assertOk();
        $html = $response->getContent();
        preg_match('/<img\b[^>]*fleet\.jpg[^>]*>/', $html, $pickerImage);

        $this->assertStringContainsString('id="pgrid-image_id"', $html);
        $this->assertNotEmpty($pickerImage);
        $this->assertStringNotContainsString('data-admin-image-preview', $pickerImage[0]);
    }
}
