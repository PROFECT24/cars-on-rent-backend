<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertDontSee('name="category_id"', false);
    }
}
