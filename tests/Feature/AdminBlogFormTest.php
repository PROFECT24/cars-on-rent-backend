<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBlogFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_form_does_not_show_a_category_id_field(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]));

        $this->get('/admin/blog/create')
            ->assertOk()
            ->assertDontSee('name="category_id"', false)
            ->assertSee('Upload image', false)
            ->assertSee('data-upload-url="'.route('admin.media.upload').'"', false);
    }

    public function test_blog_body_accepts_more_than_255_characters(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]));
        $body = str_repeat('Blog content ', 29).'End';

        $this->post('/admin/blog', [
            'title' => 'Long blog post',
            'slug' => 'long-blog-post',
            'body' => $body,
            'status' => 'draft',
        ])->assertRedirect('/admin/blog');

        $this->assertDatabaseHas('posts', [
            'slug' => 'long-blog-post',
            'body' => $body,
        ]);
    }

    public function test_image_can_be_uploaded_directly_from_a_media_picker(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]));

        $this->postJson('/admin/media/upload', [
            'upload' => UploadedFile::fake()->image('blog-photo.jpg'),
        ])->assertCreated()
            ->assertJsonPath('original_name', 'blog-photo.jpg')
            ->assertJsonPath('mime_type', 'image/jpeg')
            ->assertJsonStructure(['id', 'url', 'original_name', 'mime_type']);

        $this->assertDatabaseHas('media', [
            'original_name' => 'blog-photo.jpg',
            'uploaded_by' => auth()->id(),
        ]);
    }
}
