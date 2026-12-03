<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\TravelPackage;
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
}
