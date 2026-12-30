<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\PageController as AdminPageController;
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

        // Seed home_sections in site_settings if not already saved
        $existingHome = SiteSetting::where('key', 'home_sections')->first();
        if (! $existingHome) {
            SiteSetting::create([
                'key' => 'home_sections',
                'value' => json_encode(AdminPageController::HOME_SECTIONS, JSON_UNESCAPED_UNICODE),
            ]);
        }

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

        $this->call(TestimonialSeeder::class);
    }
}
