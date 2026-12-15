<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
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
     * Display the combined About Us page with all 4 guides.
     */
    public function about(): View
    {
        return view('frontend.pages.about', ['activeSection' => 'all']);
    }

    /**
     * Display the Our Story page.
     */
    public function ourStory(): View
    {
        return view('frontend.pages.about', ['activeSection' => 'our-story']);
    }

    /**
     * Display the Why Travel With Us page.
     */
    public function whyTravelWithUs(): View
    {
        return view('frontend.pages.about', ['activeSection' => 'why-travel-with-us']);
    }

    /**
     * Display the Tibet Travel Permit Guide page.
     */
    public function tibetPermitGuide(): View
    {
        return view('frontend.pages.about', ['activeSection' => 'tibet-permit-guide']);
    }

    /**
     * Display the Altitude & Safety Guide page.
     */
    public function altitudeSafety(): View
    {
        return view('frontend.pages.about', ['activeSection' => 'altitude-safety']);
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
