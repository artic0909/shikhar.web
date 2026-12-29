<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\HeroSlide;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\TripTheme;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class IndexController extends Controller
{
    /**
     * Load the parsed theme & tour catalog from storage/app/tibet_themes.json.
     *
     * @return array{themes: Collection, tours: Collection}
     */
    private function loadThemeCatalog(): array
    {
        $path = storage_path('app/tibet_themes.json');
        $data = file_exists($path) ? json_decode((string) file_get_contents($path), true) : [];

        $themes = collect($data['themes'] ?? []);
        $tours = collect($data['tours'] ?? []);

        if ($tours->isEmpty()) {
            $tours = collect(config('tibet_tours.tours', []));
        }
        if ($themes->isEmpty()) {
            $themes = collect(config('tibet_tours.themes', []));
        }

        return ['themes' => $themes, 'tours' => $tours];
    }

    /**
     * Paginate a collection of tours cleanly for shikhar.com-style listing views.
     */
    private function paginateTours(Collection $items, Request $request, int $perPage = 6): LengthAwarePaginator
    {
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $values = $items->values();

        return new LengthAwarePaginator(
            $values->forPage($currentPage, $perPage)->values(),
            $values->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );
    }

    /**
     * Display the frontend home page.
     */
    public function index(): View
    {
        return view('frontend.pages.index');
    }

    /**
     * Load dynamic CMS pages, Why Choose Us items, and Top Tibet Regions for the About views.
     */
    private function renderAboutSection(string $activeSection): View
    {
        $slugs = ['our-story', 'why-travel-with-us', 'tibet-permit-guide', 'altitude-safety'];
        $aboutPages = Page::whereIn('slug', $slugs)
            ->where('is_active', true)
            ->get()
            ->keyBy('slug');

        $savedRaw = SiteSetting::where('key', 'home_sections')->value('value');
        $saved = $savedRaw ? json_decode($savedRaw, true) : [];
        $whyItems = $saved['why_choose_us']['items']
            ?? AdminPageController::HOME_SECTIONS['why_choose_us']['items'];

        $topRegions = Destination::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(6)
            ->get();

        return view('frontend.pages.about', [
            'activeSection' => $activeSection,
            'aboutPages' => $aboutPages,
            'whyItems' => $whyItems,
            'topRegions' => $topRegions,
        ]);
    }

    /**
     * Display the combined About Us page with all 4 guides.
     */
    public function about(): View
    {
        return $this->renderAboutSection('all');
    }

    /**
     * Display the Our Story page.
     */
    public function ourStory(): View
    {
        return $this->renderAboutSection('our-story');
    }

    /**
     * Display the Why Travel With Us page.
     */
    public function whyTravelWithUs(): View
    {
        return $this->renderAboutSection('why-travel-with-us');
    }

    /**
     * Display the Tibet Travel Permit Guide page.
     */
    public function tibetPermitGuide(): View
    {
        return $this->renderAboutSection('tibet-permit-guide');
    }

    /**
     * Display the Altitude & Safety Guide page.
     */
    public function altitudeSafety(): View
    {
        return $this->renderAboutSection('altitude-safety');
    }

    /**
     * Display the Trip Themes page (shikhar.com/holidays-ideas UI).
     */
    public function themes(): View
    {
        $catalog = $this->loadThemeCatalog();

        return view('frontend.pages.themes', [
            'themes' => $catalog['themes']->all(),
        ]);
    }

    /**
     * Display a single Trip Theme page (shikhar.com/tribal-tour-in-india UI).
     */
    public function themeDetail(Request $request, string $slug): View
    {
        $catalog = $this->loadThemeCatalog();
        $theme = $catalog['themes']->firstWhere('slug', $slug);
        abort_if(! $theme, 404);

        $tours = $catalog['tours']->where('theme_slug', $slug);

        return view('frontend.pages.tours', [
            'paginator' => $this->paginateTours($tours, $request, 6),
            'pageTitle' => $theme['title'],
            'pageIntro' => $theme['intro'] ?? $theme['description'],
            'pageMoreIntro' => $theme['moretext'] ?? '',
            'breadcrumbParent' => ['label' => 'Trip Themes', 'url' => route('themes.index')],
            'themes' => $catalog['themes']->all(),
            'destinations' => config('tibet_tours.destinations'),
        ]);
    }

    /**
     * Display the Destinations page (shikhar.com/destinations UI).
     */
    public function destinations(): View
    {
        return view('frontend.pages.destinations', [
            'destinations' => config('tibet_tours.destinations'),
        ]);
    }

    /**
     * Display the Tibet Tours listing page with optional theme, destination, or category filter.
     */
    public function tours(Request $request, ?string $category = null): View
    {
        $catalog = $this->loadThemeCatalog();
        $allTours = $catalog['tours'];
        $pageTitle = 'Tibet Tours & Packages';
        $pageIntro = 'Tibet offers journeys for every traveler, from gentle monastery and lakeside walks to classic valley pass treks, cycling routes, festival tours, and sacred mountain circuits.';

        if ($category) {
            $categoryMap = [
                'trekking' => ['title' => 'Tibet Trekking & Hiking', 'theme_slug' => 'trekking-and-hiking'],
                'kailash' => ['title' => 'Mount Kailash Yatra & Pilgrimage', 'theme_slug' => 'religious-spiritual-tours'],
                'special' => ['title' => 'Special Cultural & Festival Tours', 'theme_slug' => 'fairs-and-festivals'],
                'overland' => ['title' => 'China National Highway 318 & Overland', 'theme_slug' => 'china-national-highway-318'],
            ];
            if (isset($categoryMap[$category])) {
                $pageTitle = $categoryMap[$category]['title'];
                $allTours = $allTours->filter(fn ($tour) => ($tour['theme_slug'] ?? '') === $categoryMap[$category]['theme_slug'] || stripos($tour['title'] . ' ' . $tour['route'], $category) !== false);
            }
        }

        if ($themeSlug = $request->query('theme')) {
            $theme = $catalog['themes']->firstWhere('slug', $themeSlug);
            if ($theme) {
                $allTours = $allTours->where('theme_slug', $themeSlug);
                $pageTitle = $theme['title'];
                $pageIntro = $theme['intro'] ?? $theme['description'];
            }
        }

        if ($destSlug = $request->query('destination')) {
            $dest = collect(config('tibet_tours.destinations'))->firstWhere('slug', $destSlug);
            if ($dest) {
                $keyword = strtolower(explode(' ', $dest['title'])[0]);
                $allTours = $allTours->filter(fn ($t) => str_contains(strtolower($t['title'] . ' ' . $t['route'] . ' ' . $t['highlights']), $keyword));
                $pageTitle = $dest['title'] . ' Tours';
                $pageIntro = $dest['description'];
            }
        }

        if ($daysRange = $request->query('days')) {
            $allTours = $allTours->filter(function ($tour) use ($daysRange) {
                preg_match('/(\d+)\s*Days?/i', $tour['duration'], $m);
                $days = isset($m[1]) ? (int) $m[1] : 0;

                return match ($daysRange) {
                    '1-4' => $days <= 4,
                    '5-7' => $days >= 5 && $days <= 7,
                    '8-15' => $days >= 8,
                    default => true,
                };
            });
        }

        return view('frontend.pages.tours', [
            'paginator' => $this->paginateTours($allTours, $request, 6),
            'pageTitle' => $pageTitle,
            'pageIntro' => $pageIntro,
            'pageMoreIntro' => '',
            'breadcrumbParent' => ['label' => 'Destinations', 'url' => route('destinations.index')],
            'themes' => $catalog['themes']->all(),
            'destinations' => config('tibet_tours.destinations'),
        ]);
    }

    /**
     * Display a single Tibet tour detail page.
     */
    public function showTour(string $slug): View
    {
        $catalog = $this->loadThemeCatalog();
        $tour = $catalog['tours']->firstWhere('slug', $slug)
            ?? collect(config('tibet_tours.tours'))->firstWhere('slug', $slug);
        abort_if(! $tour, 404);

        return view('frontend.pages.tour-detail', [
            'tour' => $tour,
            'included' => ! empty($tour['included']) ? $tour['included'] : config('tibet_tours.included'),
            'excluded' => ! empty($tour['excluded']) ? $tour['excluded'] : config('tibet_tours.excluded'),
            'remarks' => ! empty($tour['remarks']) ? $tour['remarks'] : config('tibet_tours.remarks'),
            'otherTours' => $catalog['tours']->where('slug', '!=', $slug)->take(6)->values()->all(),
        ]);
    }

    /**
     * Display the Private Tours modern showcase page.
     */
    public function privateTours(Request $request, string $slug = 'top-5-tibet-tours'): View
    {
        $catalog = $this->loadThemeCatalog();
        $allTours = $catalog['tours'];

        $sections = [
            'top-5-tibet-tours' => [
                'label' => 'Top 5 Tibet Tours',
                'intro' => 'Our five most-requested private Tibet journeys combining Lhasa heritage, Yamdrok Lake, Everest Base Camp, and Mount Kailash.',
                'filter' => fn (Collection $c) => $c->take(5),
            ],
            'cultural-and-spiritual-tour' => [
                'label' => 'Cultural & Spiritual Tour',
                'intro' => 'Immersive private visits to Potala Palace, Jokhang Temple, Samye, Tashilhunpo, and sacred pilgrimage monasteries.',
                'filter' => fn (Collection $c) => $c->whereIn('theme_slug', ['culture-and-heritage', 'religious-spiritual-tours']),
            ],
            'china-tibet-train-tours' => [
                'label' => 'China Tibet Train Tours',
                'intro' => 'Scenic Qinghai-Xizang Railway journeys from Xining, Chengdu, Beijing, Shanghai, Xi’an, Chongqing, Guangzhou, and Hong Kong.',
                'filter' => fn (Collection $c) => $c->where('theme_slug', 'tibet-train-tour'),
            ],
            'overland-journeys' => [
                'label' => 'Overland Journeys',
                'intro' => 'Private 4WD overland expeditions along the G318 Highway, Friendship Highway, and across the Tibetan plateau.',
                'filter' => fn (Collection $c) => $c->where('theme_slug', 'china-national-highway-318')->merge(
                    $c->filter(fn ($t) => stripos(($t['title'] ?? '') . ' ' . ($t['route'] ?? ''), 'overland') !== false || stripos($t['route'] ?? '', 'Shigatse') !== false)
                )->unique('slug'),
            ],
            'tibet-day-tours' => [
                'label' => 'Tibet Day Tours',
                'intro' => 'Short 3 to 4 day private Tibet itineraries ideal for Lhasa acclimatization, Yamdrok Lake, and monastery walks.',
                'filter' => fn (Collection $c) => $c->filter(function ($t) {
                    preg_match('/(\d+)\s*Days?/i', $t['duration'] ?? '', $m);

                    return isset($m[1]) && (int) $m[1] <= 4;
                }),
            ],
            'customise-a-tour' => [
                'label' => 'Customise A Tour',
                'intro' => 'Design your own private Tibet itinerary with our Lhasa-based local experts — flexible pace, hotels, and routes.',
                'filter' => fn (Collection $c) => $c->take(6),
            ],
            'mt-everest-adventures' => [
                'label' => 'Mt.Everest Adventures',
                'intro' => 'Private overland and hiking journeys to Rongbuk Monastery and Everest North Base Camp at 5,200m.',
                'filter' => fn (Collection $c) => $c->filter(fn ($t) => stripos(($t['title'] ?? '') . ' ' . ($t['route'] ?? ''), 'everest') !== false || stripos($t['title'] ?? '', 'ebc') !== false),
            ],
            'tibet-mt-kailash-tours' => [
                'label' => 'Tibet Mt.Kailash Tours',
                'intro' => 'Private Mount Kailash & Lake Manasarovar pilgrimage expeditions across western Ngari and Dolma La Pass.',
                'filter' => fn (Collection $c) => $c->filter(fn ($t) => stripos(($t['title'] ?? '') . ' ' . ($t['route'] ?? ''), 'kailash') !== false || stripos($t['title'] ?? '', 'ali') !== false),
            ],
            'tibet-trekking-adventures' => [
                'label' => 'Tibet Trekking Adventures',
                'intro' => 'Private guided treks from Ganden-to-Samye and Namtso Lake to Yamdrok Yumtso and Yarlung Tsangpo Canyon.',
                'filter' => fn (Collection $c) => $c->where('theme_slug', 'trekking-and-hiking'),
            ],
            'motorbike-and-mountain-bike-tours' => [
                'label' => 'Motorbike And Mountain Bike Tours',
                'intro' => 'High-altitude plateau cycling and overland riding routes across Lhasa, Yamdrok, Nyingchi, and Everest Base Camp.',
                'filter' => fn (Collection $c) => $c->where('theme_slug', 'cycling-trips'),
            ],
            'tibet-winter-tour' => [
                'label' => 'Tibet Winter Tour',
                'intro' => 'Peaceful winter and festival journeys including Losar, Monlam Prayer Festival, Butter Lamp Festival, and sunny Lhasa days.',
                'filter' => fn (Collection $c) => $c->where('theme_slug', 'fairs-and-festivals'),
            ],
        ];

        abort_if(! isset($sections[$slug]), 404);
        $current = $sections[$slug];
        $filtered = ($current['filter'])($allTours);

        $navItems = collect($sections)->map(fn ($item, $key) => [
            'slug' => $key,
            'label' => $item['label'],
        ])->values()->all();

        return view('frontend.pages.collection', [
            'groupLabel' => 'Private Tours',
            'parentRoute' => route('private-tours.show', 'top-5-tibet-tours'),
            'routeName' => 'private-tours.show',
            'activeSlug' => $slug,
            'pageTitle' => $current['label'],
            'pageIntro' => $current['intro'],
            'navItems' => $navItems,
            'paginator' => $this->paginateTours($filtered, $request, 6),
        ]);
    }

    /**
     * Display the Group Tours modern showcase page.
     */
    public function groupTours(Request $request, string $slug = '4-days-tibet-lhasa-tour-package'): View
    {
        $catalog = $this->loadThemeCatalog();
        $allTours = $catalog['tours'];

        $sections = [
            '4-days-tibet-lhasa-tour-package' => [
                'label' => '4 Days Tibet Lhasa Tour Package',
                'intro' => 'Small-group Lhasa cultural & monastery tour covering Potala Palace, Jokhang Temple, Barkhor Kora, and Sera Monastery.',
                'filter' => fn (Collection $c) => $c->filter(fn ($t) => preg_match('/^(3|4)\s*Days?/i', $t['duration'] ?? '')),
            ],
            '6-days-tibet-culture-tour' => [
                'label' => '6 Days Tibet Culture Tour',
                'intro' => '6-day small-group heritage loop from Lhasa to Yamdrok Lake, Gyantse Pelkor Chode, and Shigatse Tashilhunpo Monastery.',
                'filter' => fn (Collection $c) => $c->filter(fn ($t) => preg_match('/^(5|6)\s*Days?/i', $t['duration'] ?? '') && (($t['theme_slug'] ?? '') === 'culture-and-heritage' || stripos($t['theme'] ?? '', 'culture') !== false)),
            ],
            '7-days-lhasa-to-kathmandu-overland-tour' => [
                'label' => '7 Days Lhasa To Kathmandu Overland Tour',
                'intro' => 'Scenic trans-Himalayan overland group journey along the Friendship Highway via Yamdrok, Shigatse, and Everest.',
                'filter' => fn (Collection $c) => $c->filter(fn ($t) => preg_match('/^7\s*Days?/i', $t['duration'] ?? '') || stripos($t['route'] ?? '', 'gyantse') !== false),
            ],
            '8-days-tibet-everest-base-camp-group-tour' => [
                'label' => '8 Days Tibet Everest Base Camp Group Tour',
                'intro' => 'Small-group Everest North Base Camp expedition with gradual acclimatisation, Rongbuk Monastery, and oxygen support.',
                'filter' => fn (Collection $c) => $c->filter(fn ($t) => stripos(($t['title'] ?? '') . ' ' . ($t['route'] ?? ''), 'everest') !== false),
            ],
            '12-days-mount-kailash-and-nepal-border-tour' => [
                'label' => '12 Days Mount Kailash And Nepal Border Tour',
                'intro' => '12-day Mount Kailash & Lake Manasarovar pilgrimage group departure with full permit handling and plateau support.',
                'filter' => fn (Collection $c) => $c->filter(fn ($t) => preg_match('/^(11|12)\s*Days?/i', $t['duration'] ?? '') || stripos($t['title'] ?? '', 'kailash') !== false),
            ],
            '15-days-kailash-mansarovar-tour' => [
                'label' => '15 Days Kailash Mansarovar Tour',
                'intro' => 'Extended 13–17 day Kailash Manasarovar & Ngari highland group expedition led by veteran native Tibetan guides.',
                'filter' => fn (Collection $c) => $c->filter(fn ($t) => preg_match('/^(13|14|15|16|17)\s*Days?/i', $t['duration'] ?? '')),
            ],
        ];

        abort_if(! isset($sections[$slug]), 404);
        $current = $sections[$slug];
        $filtered = ($current['filter'])($allTours);

        $navItems = collect($sections)->map(fn ($item, $key) => [
            'slug' => $key,
            'label' => $item['label'],
        ])->values()->all();

        return view('frontend.pages.collection', [
            'groupLabel' => 'Group Tours',
            'parentRoute' => route('group-tours.show', '4-days-tibet-lhasa-tour-package'),
            'routeName' => 'group-tours.show',
            'activeSlug' => $slug,
            'pageTitle' => $current['label'],
            'pageIntro' => $current['intro'],
            'navItems' => $navItems,
            'paginator' => $this->paginateTours($filtered, $request, 6),
        ]);
    }

    /**
     * Display the modern Testimonials pages (Client Feedback, Video Feedback, Travel Stories, Tripadvisor).
     */
    public function testimonials(string $type = 'client-feedback'): View
    {
        $allowed = ['client-feedback', 'video-feedback', 'travel-stories', 'tripadvisor-review'];
        abort_if(! in_array($type, $allowed, true), 404);

        return view('frontend.pages.testimonials', [
            'activeType' => $type,
            'clientFeedback' => [
                [
                    'name' => 'Elena Rostova',
                    'country' => 'Germany',
                    'date' => 'October 2026',
                    'tour' => 'Everest Base Camp',
                    'quote' => 'Our Tibet Travel Permits arrived on schedule, and our guide Tenzin made every monastery in Lhasa come alive. Watching sunrise over Everest North Base Camp was unforgettable.',
                ],
                [
                    'name' => 'Arvind & Meera Nair',
                    'country' => 'India',
                    'date' => 'September 2026',
                    'tour' => 'Mount Kailash Kora',
                    'quote' => 'Completing the 3-day Mount Kailash kora at 5,630m felt safe and deeply spiritual thanks to the crew’s acclimatization schedule, warm meals, and constant oxygen checks.',
                ],
                [
                    'name' => 'Marcus Lindqvist',
                    'country' => 'Sweden',
                    'date' => 'August 2026',
                    'tour' => 'Lhasa – Shigatse Overland',
                    'quote' => 'Working directly with a Lhasa local operator made all the difference. Clean 4x4 vehicles, careful plateau drivers, and zero hidden costs or shopping stops.',
                ],
                [
                    'name' => 'Claire Beaumont',
                    'country' => 'France',
                    'date' => 'October 2026',
                    'tour' => 'Namtso & Yamdrok',
                    'quote' => 'Namtso Lake and Yamdrok Lake looked surreal. Thank you Tibet Trekking Tour for crafting a relaxed itinerary that gave us plenty of time to acclimatize.',
                ],
                [
                    'name' => 'Kenji Takahashi',
                    'country' => 'Japan',
                    'date' => 'July 2026',
                    'tour' => 'Photography Tour',
                    'quote' => 'Our guide knew the exact sunrise viewpoints above Yamdrok and quiet back-alleys in Barkhor. Every permit checkpoint went smoothly.',
                ],
                [
                    'name' => 'Sarah & David Jenkins',
                    'country' => 'United Kingdom',
                    'date' => 'May 2026',
                    'tour' => 'Nyingchi & Lhasa',
                    'quote' => 'Mild-altitude forest trails in Nyingchi followed by Lhasa monasteries was the perfect pace for our first visit to Tibet.',
                ],
            ],
            'videoFeedback' => [
                [
                    'title' => 'Sunrise Over Everest North Base Camp (5,200m)',
                    'guest' => 'Elena & Thomas',
                    'country' => 'Germany',
                    'route' => '8 Days Everest Base Camp',
                    'duration' => '03:45',
                    'image' => 'img/' . rawurlencode('mteverest .webp'),
                    'summary' => 'Sharing how gradual acclimatisation in Lhasa and Shigatse made reaching Rongbuk Monastery comfortable and memorable.',
                ],
                [
                    'title' => 'Walking the Sacred 3-Day Kailash Parikrama',
                    'guest' => 'Arvind Nair & Group',
                    'country' => 'India',
                    'route' => '12 Days Kailash Yatra',
                    'duration' => '05:12',
                    'image' => 'img/' . rawurlencode('Tibetannomad .webp'),
                    'summary' => 'Highlights from Darchen, Drirapuk Monastery, and crossing Dolma La Pass with our local Tibetan trekking crew.',
                ],
                [
                    'title' => 'Potala Palace, Barkhor & Yamdrok Turquoise Lake',
                    'guest' => 'Claire Beaumont',
                    'country' => 'France',
                    'route' => '6 Days Lhasa Culture',
                    'duration' => '02:58',
                    'image' => 'img/Potala.webp',
                    'summary' => 'First-hand reflections on Tibetan hospitality, Sera Monastery debates, and walking beside Yamdrok Yumtso.',
                ],
            ],
            'travelStories' => [
                [
                    'title' => 'Morning Pilgrims on Barkhor Street & Sera Monastery Debates',
                    'author' => 'Liam O’Connor',
                    'tag' => 'Culture & Heritage',
                    'read_time' => '5 min read',
                    'image' => 'img/Potala.webp',
                    'tour_slug' => 'lhasa-easy-hikes',
                    'excerpt' => 'Arriving in Lhasa at 3,650m, our guide encouraged us to slow down on day one. By morning two, walking beside local pilgrims spinning prayer wheels around Jokhang Temple felt timeless.',
                ],
                [
                    'title' => 'Crossing Dolma La Pass: 3 Days Around Mount Kailash',
                    'author' => 'Meera Nair',
                    'tag' => 'Sacred Pilgrimage',
                    'read_time' => '7 min read',
                    'image' => 'img/Namtsolake.webp',
                    'tour_slug' => 'mount-kailash-kora-pilgrimage-trek',
                    'excerpt' => 'Standing beneath prayer flags at 5,630m with our Tibetan guide checking our pulse oximeters every few hours gave our whole group confidence and peace of mind.',
                ],
                [
                    'title' => 'Green Valleys & Cypress Forests of Nyingchi',
                    'author' => 'Hannah Lind',
                    'tag' => 'Forest & Lake Trails',
                    'read_time' => '4 min read',
                    'image' => 'img/Nyingchi.webp',
                    'tour_slug' => 'nyingchi-forest-lake-trails',
                    'excerpt' => 'Starting at 3,100m around Basongcuo Lake and the Great Cypress Reserve let us enjoy gentle forest walks before heading higher toward Yamdrok and Gyantse.',
                ],
                [
                    'title' => 'From Ganden Ridge to Samye Monastery on Foot',
                    'author' => 'Daniel Park',
                    'tag' => 'Trekking & Hiking',
                    'read_time' => '6 min read',
                    'image' => 'img/labrang-monastey.webp',
                    'tour_slug' => 'ganden-to-samye-valley-trek',
                    'excerpt' => 'Crossing alpine meadows and yak pastures between two of Tibet’s oldest monasteries was the highlight of our autumn expedition.',
                ],
            ],
            'tripadvisorReviews' => [
                [
                    'headline' => 'Seamless Tibet Permit Handling & Genuine Local Guides',
                    'author' => 'Martin K.',
                    'trip' => 'Lhasa – Everest Base Camp (7 Days)',
                    'date' => 'October 2026',
                    'body' => 'Everything was handled directly from Lhasa without middlemen. Our original paper permit was waiting on arrival and our guide Tenzin was deeply knowledgeable.',
                ],
                [
                    'headline' => 'Best Acclimatisation Pacing for First-Time Tibet Visitors',
                    'author' => 'Sophia L.',
                    'trip' => 'Lhasa & Yamdrok Lake Circuit (4 Days)',
                    'date' => 'September 2026',
                    'body' => 'The team kept days 1 and 2 relaxed in Lhasa with plenty of hydration reminders and oxygen checks. By day 3 at Yamdrok Lake we felt great.',
                ],
                [
                    'headline' => 'Unforgettable Mount Kailash Kora with Experienced Crew',
                    'author' => 'Rajesh V.',
                    'trip' => 'Mount Kailash Pilgrimage (9 Days)',
                    'date' => 'August 2026',
                    'body' => 'Our driver and guide were calm, attentive, and carried pulse oximeters and emergency oxygen throughout the Ngari circuit. Truly transparent pricing.',
                ],
                [
                    'headline' => 'Quiet Monasteries & Authentic Nyingchi Forest Trails',
                    'author' => 'Emma W.',
                    'trip' => 'Nyingchi Forest & Lake Trails (5 Days)',
                    'date' => 'July 2026',
                    'body' => 'Loved escaping the crowds at Basongcuo Lake and Yarlung Valley. Zero shopping stops and warm local hospitality.',
                ],
            ],
        ]);
    }

    /**
     * Display the Brochures & Guides page.
     */
    public function brochures(): View
    {
        $catalog = $this->loadThemeCatalog();

        return view('frontend.pages.brochures', [
            'tours' => $catalog['tours']->take(20)->all(),
        ]);
    }

    /**
     * Display the Contact Us page.
     */
    public function contact(): View
    {
        $catalog = $this->loadThemeCatalog();

        return view('frontend.pages.contact', [
            'tours' => $catalog['tours']->take(25)->all(),
        ]);
    }
}
