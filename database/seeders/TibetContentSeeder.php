<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\HeroSlide;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\Partner;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\TourCollection;
use App\Models\TourItinerary;
use App\Models\TripTheme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class TibetContentSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = storage_path('app/tibet_themes.json');
        $jsonData = file_exists($jsonPath) ? json_decode((string) file_get_contents($jsonPath), true) : [];
        $themesData = $jsonData['themes'] ?? config('tibet_tours.themes', []);
        $toursData = $jsonData['tours'] ?? config('tibet_tours.tours', []);

        // 1. Seed Trip Themes
        $themeMap = [];
        foreach ($themesData as $index => $th) {
            $theme = TripTheme::updateOrCreate(
                ['slug' => $th['slug']],
                [
                    'title' => $th['title'],
                    'image' => $th['image'] ?? null,
                    'description' => $th['description'] ?? null,
                    'intro' => $th['intro'] ?? ($th['description'] ?? null),
                    'moretext' => $th['moretext'] ?? null,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
            $themeMap[$th['slug']] = $theme->id;
        }

        // 2. Seed Destinations
        $destMap = [];
        foreach (config('tibet_tours.destinations', []) as $index => $dest) {
            $model = Destination::updateOrCreate(
                ['slug' => $dest['slug']],
                [
                    'title' => $dest['title'],
                    'subtitle' => $dest['subtitle'] ?? null,
                    'description' => $dest['description'] ?? null,
                    'image' => $dest['image'] ?? null,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
            $destMap[$dest['slug']] = ['model' => $model, 'keyword' => strtolower(explode(' ', $dest['title'])[0])];
        }

        // 3. Seed Tours + Itineraries + Destination Pivot
        $allTours = collect();
        foreach ($toursData as $index => $t) {
            preg_match('/(\d+)\s*Days?/i', $t['duration'] ?? '', $m);
            $daysCount = isset($m[1]) ? (int) $m[1] : 1;

            $tour = Tour::updateOrCreate(
                ['slug' => $t['slug']],
                [
                    'trip_theme_id' => $themeMap[$t['theme_slug'] ?? ''] ?? null,
                    'code' => $t['code'] ?? null,
                    'title' => $t['title'],
                    'short_title' => $t['short_title'] ?? $t['title'],
                    'tagline' => $t['tagline'] ?? null,
                    'duration' => $t['duration'] ?? null,
                    'days_count' => $daysCount,
                    'route' => $t['route'] ?? null,
                    'best_for' => $t['best_for'] ?? null,
                    'highlights' => $t['highlights'] ?? null,
                    'travel_notice' => $t['travel_notice'] ?? null,
                    'overview' => $t['overview'] ?? null,
                    'image' => $t['image'] ?? null,
                    'tour_type' => 'both',
                    'included' => ! empty($t['included']) ? $t['included'] : config('tibet_tours.included', []),
                    'excluded' => ! empty($t['excluded']) ? $t['excluded'] : config('tibet_tours.excluded', []),
                    'remarks' => ! empty($t['remarks']) ? $t['remarks'] : config('tibet_tours.remarks', []),
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );

            $tour->itineraries()->delete();
            foreach ($t['itinerary'] ?? [] as $dayIdx => $day) {
                TourItinerary::create([
                    'tour_id' => $tour->id,
                    'day_number' => $dayIdx + 1,
                    'day_title' => $day['day'] ?? ('Day '.($dayIdx + 1)),
                    'description' => $day['desc'] ?? null,
                    'accommodation' => $day['accommodation'] ?? '—',
                    'meals' => $day['meals'] ?? '—',
                ]);
            }

            $searchBlob = strtolower(($t['title'] ?? '').' '.($t['route'] ?? '').' '.($t['highlights'] ?? ''));
            $destIds = [];
            foreach ($destMap as $d) {
                if (str_contains($searchBlob, $d['keyword'])) {
                    $destIds[] = $d['model']->id;
                }
            }
            if (! empty($destIds)) {
                $tour->destinations()->syncWithoutDetaching($destIds);
            }

            $allTours->push($tour);
        }

        // 4. Seed Private & Group Tour Collections
        $collections = [
            ['group_type' => 'private', 'slug' => 'top-5-tibet-tours', 'title' => 'Top 5 Tibet Tours', 'intro' => 'Our five most-requested private Tibet journeys combining Lhasa heritage, Yamdrok Lake, Everest Base Camp, and Mount Kailash.'],
            ['group_type' => 'private', 'slug' => 'mt-everest-adventures', 'title' => 'Mt.Everest Adventures', 'intro' => 'Private overland and hiking journeys to Rongbuk Monastery and Everest North Base Camp at 5,200m.'],
            ['group_type' => 'private', 'slug' => 'cultural-and-spiritual-tour', 'title' => 'Cultural & Spiritual Tour', 'intro' => 'Immersive private visits to Potala Palace, Jokhang Temple, Samye, Tashilhunpo, and sacred pilgrimage monasteries.'],
            ['group_type' => 'private', 'slug' => 'tibet-mt-kailash-tours', 'title' => 'Tibet Mt.Kailash Tours', 'intro' => 'Private Mount Kailash & Lake Manasarovar pilgrimage expeditions across western Ngari and Dolma La Pass.'],
            ['group_type' => 'private', 'slug' => 'china-tibet-train-tours', 'title' => 'China Tibet Train Tours', 'intro' => 'Scenic Qinghai-Xizang Railway journeys from Xining, Chengdu, Beijing, Shanghai, Xi’an, Chongqing, Guangzhou, and Hong Kong.'],
            ['group_type' => 'private', 'slug' => 'tibet-trekking-adventures', 'title' => 'Tibet Trekking Adventures', 'intro' => 'Private guided treks from Ganden-to-Samye and Namtso Lake to Yamdrok Yumtso and Yarlung Tsangpo Canyon.'],
            ['group_type' => 'private', 'slug' => 'overland-journeys', 'title' => 'Overland Journeys', 'intro' => 'Private 4WD overland expeditions along the G318 Highway, Friendship Highway, and across the Tibetan plateau.'],
            ['group_type' => 'private', 'slug' => 'motorbike-and-mountain-bike-tours', 'title' => 'Motorbike And Mountain Bike Tours', 'intro' => 'High-altitude plateau cycling and overland riding routes across Lhasa, Yamdrok, Nyingchi, and Everest Base Camp.'],
            ['group_type' => 'private', 'slug' => 'tibet-day-tours', 'title' => 'Tibet Day Tours', 'intro' => 'Short 3 to 4 day private Tibet itineraries ideal for Lhasa acclimatization, Yamdrok Lake, and monastery walks.'],
            ['group_type' => 'private', 'slug' => 'tibet-winter-tour', 'title' => 'Tibet Winter Tour', 'intro' => 'Peaceful winter and festival journeys including Losar, Monlam Prayer Festival, Butter Lamp Festival, and sunny Lhasa days.'],
            ['group_type' => 'private', 'slug' => 'customise-a-tour', 'title' => 'Customise A Tour', 'intro' => 'Design your own private Tibet itinerary with our Lhasa-based local experts — flexible pace, hotels, and routes.'],

            ['group_type' => 'group', 'slug' => '4-days-tibet-lhasa-tour-package', 'title' => '4 Days Tibet Lhasa Tour Package', 'intro' => 'Small-group Lhasa cultural & monastery tour covering Potala Palace, Jokhang Temple, Barkhor Kora, and Sera Monastery.'],
            ['group_type' => 'group', 'slug' => '6-days-tibet-culture-tour', 'title' => '6 Days Tibet Culture Tour', 'intro' => '6-day small-group heritage loop from Lhasa to Yamdrok Lake, Gyantse Pelkor Chode, and Shigatse Tashilhunpo Monastery.'],
            ['group_type' => 'group', 'slug' => '7-days-lhasa-to-kathmandu-overland-tour', 'title' => '7 Days Lhasa To Kathmandu Overland Tour', 'intro' => 'Scenic trans-Himalayan overland group journey along the Friendship Highway via Yamdrok, Shigatse, and Everest.'],
            ['group_type' => 'group', 'slug' => '8-days-tibet-everest-base-camp-group-tour', 'title' => '8 Days Tibet Everest Base Camp Group Tour', 'intro' => 'Small-group Everest North Base Camp expedition with gradual acclimatisation, Rongbuk Monastery, and oxygen support.'],
            ['group_type' => 'group', 'slug' => '12-days-mount-kailash-and-nepal-border-tour', 'title' => '12 Days Mount Kailash And Nepal Border Tour', 'intro' => '12-day Mount Kailash & Lake Manasarovar pilgrimage group departure with full permit handling and plateau support.'],
            ['group_type' => 'group', 'slug' => '15-days-kailash-mansarovar-tour', 'title' => '15 Days Kailash Mansarovar Tour', 'intro' => 'Extended 13–17 day Kailash Manasarovar & Ngari highland group expedition led by veteran native Tibetan guides.'],
        ];

        foreach ($collections as $idx => $col) {
            $collection = TourCollection::updateOrCreate(
                ['slug' => $col['slug']],
                [
                    'group_type' => $col['group_type'],
                    'title' => $col['title'],
                    'intro' => $col['intro'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]
            );
            if ($collection->tours()->count() === 0 && $allTours->isNotEmpty()) {
                $collection->tours()->sync($allTours->take(5)->pluck('id')->all());
            }
        }

        // 5. Seed Hero Slides
        if (HeroSlide::count() === 0) {
            $slides = [
                ['title' => 'Journey Across the Roof of the World', 'subtitle' => 'Handcrafted Tibet Cultural Tours & Himalayan Expeditions', 'highlight_text' => 'Lhasa • Shigatse • Everest North Base Camp • Full Tibet Permit Support', 'button_label' => 'Plan Your Tibet Trip', 'button_url' => '/tibet-tours', 'image' => 'img/hero1.webp'],
                ['title' => 'Mount Kailash & Lake Manasarovar Yatra', 'subtitle' => 'Walk the Sacred 52-km Himalayan Kora', 'highlight_text' => 'Guided Pilgrimages with Medical Oxygen, Experienced Sherpa Support & Private 4x4 Fleet', 'button_label' => 'Explore Kailash Routes', 'button_url' => '/kailash-yatra', 'image' => 'img/hero2.webp'],
                ['title' => 'Everest North Face & Rongbuk Valley', 'subtitle' => 'Cross Turquoise Alpine Lakes & 5,000m Passes', 'highlight_text' => 'Overland Departures from Lhasa and Kathmandu Along the Scenic Friendship Highway', 'button_label' => 'View Overland Tours', 'button_url' => '/overland', 'image' => 'img/hero3.webp'],
                ['title' => 'Timeless Monasteries & Living Traditions', 'subtitle' => 'Discover Potala Palace, Jokhang & Sera Monastic Debates', 'highlight_text' => 'Native Tibetan Guides & Acclimatization-First Itineraries Tailored to Your Pace', 'button_label' => 'Discover Cultural Tours', 'button_url' => '/special-tours', 'image' => 'img/hero4.webp'],
                ['title' => 'Sacred Alpine Lakes & Mountain Passes', 'subtitle' => 'Namtso Heavenly Lake & Yamdrok Turquoise Waters', 'highlight_text' => 'Private 4WD Overland Journeys Through Tibet’s Most Scenic High-Altitude Valleys', 'button_label' => 'Explore Lake Routes', 'button_url' => '/trekking', 'image' => 'img/hero5.webp'],
                ['title' => 'Ganden to Samye & Himalayan Treks', 'subtitle' => 'Walk Ancient Pilgrim Trails Across the Tibetan Plateau', 'highlight_text' => 'Full Camp Logistics, Yak Support & Acclimatization-Smart Trekking Routes', 'button_label' => 'View Trekking Tours', 'button_url' => '/trekking', 'image' => 'img/hero6.webp'],
                ['title' => 'Potala Palace & Lhasa Heritage', 'subtitle' => 'Heart of Tibetan Culture & Spiritual History', 'highlight_text' => 'Gentle Acclimatization Walks • Jokhang Temple • Barkhor Kora', 'button_label' => 'View Lhasa Tours', 'button_url' => '/tibet-tours?destination=lhasa', 'image' => 'img/Potala.webp'],
                ['title' => 'Mount Everest North Base Camp', 'subtitle' => 'Rongbuk Monastery & High Himalayan Panoramas', 'highlight_text' => '7-Day Shigatse Loop & Overland Crossings to 5,200m', 'button_label' => 'View Everest Tour', 'button_url' => '/tibet-tours?destination=everest-shigatse', 'image' => 'img/mteverest%20.webp'],
                ['title' => 'Yamdrok Yumtso Holy Lake', 'subtitle' => 'Turquoise Waters & Scenic Ridge Viewpoints', 'highlight_text' => '4-Day Lakeside Circuit Walk & Gyantse Pelkor Chode', 'button_label' => 'View Yamdrok Walk', 'button_url' => '/tibet-tours?destination=yamdrok-gyantse', 'image' => 'img/Yamdorklake.webp'],
                ['title' => 'Namtso Heavenly Lake Trek', 'subtitle' => 'Damxung Alpine Meadows & Tashi Dor Peninsula', 'highlight_text' => '6-Day High-Altitude Sacred Lake Expedition', 'button_label' => 'View Namtso Trek', 'button_url' => '/tibet-tours?destination=namtso-lake', 'image' => 'img/Namtsolake.webp'],
                ['title' => 'Nyingchi Forest & Lake Trails', 'subtitle' => 'Basongcuo Lake & Great Cypress Reserve', 'highlight_text' => 'Mild-Altitude Green Valleys & Yarlung Tsangpo Canyon', 'button_label' => 'View Nyingchi Trails', 'button_url' => '/tibet-tours?destination=nyingchi', 'image' => 'img/Nyingchi.webp'],
                ['title' => 'Tashilhunpo & Yarlung Heritage', 'subtitle' => 'Ancient Monasteries & Canyon Trails', 'highlight_text' => 'Curated Cultural Routes Across Shigatse, Gyantse & Tsedang', 'button_label' => 'View Cultural Routes', 'button_url' => '/special-tours', 'image' => 'img/TashiLhunpomonastery.webp'],
                ['title' => 'Monastery Circuits & Pilgrimages', 'subtitle' => 'Walk Ancient Pilgrim Paths with Local Tibetan Guides', 'highlight_text' => 'Authentic Encounters • All Tibet Travel Permits Included', 'button_label' => 'Explore All Tours', 'button_url' => '/tibet-tours', 'image' => 'img/labrang-monastey.webp'],
                ['title' => 'Highland Nomads & Grand Circuits', 'subtitle' => '12-Day Grand Tibet Trekking & Overland Journey', 'highlight_text' => 'Ganden–Samye • Namtso • Yamdrok • Everest • Nyingchi', 'button_label' => 'View Grand Circuit', 'button_url' => '/tibet-tours', 'image' => 'img/Tibetannomad%20.webp'],
            ];

            foreach ($slides as $i => $s) {
                HeroSlide::create($s + ['sort_order' => $i + 1, 'is_active' => true]);
            }
        }

        // 6. Seed Testimonials
        if (Testimonial::count() === 0) {
            $firstTourId = $allTours->first()?->id;
            $testimonials = [
                ['type' => 'client_feedback', 'title' => 'Everest Base Camp', 'author_name' => 'Elena Rostova', 'country' => 'Germany', 'date_label' => 'October 2026', 'quote' => 'Our Tibet Travel Permits arrived on schedule, and our guide Tenzin made every monastery in Lhasa come alive. Watching sunrise over Everest North Base Camp was unforgettable.', 'rating' => 5],
                ['type' => 'client_feedback', 'title' => 'Mount Kailash Kora', 'author_name' => 'Arvind & Meera Nair', 'country' => 'India', 'date_label' => 'September 2026', 'quote' => 'Completing the 3-day Mount Kailash kora at 5,630m felt safe and deeply spiritual thanks to the crew’s acclimatization schedule, warm meals, and constant oxygen checks.', 'rating' => 5],
                ['type' => 'client_feedback', 'title' => 'Lhasa – Shigatse Overland', 'author_name' => 'Marcus Lindqvist', 'country' => 'Sweden', 'date_label' => 'August 2026', 'quote' => 'Working directly with a Lhasa local operator made all the difference. Clean 4x4 vehicles, careful plateau drivers, and zero hidden costs or shopping stops.', 'rating' => 5],
                ['type' => 'client_feedback', 'title' => 'Namtso & Yamdrok', 'author_name' => 'Claire Beaumont', 'country' => 'France', 'date_label' => 'October 2026', 'quote' => 'Namtso Lake and Yamdrok Lake looked surreal. Thank you Tibet Trekking Tour for crafting a relaxed itinerary that gave us plenty of time to acclimatize.', 'rating' => 5],
                ['type' => 'video_feedback', 'title' => 'Sunrise Over Everest North Base Camp (5,200m)', 'author_name' => 'Elena & Thomas', 'country' => 'Germany', 'date_label' => '8 Days Everest Base Camp', 'duration' => '03:45', 'image' => 'img/mteverest%20.webp', 'quote' => 'Sharing how gradual acclimatisation in Lhasa and Shigatse made reaching Rongbuk Monastery comfortable and memorable.'],
                ['type' => 'video_feedback', 'title' => 'Walking the Sacred 3-Day Kailash Parikrama', 'author_name' => 'Arvind Nair & Group', 'country' => 'India', 'date_label' => '12 Days Kailash Yatra', 'duration' => '05:12', 'image' => 'img/Tibetannomad%20.webp', 'quote' => 'Highlights from Darchen, Drirapuk Monastery, and crossing Dolma La Pass with our local Tibetan trekking crew.'],
                ['type' => 'video_feedback', 'title' => 'Potala Palace, Barkhor & Yamdrok Turquoise Lake', 'author_name' => 'Claire Beaumont', 'country' => 'France', 'date_label' => '6 Days Lhasa Culture', 'duration' => '02:58', 'image' => 'img/Potala.webp', 'quote' => 'First-hand reflections on Tibetan hospitality, Sera Monastery debates, and walking beside Yamdrok Yumtso.'],
                ['type' => 'travel_story', 'title' => 'Morning Pilgrims on Barkhor Street & Sera Monastery Debates', 'author_name' => 'Liam O’Connor', 'country' => 'Culture & Heritage', 'read_time' => '5 min read', 'image' => 'img/Potala.webp', 'tour_id' => $firstTourId, 'quote' => 'Arriving in Lhasa at 3,650m, our guide encouraged us to slow down on day one. By morning two, walking beside local pilgrims spinning prayer wheels around Jokhang Temple felt timeless.'],
                ['type' => 'travel_story', 'title' => 'Crossing Dolma La Pass: 3 Days Around Mount Kailash', 'author_name' => 'Meera Nair', 'country' => 'Sacred Pilgrimage', 'read_time' => '7 min read', 'image' => 'img/Namtsolake.webp', 'tour_id' => $firstTourId, 'quote' => 'Standing beneath prayer flags at 5,630m with our Tibetan guide checking our pulse oximeters every few hours gave our whole group confidence and peace of mind.'],
                ['type' => 'travel_story', 'title' => 'Green Valleys & Cypress Forests of Nyingchi', 'author_name' => 'Hannah Lind', 'country' => 'Forest & Lake Trails', 'read_time' => '4 min read', 'image' => 'img/Nyingchi.webp', 'tour_id' => $firstTourId, 'quote' => 'Starting at 3,100m around Basongcuo Lake and the Great Cypress Reserve let us enjoy gentle forest walks before heading higher toward Yamdrok and Gyantse.'],
                ['type' => 'travel_story', 'title' => 'From Ganden Ridge to Samye Monastery on Foot', 'author_name' => 'Daniel Park', 'country' => 'Trekking & Hiking', 'read_time' => '6 min read', 'image' => 'img/labrang-monastey.webp', 'tour_id' => $firstTourId, 'quote' => 'Crossing alpine meadows and yak pastures between two of Tibet’s oldest monasteries was the highlight of our autumn expedition.'],
                ['type' => 'tripadvisor', 'title' => 'Seamless Tibet Permit Handling & Genuine Local Guides', 'author_name' => 'Martin K.', 'country' => 'Lhasa – Everest Base Camp (7 Days)', 'date_label' => 'October 2026', 'quote' => 'Everything was handled directly from Lhasa without middlemen. Our original paper permit was waiting on arrival and our guide Tenzin was deeply knowledgeable.', 'rating' => 5],
                ['type' => 'tripadvisor', 'title' => 'Best Acclimatisation Pacing for First-Time Tibet Visitors', 'author_name' => 'Sophia L.', 'country' => 'Lhasa & Yamdrok Lake Circuit (4 Days)', 'date_label' => 'September 2026', 'quote' => 'The team kept days 1 and 2 relaxed in Lhasa with plenty of hydration reminders and oxygen checks. By day 3 at Yamdrok Lake we felt great.', 'rating' => 5],
            ];
            foreach ($testimonials as $i => $row) {
                Testimonial::create($row + ['sort_order' => $i + 1, 'is_active' => true]);
            }
        }

        // 7. Seed About / Guide Pages
        $pages = [
            ['slug' => 'our-story', 'title' => 'Our Story', 'subtitle' => 'A local Lhasa-based Tibet travel company — direct service and authentic journeys', 'content' => 'We are a locally owned and operated Tibet travel company rooted in Lhasa, founded and managed by native Tibetan guides with years of professional experience serving international travellers.'],
            ['slug' => 'why-travel-with-us', 'title' => 'Why Travel With Us', 'subtitle' => 'Licensed local guides, transparent pricing and full support throughout your trip', 'content' => 'We are a direct local operator based in Lhasa, with no third-party subcontractors and no hidden middleman markup.'],
            ['slug' => 'tibet-permit-guide', 'title' => 'Tibet Travel Permit Guide', 'subtitle' => 'Everything international travellers need to know before entering Tibet', 'content' => 'The Tibet Travel Permit is the essential official document required for all foreign passport holders to enter and travel within Tibet. Send your documents 15 to 20 working days before arrival.'],
            ['slug' => 'altitude-safety', 'title' => 'Altitude & Safety Guide', 'subtitle' => 'How to prepare for high elevation and travel safely on the Tibetan plateau', 'content' => 'Tibet sits on the world\'s highest plateau, and altitude is the most important factor to plan for before and during your journey.'],
            ['slug' => 'terms-and-conditions', 'title' => 'Terms & Conditions', 'subtitle' => 'Booking terms, permit processing, payment schedule & cancellation policy', 'content' => '<p>All bookings with Tibet Trekking Tour require valid passport and visa documentation submitted at least 15–20 working days prior to departure for Tibet Travel Permit processing.</p><p>Itineraries in high-altitude regions of Tibet may be adjusted by our Lhasa operations team for weather, road conditions, or traveler safety.</p>'],
            ['slug' => 'privacy-policy', 'title' => 'Privacy Policy', 'subtitle' => 'How we protect your personal, passport & travel permit information', 'content' => '<p>Tibet Trekking Tour collects personal and passport details solely for arranging Tibet Travel Permits, Alien’s Travel Permits, hotel reservations, train/flight tickets, and guided tour logistics.</p><p>We never sell or share traveler information with unauthorized third parties.</p>'],
        ];
        foreach ($pages as $p) {
            Page::firstOrCreate(['slug' => $p['slug']], $p + ['is_active' => true]);
        }

        // 8. Seed Partners from public/partner
        if (Partner::count() === 0 && File::exists(public_path('partner'))) {
            $files = collect(File::files(public_path('partner')))
                ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']))
                ->sortBy(fn ($f) => $f->getFilename())
                ->values();

            foreach ($files as $idx => $file) {
                Partner::create([
                    'name' => pathinfo($file->getFilename(), PATHINFO_FILENAME),
                    'image' => 'partner/'.$file->getFilename(),
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }
        }

        // 9. Seed Sample Enquiries & Subscribers
        if (Enquiry::count() === 0) {
            Enquiry::create(['tour_id' => $allTours->first()?->id, 'source' => 'quick', 'full_name' => 'Elena Rostova', 'email' => 'elena@example.com', 'phone' => '+49 170 555019', 'country' => 'Germany', 'message' => 'Interested in Everest Base Camp & Shigatse Loop in October.', 'status' => 'confirmed']);
            Enquiry::create(['tour_id' => $allTours->last()?->id, 'source' => 'contact', 'full_name' => 'Arvind Nair', 'email' => 'arvind@example.com', 'phone' => '+91 98100 55012', 'country' => 'India', 'message' => 'Planning Mount Kailash Yatra for 4 travelers in August.', 'status' => 'in_progress']);
            Enquiry::create(['source' => 'custom_tour', 'full_name' => 'Claire Beaumont', 'email' => 'claire@example.com', 'phone' => '+33 6 12 34 56 78', 'country' => 'France', 'travel_dates' => 'September 2027', 'group_size' => '2 Travelers', 'message' => 'Looking for a custom 8-day Lhasa + Namtso Lake itinerary.', 'status' => 'new']);
        }

        if (NewsletterSubscriber::count() === 0) {
            NewsletterSubscriber::create(['email' => 'traveler@example.com', 'subscribed_at' => now()]);
        }

        // 10. Seed Site Settings
        $settings = [
            'site_name' => 'Tibet Trekking Tour',
            'contact_email' => 'info@tibettrekkingtour.com',
            'contact_phone' => '+977 1 555 0198',
            'lhasa_address' => 'Barkhor East Road, Lhasa, Tibet',
            'kathmandu_address' => 'Thamel Marg, Kathmandu, Nepal',
            'theme_color' => '#FAD216',
        ];
        foreach ($settings as $key => $val) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $val]);
        }
    }
}
