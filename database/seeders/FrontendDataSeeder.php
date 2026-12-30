<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\Partner;
use App\Models\SiteSetting;
use App\Models\Tour;
use App\Models\TourCollection;
use App\Models\TourItinerary;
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

        $this->seedExtraTours($themeIds);

        Enquiry::firstOrCreate(
            ['email' => 'sarah.jenkins@example.com', 'source' => 'contact'],
            [
                'tour_id' => Tour::where('slug', 'lhasa-easy-hikes')->value('id'),
                'full_name' => 'Sarah Jenkins',
                'phone' => '+44 7700 900412',
                'country' => 'United Kingdom',
                'message' => 'Looking for a 5-day Lhasa and Yamdrok Lake itinerary in May for 2 travelers.',
                'status' => 'new',
            ]
        );

        Enquiry::firstOrCreate(
            ['email' => 'arvind.nair@example.com', 'source' => 'quick_enquiry'],
            [
                'tour_id' => Tour::where('slug', 'mount-kailash-kora-pilgrimage-trek')->value('id'),
                'full_name' => 'Arvind Nair',
                'phone' => '+91 98201 44510',
                'country' => 'India',
                'message' => 'Please share 2026 group departure dates for Mount Kailash Kora and permit requirements.',
                'status' => 'in_progress',
            ]
        );

        foreach (['traveler1@example.com', 'explorer@example.com'] as $subEmail) {
            NewsletterSubscriber::firstOrCreate(
                ['email' => $subEmail],
                ['subscribed_at' => now()]
            );
        }

        $this->call(TestimonialSeeder::class);
    }

    /**
     * Seed additional dummy tours with itineraries, destinations, and collection links.
     */
    private function seedExtraTours($themeIds): void
    {
        $destIds = Destination::pluck('id', 'slug');
        $collections = TourCollection::pluck('id', 'slug');

        $extraTours = [
            [
                'code' => 'T-010',
                'slug' => 'qinghai-tibet-sky-train-lhasa-explorer',
                'title' => '6 Days Tibet Sky Train & Lhasa Heritage Explorer',
                'short_title' => 'Sky Train & Lhasa Explorer',
                'tagline' => 'Qinghai-Xizang Railway • Potala Palace • Yamdrok Turquoise Lake',
                'duration' => '6 Days / 5 Nights',
                'days_count' => 6,
                'route' => 'Xining → Sky Train → Lhasa → Yamdrok Lake → Lhasa',
                'best_for' => 'First-time visitors seeking scenic rail entry & gradual acclimatization',
                'highlights' => 'Tanggula Pass 5,072m train crossing, Potala Palace, Jokhang Temple, Yamdrok Lake',
                'travel_notice' => 'Tibet Travel Permit required before boarding the train from Xining.',
                'overview' => 'Board the world’s highest railway from Xining across the Tibetan plateau, then explore Lhasa’s iconic monasteries and turquoise Yamdrok Lake at a comfortable pace.',
                'image' => 'img/hero1.webp',
                'tour_type' => 'both',
                'featured_section' => 'featured',
                'trip_theme_id' => $themeIds->get('easy-acclimatization-hiking'),
                'destinations' => ['lhasa', 'yamdrok-gyantse'],
                'collections' => ['china-tibet-train-tours', 'top-5-tibet-tours', '6-days-tibet-culture-tour'],
                'days' => [
                    ['Day 1: Board Qinghai-Tibet Train in Xining', 'Board the overnight soft-sleeper train crossing Kunlun and Tanggula mountain passes.', 'Soft-Sleeper Train', 'None'],
                    ['Day 2: Arrive Lhasa & Rest', 'Meet our Tibetan guide at Lhasa Railway Station and transfer to your hotel for rest.', 'Lhasa', 'None'],
                    ['Day 3: Potala Palace & Jokhang Temple', 'Guided visit to Potala Palace, Jokhang Temple, and Barkhor pilgrim circuit.', 'Lhasa', 'Breakfast'],
                    ['Day 4: Drepung & Sera Monasteries', 'Explore Drepung Monastery and watch afternoon monk debates at Sera Monastery.', 'Lhasa', 'Breakfast'],
                    ['Day 5: Yamdrok Turquoise Lake Excursion', 'Cross Kampala Pass (4,790m) for panoramic views of Yamdrok Yumtso Lake.', 'Lhasa', 'Breakfast'],
                    ['Day 6: Departure from Lhasa', 'Transfer to Lhasa Gonggar Airport or Railway Station for your onward journey.', '—', 'Breakfast'],
                ],
            ],
            [
                'code' => 'T-011',
                'slug' => 'shigatse-sakya-everest-overland',
                'title' => '8 Days Shigatse, Sakya & Everest Sunset Overland',
                'short_title' => 'Sakya & Everest Overland',
                'tagline' => 'Friendship Highway • Sakya Monastery • Rongbuk & Everest North Face',
                'duration' => '8 Days / 7 Nights',
                'days_count' => 8,
                'route' => 'Lhasa → Yamdrok → Gyantse → Shigatse → Sakya → Everest Base Camp → Lhasa',
                'best_for' => 'Overland & photography travelers seeking classic Himalayan vistas',
                'highlights' => 'Pelkor Chode Kumbum, Tashilhunpo, Sakya Grey Monastery, Everest sunset & sunrise',
                'travel_notice' => 'Requires both Tibet Travel Permit and Alien’s Travel Permit.',
                'overview' => 'A classic overland expedition along the Friendship Highway combining Lhasa heritage, medieval Sakya Monastery, and an overnight stay near Everest North Base Camp.',
                'image' => 'img/mteverest%20.webp',
                'tour_type' => 'both',
                'featured_section' => 'kailash',
                'trip_theme_id' => $themeIds->get('everest-base-camp-walks'),
                'destinations' => ['lhasa', 'yamdrok-gyantse', 'everest-shigatse'],
                'collections' => ['mt-everest-adventures', 'overland-journeys', '8-days-tibet-everest-base-camp-group-tour'],
                'days' => [
                    ['Day 1: Arrival in Lhasa', 'Airport pickup and acclimatization rest in Lhasa.', 'Lhasa', 'None'],
                    ['Day 2: Lhasa Monastic Highlights', 'Visit Potala Palace, Jokhang Temple, and Barkhor Street.', 'Lhasa', 'Breakfast'],
                    ['Day 3: Lhasa → Yamdrok → Gyantse → Shigatse', 'Scenic drive over Kampala and Karola passes to Shigatse.', 'Shigatse', 'Breakfast'],
                    ['Day 4: Shigatse → Sakya → Tingri', 'Explore Tashilhunpo and Sakya Monastery before heading toward Tingri.', 'Tingri', 'Breakfast'],
                    ['Day 5: Rongbuk Monastery & Everest Base Camp', 'Cross Gawula Pass for 5-peak Himalayan panorama and sunset at Everest Base Camp.', 'Rongbuk', 'Breakfast'],
                    ['Day 6: Everest Sunrise → Shigatse', 'Morning views of Everest North Face and return drive to Shigatse.', 'Shigatse', 'Breakfast'],
                    ['Day 7: Shigatse → Lhasa', 'Follow the Yarlung Tsangpo river valley back to Lhasa.', 'Lhasa', 'Breakfast'],
                    ['Day 8: Departure from Lhasa', 'Transfer to airport or train station.', '—', 'Breakfast'],
                ],
            ],
            [
                'code' => 'T-012',
                'slug' => 'lhasa-winter-losar-monastery-tour',
                'title' => '4 Days Lhasa Winter Sun & Monastery Retreat',
                'short_title' => 'Lhasa Winter Retreat',
                'tagline' => 'Sunny Winter Skies • Quiet Monasteries • Authentic Pilgrim Culture',
                'duration' => '4 Days / 3 Nights',
                'days_count' => 4,
                'route' => 'Lhasa → Potala → Sera → Ganden → Lhasa',
                'best_for' => 'Winter travelers looking for peaceful monasteries and clear blue skies',
                'highlights' => 'Crowd-free Potala Palace, winter pilgrim kora, Ganden ridge views',
                'travel_notice' => 'Ideal from November to March with daytime sun in Lhasa.',
                'overview' => 'Experience Lhasa in its most authentic winter season with crisp sunshine, uncrowded shrines, and vibrant local pilgrimage life.',
                'image' => 'img/Potala.webp',
                'tour_type' => 'private',
                'featured_section' => 'signature',
                'trip_theme_id' => $themeIds->get('monastery-to-monastery-treks'),
                'destinations' => ['lhasa'],
                'collections' => ['tibet-winter-tour', 'tibet-day-tours', '4-days-tibet-lhasa-tour-package'],
                'days' => [
                    ['Day 1: Arrive in Lhasa', 'Warm Tibetan welcome and hotel transfer.', 'Lhasa', 'None'],
                    ['Day 2: Potala Palace & Jokhang Temple', 'Explore Potala Palace and walk Barkhor Kora with local pilgrims.', 'Lhasa', 'Breakfast'],
                    ['Day 3: Ganden Monastery & Sera Debates', 'Morning excursion to Ganden Monastery and afternoon Sera debates.', 'Lhasa', 'Breakfast'],
                    ['Day 4: Departure', 'Transfer to Lhasa airport or railway station.', '—', 'Breakfast'],
                ],
            ],
        ];

        $defaultIncluded = [
            'Private English-speaking Tibetan guide',
            'Private vehicle with experienced plateau driver',
            'Tibet Travel Permit & Alien’s Travel Permit processing',
            'Selected hotel or guesthouse accommodation with breakfast',
            'Entrance fees for listed monasteries and scenic areas',
        ];
        $defaultExcluded = [
            'International & domestic flights or train tickets (unless specified)',
            'Lunch and dinner',
            'Personal expenses and tips for guide & driver',
        ];
        $defaultRemarks = [
            'Send passport and Chinese visa copy 15–20 working days prior to arrival.',
            'Acclimatize gradually during your first two days in Lhasa.',
        ];

        foreach ($extraTours as $index => $row) {
            $days = $row['days'];
            $destSlugs = $row['destinations'];
            $colSlugs = $row['collections'];
            unset($row['days'], $row['destinations'], $row['collections']);

            $tour = Tour::updateOrCreate(
                ['slug' => $row['slug']],
                $row + [
                    'included' => $defaultIncluded,
                    'excluded' => $defaultExcluded,
                    'remarks' => $defaultRemarks,
                    'sort_order' => 10 + $index,
                    'is_active' => true,
                ]
            );

            if ($tour->itineraries()->count() === 0) {
                foreach ($days as $dayIdx => $d) {
                    TourItinerary::create([
                        'tour_id' => $tour->id,
                        'day_number' => $dayIdx + 1,
                        'day_title' => $d[0],
                        'description' => $d[1],
                        'accommodation' => $d[2],
                        'meals' => $d[3],
                    ]);
                }
            }

            $tour->destinations()->syncWithoutDetaching(
                collect($destSlugs)->map(fn ($s) => $destIds->get($s))->filter()->all()
            );

            $tour->collections()->syncWithoutDetaching(
                collect($colSlugs)->map(fn ($s) => $collections->get($s))->filter()->all()
            );
        }
    }
}
