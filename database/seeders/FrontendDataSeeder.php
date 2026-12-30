<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Models\Page;
use App\Models\Partner;
use App\Models\SiteSetting;
use App\Models\Tour;
use App\Models\TripTheme;
use Illuminate\Database\Seeder;

class FrontendDataSeeder extends Seeder
{
    /**
     * Link tours to trip themes & featured homepage sections, and seed home/social settings.
     */
    public function run(): void
    {
        $themeIds = TripTheme::pluck('id', 'slug');

        $tourMappings = [
            'lhasa-easy-hikes' => ['theme' => 'easy-acclimatization-hiking', 'section' => 'featured'],
            'everest-base-camp-shigatse-loop' => ['theme' => 'everest-base-camp-walks', 'section' => 'featured'],
            'namtso-lake-trek' => ['theme' => 'holy-lake-circuits', 'section' => 'featured'],
            'mount-kailash-kora-pilgrimage-trek' => ['theme' => 'sacred-mountain-kora', 'section' => 'kailash'],
            'ganden-to-samye-valley-trek' => ['theme' => 'monastery-to-monastery-treks', 'section' => 'kailash'],
            'grand-tibet-trekking-circuit' => ['theme' => 'sacred-mountain-kora', 'section' => 'kailash'],
            'nyingchi-forest-lake-trails' => ['theme' => 'forest-and-canyon-trails', 'section' => 'signature'],
            'yarlung-tsangpo-canyon-hike' => ['theme' => 'forest-and-canyon-trails', 'section' => 'signature'],
            'yamdrok-lake-circuit-walk' => ['theme' => 'holy-lake-circuits', 'section' => 'signature'],
        ];

        foreach ($tourMappings as $slug => $map) {
            $tour = Tour::where('slug', $slug)->first();
            if ($tour) {
                $tour->update([
                    'trip_theme_id' => $themeIds->get($map['theme'], $tour->trip_theme_id),
                    'featured_section' => $tour->featured_section ?: $map['section'],
                ]);
            }
        }

        // Seed or merge home_sections in site_settings
        $existingHome = SiteSetting::where('key', 'home_sections')->first();
        $savedHome = $existingHome && $existingHome->value ? json_decode($existingHome->value, true) : [];
        if (! is_array($savedHome)) {
            $savedHome = [];
        }
        $mergedHome = array_replace(AdminPageController::HOME_SECTIONS, $savedHome);
        SiteSetting::updateOrCreate(
            ['key' => 'home_sections'],
            ['value' => json_encode($mergedHome, JSON_UNESCAPED_UNICODE)]
        );

        $defaultSettings = [
            'whatsapp_number' => '+97715550198',
            'facebook_url' => 'https://www.facebook.com',
            'instagram_url' => 'https://www.instagram.com',
            'youtube_url' => 'https://www.youtube.com',
            'twitter_url' => 'https://x.com',
            'tripadvisor_url' => '/testimonials/tripadvisor-review',
            'trustpilot_url' => '/testimonials/client-feedback',
            'google_reviews_url' => '/testimonials/client-feedback',
        ];

        foreach ($defaultSettings as $key => $value) {
            SiteSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $partnerLinks = [
            'partner/fonts-manifest.dev.png' => ['name' => 'Lonely Planet', 'url' => 'https://www.lonelyplanet.com'],
            'partner/logo2.png' => ['name' => 'The Long Run', 'url' => 'https://www.thelongrun.org'],
            'partner/logo3.png' => ['name' => 'CNN Travel', 'url' => 'https://edition.cnn.com/travel'],
            'partner/logo4.png' => ['name' => 'Ecotravel Tibet Collective', 'url' => '/about'],
            'partner/logo5.png' => ['name' => 'Tripadvisor', 'url' => 'https://www.tripadvisor.com'],
            'partner/logo61.png' => ['name' => 'Bradt Travel Guides', 'url' => 'https://www.bradtguides.com'],
        ];

        foreach ($partnerLinks as $image => $meta) {
            $partner = Partner::where('image', $image)->first();
            if ($partner) {
                $partner->update([
                    'name' => $meta['name'],
                    'url' => $partner->url ?: $meta['url'],
                ]);
            }
        }

        Page::firstOrCreate(
            ['slug' => 'contact-us'],
            [
                'title' => 'Contact Our Lhasa & Kathmandu Team',
                'subtitle' => 'Send us your preferred Tibet dates, group size, and route (Lhasa, Nyingchi, Yamdrok, Namtso, Everest Base Camp, or Mount Kailash). Our local specialists reply within 12 hours.',
                'content' => 'Please send your passport copy and itinerary 15 to 20 working days before arrival in Lhasa for Tibet Travel Permit processing.',
                'is_active' => true,
            ]
        );

        $this->call(TestimonialSeeder::class);
    }
}
