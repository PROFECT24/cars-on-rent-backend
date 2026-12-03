<?php

namespace App\Services\Imports;

use App\Models\Category;
use App\Models\Banner;
use App\Models\Destination;
use App\Models\FleetVehicle;
use App\Models\GalleryImage;
use App\Models\Media;
use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\WebsiteSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PreviousContentImporter
{
    /** @var array<string, Media> */
    private array $media = [];

    /** @var array<string, int> */
    private array $report = ['media' => 0, 'sections' => 0, 'fleet' => 0, 'destinations' => 0, 'services' => 0, 'gallery' => 0, 'posts' => 0];

    public function import(): array
    {
        $this->importMedia();
        $this->importSettings();
        $this->importHomepage();
        $this->importNavigation();
        $this->importBlog();

        return $this->report;
    }

    private function importMedia(): void
    {
        $root = base_path('Previous/images');

        foreach (File::allFiles($root) as $file) {
            $relative = str_replace('\\', '/', $file->getRelativePathname());
            $this->storeMedia($file->getPathname(), 'images/'.$relative);
        }

        $misnamedImage = base_path('Previous/about.jpeg');
        if (File::exists($misnamedImage)) {
            $this->storeMedia($misnamedImage, 'about.jpeg');
        }
    }

    private function storeMedia(string $source, string $relative): void
    {
        $storagePath = 'imports/previous/'.$relative;
        $dimensions = @getimagesize($source) ?: [null, null];
        if (! Storage::disk('public')->exists($storagePath)) {
            Storage::disk('public')->put($storagePath, File::get($source));
        }
        $model = Media::withTrashed()->updateOrCreate(['path' => $storagePath], [
            'disk' => 'public', 'original_name' => basename($source),
            'mime_type' => File::mimeType($source) ?: 'application/octet-stream',
            'size' => File::size($source), 'width' => $dimensions[0], 'height' => $dimensions[1],
            'title' => Str::headline(pathinfo(basename($source), PATHINFO_FILENAME)),
        ]);
        if ($model->trashed()) $model->restore();
        $this->media[$relative] = $model;
        $this->report['media']++;
    }

    private function importSettings(): void
    {
        $settings = [
            'site_name' => 'Cars on Rent',
            'site_tagline' => 'Premium Car Rental Services Across Northeastern States of India.',
            'logo_path' => 'imports/previous/images/site/Logo.png',
            'favicon_path' => 'imports/previous/images/site/Logo.png',
            'phone' => '+91 70862 63505',
            'whatsapp_number' => '917086263505',
            'email' => 'carsonrentnortheast2025@gmail.com',
            'address' => 'Jyotirmoyee Path, VIP Rd, Sixmile, Bormotoria, Guwahati, Assam, 781002',
            'map_embed_url' => 'https://www.google.com/maps?q=Jyotirmoyee%20Path%2C%20VIP%20Rd%2C%20Sixmile%2C%20Bormotoria%2C%20Guwahati%2C%20Assam%20781002&output=embed',
            'facebook_url' => 'https://www.facebook.com/p/Carsonrent24x7-61580021733751/',
            'instagram_url' => 'https://www.instagram.com/carsonrentnortheast/',
            'google_analytics_id' => 'G-TW2GCYHSYV',
            'copyright' => '© 2026 Cars on Rent. All rights reserved.',
        ];
        foreach ($settings as $key => $value) {
            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $value, 'type' => 'text']);
        }
    }

    private function importHomepage(): void
    {
        $page = Page::withTrashed()->updateOrCreate(['slug' => 'home'], [
            'title' => 'Home', 'template' => 'home', 'status' => 'published', 'published_at' => now(),
        ]);
        if ($page->trashed()) {
            $page->restore();
        }

        $sections = [
            ['hero', 'Hero', ['eyebrow' => 'Premium Car Rentals • Northeast India', 'title' => 'Explore Northeast India in Comfort.', 'description' => 'Premium cars, comfortable journeys and reliable rental services across Assam and the Northeastern states of India.', 'image' => 'images/site/hero.jpg', 'image_alt' => 'Premium SUV on a scenic mountain highway in Northeast India', 'primary_label' => 'Book Your Ride', 'primary_url' => '#contact', 'secondary_label' => 'Call Now']],
            ['trust', 'Service highlights', ['items' => [['title' => 'Comfort First', 'description' => 'Well-maintained vehicles for comfortable journeys.'], ['title' => 'Northeast Coverage', 'description' => 'Travel across Assam and destinations throughout Northeast India.'], ['title' => 'Reliable Service', 'description' => 'Professional and dependable rental support.'], ['title' => 'Flexible Travel', 'description' => 'Local trips, airport transfers, tours and long-distance journeys.']]]],
            ['about', 'About', ['eyebrow' => 'About Cars on Rent', 'title' => 'Your Journey Across Northeast India Starts Here.', 'lead' => 'Cars on Rent provides convenient car rental and travel solutions from Guwahati for travellers exploring Assam and the Northeastern states of India — whether it\'s a short city trip, an airport transfer or a longer scenic tour.', 'body' => 'We focus on comfortable travel, easy booking and journeys planned around where you actually want to go. Families, business travellers and tourists can pick a vehicle that fits the trip, and we help with the rest.', 'image' => 'images/site/about.jpg', 'image_alt' => 'Sedan parked beside green tea gardens in Assam', 'chip_title' => 'Guwahati', 'chip_text' => 'Your starting point', 'items' => ['Comfortable local & outstation travel', 'Airport pickups and drop-offs', 'Scenic Northeast tour journeys', 'Family, group and business trips'], 'button_label' => 'Plan Your Journey']],
            ['fleet', 'Fleet', ['eyebrow' => 'Our Fleet', 'title' => 'Choose Your Ride', 'description' => 'Comfortable vehicles for every kind of Northeast journey.']],
            ['destinations', 'Destinations', ['eyebrow' => 'Northeast India', 'title' => 'Discover Northeast India', 'description' => 'From misty hills to lush valleys, make every journey memorable.']],
            ['services', 'Services', ['eyebrow' => 'Services', 'title' => 'Travel, Handled Simply', 'description' => 'Rental and travel options for city, outstation and tour journeys.']],
            ['why_choose_us', 'Why choose us', ['eyebrow' => 'Why Cars on Rent', 'title' => 'Travel Further. Travel Better.', 'lead' => 'Simple booking, comfortable vehicles and journeys shaped around the Northeast.', 'items' => [['title' => 'Comfortable Vehicles', 'description' => 'Clean, well-kept cars for long hill drives and city runs alike.'], ['title' => 'Flexible Travel Options', 'description' => 'Hourly, daily, outstation or multi-day tour journeys.'], ['title' => 'Northeast-Focused Travel', 'description' => 'Routes and destinations across Assam and neighbouring states.'], ['title' => 'Easy WhatsApp Booking', 'description' => 'Send your trip details in one tap — no forms, no waiting.'], ['title' => 'Personalized Assistance', 'description' => 'We help match the right vehicle to your plan and group size.']]]],
            ['gallery', 'Gallery', ['eyebrow' => 'Gallery', 'title' => 'Moments From the Road', 'description' => 'Photographs from our journeys across Northeast India.', 'show_more_label' => 'Show More']],
            ['cta', 'Call to action', ['title' => 'Ready to Explore Northeast India?', 'description' => 'Tell us where you want to go. We\'ll help you find the right ride for your journey.', 'image' => 'images/site/cta.jpg', 'image_alt' => 'Mountain highway at dusk in Northeast India', 'primary_label' => 'WhatsApp for a Quote', 'secondary_label' => 'Call +91 70862 63505']],
            ['contact', 'Contact', ['eyebrow' => 'Contact', 'title' => "Let's Plan Your Journey", 'description' => "Share your trip details and we'll get back with availability and pricing."]],
            ['testimonials', 'Testimonials', ['eyebrow' => 'Testimonials', 'title' => 'What Our Customers Say', 'description' => '', 'is_optional' => true]],
        ];
        foreach ($sections as $position => [$type, $name, $content]) {
            $page->sections()->updateOrCreate(['type' => $type], ['name' => $name, 'position' => $position + 1, 'is_enabled' => $type !== 'testimonials', 'status' => 'published', 'content' => $content]);
            $this->report['sections']++;
        }
        $page->seo()->updateOrCreate([], ['meta_title' => 'Cars on Rent | Premium Car Rental Services Guwahati & Northeast India', 'meta_description' => 'Cars on Rent offers premium car rental and travel services from Guwahati across Assam and Northeast India. Enquire for comfortable local, outstation and Northeast journeys.', 'canonical_url' => config('app.url').'/']);

        $this->importFleet();
        $this->importDestinations();
        $this->importServices();
        $this->importGallery();
        $this->importBanners();
    }

    private function importFleet(): void
    {
        $items = [
            ['Road King', 'Toyota Innova Crysta', 'images/fleet/innova-crysta.jpeg', ['Best choice for long Northeast trips', '7-seater comfort with huge boot', 'Excellent for family journeys', 'Smooth suspension on hill roads']],
            ['Luxury Van', 'Force Urbania', 'images/fleet/urbania.jpeg', ['Premium ride for group tours', 'Reclining seats and roomy cabin', 'Ideal for teams and families', 'Comfortable for longer journeys']],
            ['Group Traveller', 'Force Tempo Traveller 17 Seater', 'images/fleet/traveller-17.jpeg', ['Built for Northeast group trips', '17-seat capacity with AC', 'Great for large families', 'Practical for tours and events']],
            ['Big Group', 'Force Tempo Traveller 26 Seater', 'images/fleet/traveller-26.jpeg', ['Ready for big tour groups', '26 seats for events and trips', 'Comfortable group movement', 'Suitable for corporate travel']],
            ['City Sedan', 'Maruti Suzuki Swift Dzire', 'images/fleet/dzire.jpeg', ['Smooth for city and highway runs', 'Economical airport transfers', 'Comfortable for small families', 'Easy ride for local travel']],
            ['Compact SUV', 'Maruti Suzuki Brezza', 'images/fleet/breeza.jpeg', ['Confident on hill roads', 'Compact SUV with good comfort', 'Great for weekend getaways', 'High seating and steady drive']],
            ['Hill Ready', 'Maruti Suzuki Fronx', 'images/fleet/fronx.jpeg', ['SUV stance with stylish looks', 'Efficient for hill climbs', 'Practical boot for short trips', 'Peppy ride for small groups']],
            ['Sporty SUV', 'Hyundai Venue', 'images/fleet/venue.jpeg', ['Perfect for short getaways', 'Feature-rich compact SUV', 'Comfortable for city travel', 'High ground clearance feel']],
            ['Highway Hatch', 'Hyundai i20', 'images/fleet/i20.jpeg', ['Premium hatchback comfort', 'Smooth on Meghalaya roads', 'Good for 4 passengers', 'Easy for city and highway']],
        ];
        foreach ($items as $position => [$badge, $name, $image, $features]) {
            $vehicle = FleetVehicle::withTrashed()->updateOrCreate(['name' => $name], ['badge' => $badge, 'image_id' => $this->media[$image]->id ?? null, 'image_alt' => "$name available for rent", 'position' => $position + 1, 'is_active' => true]);
            if ($vehicle->trashed()) $vehicle->restore();
            foreach ($features as $i => $text) $vehicle->features()->updateOrCreate(['position' => $i + 1], ['icon' => ['mountain', 'check', 'users', 'shield'][$i], 'text' => $text]);
            $this->report['fleet']++;
        }
    }

    private function importDestinations(): void
    {
        $items = [['Anini', 'Pine hills, lakes and easy-going hill-station days.', 'images/site/dest-anini.jpeg'], ['Shillong / Cherrapunji', 'Waterfalls, caves and cloud-wrapped viewpoints.', 'images/site/dest-cherrapunji.jpg'], ['Kaziranga', 'Grasslands and wildlife in the heart of Assam.', 'images/site/dest-kaziranga.jpg'], ['Tawang', 'High mountain passes and Himalayan monasteries.', 'images/site/dest-tawang.jpg'], ['Dong Valley', "India's easternmost sunrise with breathtaking mountain views.", 'images/site/dest-dongvalley.jpg'], ['Maa Kamakhya Temple', 'Riverside temples and the gateway to the Northeast.', 'images/site/dest-kamakhya.jpg'], ['Ziro Valley', 'Green paddy fields framed by gentle pine hills.', 'images/site/dest-ziro.jpg'], ['Manas National Park', 'Wild forests, river valleys and rare wildlife in Assam.', 'images/site/dest-manas.jpeg'], ['Mechuka', 'Serene valleys and stunning mountain views.', 'images/site/dest-mechuka.jpeg']];
        foreach ($items as $position => [$name, $description, $image]) {
            $model = Destination::withTrashed()->updateOrCreate(['name' => $name], ['description' => $description, 'image_id' => $this->media[$image]->id ?? null, 'image_alt' => "$name, Northeast India", 'position' => $position + 1, 'is_active' => true]);
            if ($model->trashed()) $model->restore();
            $this->report['destinations']++;
        }
    }

    private function importServices(): void
    {
        $items = [['car', 'Local Car Rental', 'Convenient vehicles for travel around Guwahati and Assam.'], ['plane', 'Airport Transfers', 'Comfortable transportation for airport pickups and drop-offs.'], ['road', 'Outstation Travel', 'Travel beyond the city for business, family trips and leisure.'], ['mountain', 'Northeast Tours', 'Plan scenic journeys across Northeast India.'], ['case', 'Corporate Travel', 'Comfortable transportation for meetings and business travel.'], ['users', 'Group Travel', 'Suitable vehicle options for families and larger groups.']];
        foreach ($items as $position => [$icon, $title, $description]) {
            $model = Service::withTrashed()->updateOrCreate(['title' => $title], compact('icon', 'description') + ['position' => $position + 1, 'is_active' => true]);
            if ($model->trashed()) $model->restore();
            $this->report['services']++;
        }
    }

    private function importGallery(): void
    {
        foreach (range(31, 1) as $position => $number) {
            if ($number === 9) continue;
            $source = 'images/'.$number.'.jpeg';
            if (! isset($this->media[$source])) continue;
            GalleryImage::withTrashed()->updateOrCreate(['media_id' => $this->media[$source]->id], ['position' => $position + 1, 'is_active' => true]);
            $this->report['gallery']++;
        }
    }

    private function importBanners(): void
    {
        $items = [
            ['Hero Banner', 'Explore Northeast India in Comfort.', 'images/site/hero.jpg', 'Premium SUV on a scenic mountain highway in Northeast India', 'Book Your Ride', '#contact', 1],
            ['About Banner', 'Your Journey Across Northeast India Starts Here.', 'images/site/about.jpg', 'Sedan parked beside green tea gardens in Assam', 'Plan Your Journey', '#about', 2],
            ['Explore Northeast CTA', "Ready to Explore Northeast India? Tell us where you want to go. We'll help you find the right ride for your journey.", 'images/site/cta.jpg', 'Mountain highway at dusk in Northeast India', 'WhatsApp for a Quote', '#contact', 3],
        ];
        foreach ($items as [$title, $description, $image, $alt, $buttonLabel, $buttonUrl, $position]) {
            $banner = Banner::withTrashed()->firstOrCreate(['title' => $title], ['description' => $description, 'image_id' => $this->media[$image]->id ?? null, 'image_alt' => $alt, 'button_label' => $buttonLabel, 'button_url' => $buttonUrl, 'position' => $position, 'is_active' => true]);
            if ($banner->trashed()) $banner->restore();
        }
    }

    private function importNavigation(): void
    {
        $menu = NavigationMenu::updateOrCreate(['location' => 'header'], ['name' => 'Header navigation']);
        foreach ([['Home', '/#home'], ['About', '/#about'], ['Fleet', '/#fleet'], ['Packages', '/#packages'], ['Destinations', '/#destinations'], ['Blog', '/blog'], ['Gallery', '/#gallery'], ['Contact', '/#contact']] as $position => [$label, $url]) {
            NavigationItem::updateOrCreate(['navigation_menu_id' => $menu->id, 'label' => $label], ['url' => $url, 'position' => $position + 1, 'is_active' => true]);
        }
    }

    private function importBlog(): void
    {
        $file = base_path('Previous/blog/sample-post.json');
        if (! File::exists($file)) return;
        $data = json_decode(File::get($file), true, flags: JSON_THROW_ON_ERROR);
        $category = Category::firstOrCreate(['slug' => 'northeast-travel-guide'], ['name' => 'Northeast Travel Guide']);
        Post::withTrashed()->updateOrCreate(['legacy_id' => $data['id']], ['category_id' => $category->id, 'title' => $data['title'], 'slug' => Str::slug($data['id']), 'excerpt' => $data['description'], 'body' => $data['body'], 'featured_image_id' => $this->media[$data['image']]->id ?? null, 'status' => 'published', 'published_at' => Carbon::parse($data['date']), 'meta_title' => $data['title'].' | Cars on Rent', 'meta_description' => $data['description']]);
        $this->report['posts']++;
    }
}
