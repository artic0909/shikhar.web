<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class IndexController extends Controller
{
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
        return view('frontend.pages.themes', [
            'themes' => config('tibet_tours.themes'),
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
        $allTours = collect(config('tibet_tours.tours'));
        $pageTitle = 'Tibet Tours & Trekking Packages';
        $pageIntro = 'Tibet offers trekking and hiking for every level, from gentle monastery and lakeside walks to classic valley pass treks and multi-day sacred mountain circuits.';

        if ($category) {
            $allTours = $allTours->filter(fn ($tour) => in_array($category, $tour['categories'], true));
            $titles = [
                'trekking' => 'Tibet Trekking & Hiking',
                'kailash' => 'Mount Kailash Yatra & Pilgrimage',
                'special' => 'Special Cultural & Lake Tours',
                'overland' => 'Overland Tibet Expeditions',
            ];
            $pageTitle = $titles[$category] ?? $pageTitle;
        }

        if ($themeSlug = $request->query('theme')) {
            $theme = collect(config('tibet_tours.themes'))->firstWhere('slug', $themeSlug);
            if ($theme) {
                $allTours = $allTours->whereIn('code', $theme['tour_codes']);
                $pageTitle = $theme['title'];
                $pageIntro = $theme['description'];
            }
        }

        if ($destSlug = $request->query('destination')) {
            $dest = collect(config('tibet_tours.destinations'))->firstWhere('slug', $destSlug);
            if ($dest) {
                $allTours = $allTours->whereIn('code', $dest['tour_codes']);
                $pageTitle = $dest['title'] . ' Tours';
                $pageIntro = $dest['description'];
            }
        }

        if ($daysRange = $request->query('days')) {
            $allTours = $allTours->filter(function ($tour) use ($daysRange) {
                preg_match('/(\d+)\s*Days/i', $tour['duration'], $m);
                $days = isset($m[1]) ? (int) $m[1] : 0;

                return match ($daysRange) {
                    '1-4' => $days <= 4,
                    '5-7' => $days >= 5 && $days <= 7,
                    '8-15' => $days >= 8,
                    default => true,
                };
            });
        }

        $perPage = 5;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $items = $allTours->values();
        $paginator = new LengthAwarePaginator(
            $items->forPage($currentPage, $perPage)->values(),
            $items->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('frontend.pages.tours', [
            'paginator' => $paginator,
            'pageTitle' => $pageTitle,
            'pageIntro' => $pageIntro,
            'themes' => config('tibet_tours.themes'),
            'destinations' => config('tibet_tours.destinations'),
        ]);
    }

    /**
     * Display a single Tibet tour detail page.
     */
    public function showTour(string $slug): View
    {
        $allTours = collect(config('tibet_tours.tours'));
        $tour = $allTours->firstWhere('slug', $slug);
        abort_if(! $tour, 404);

        return view('frontend.pages.tour-detail', [
            'tour' => $tour,
            'included' => config('tibet_tours.included'),
            'excluded' => config('tibet_tours.excluded'),
            'remarks' => config('tibet_tours.remarks'),
            'otherTours' => $allTours->where('slug', '!=', $slug)->take(5)->values()->all(),
        ]);
    }

    /**
     * Display the Brochures & Guides page.
     */
    public function brochures(): View
    {
        return view('frontend.pages.brochures', [
            'tours' => config('tibet_tours.tours'),
        ]);
    }

    /**
     * Display the Contact Us page.
     */
    public function contact(): View
    {
        return view('frontend.pages.contact', [
            'tours' => config('tibet_tours.tours'),
        ]);
    }
}
