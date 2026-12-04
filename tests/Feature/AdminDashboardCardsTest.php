<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardCardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_stat_cards_link_to_their_admin_modules(): void
    {
        $this->actingAs(User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]));

        $response = $this->get('/admin')->assertOk();

        foreach (['blog', 'media', 'banners', 'gallery', 'testimonials'] as $module) {
            $response->assertSee(
                'class="stat-card" href="'.route('admin.module.index', $module).'"',
                false
            );
        }
    }
}
