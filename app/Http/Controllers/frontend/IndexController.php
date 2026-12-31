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
use App\Models\TourCollection;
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
        $heroSlides = HeroSlide::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $savedRaw = SiteSetting::where('key', 'home_sections')->value('value');
        $saved = $savedRaw ? json_decode($savedRaw, true) : [];
        if (! is_array($saved)) {
            $saved = [];
        }

        $homeSections = [];
        foreach (AdminPageController::HOME_SECTIONS as $key => $defaults) {
            $row = $saved[$key] ?? [];
            $homeSections[$key] = [
                'title' => ! empty($row['title']) ? $row['title'] : $defaults['title'],
                'subtitle' => $row['subtitle'] ?? $defaults['subtitle'],
                'bg_image' => $row['bg_image'] ?? $defaults['bg_image'],
                'items' => isset($defaults['items'])
                    ? (is_array($row['items'] ?? null) ? $row['items'] : $defaults['items'])
                    : null,
            ];
        }

        $themes = TripTheme::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $destinations = Destination::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $allActiveTours = Tour::with(['tripTheme:id,slug', 'destinations:id,slug'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $searchMatrix = $allActiveTours->map(fn (Tour $t) => [
            'theme' => $t->tripTheme?->slug,
            'destinations' => $t->destinations->pluck('slug')->values()->all(),
            'days' => (int) $t->days_count,
        ])->values()->all();

        $featuredTours = $allActiveTours->where('featured_section', 'featured')->values();
        if ($featuredTours->isEmpty()) {
            $featuredTours = $allActiveTours->slice(0, 3)->values();
        }

        $kailashTours = $allActiveTours->where('featured_section', 'kailash')->values();
        if ($kailashTours->isEmpty()) {
            $kailashTours = $allActiveTours->slice(3, 3)->values();
        }

        $signatureTours = $allActiveTours->where('featured_section', 'signature')->values();
        if ($signatureTours->isEmpty()) {
            $signatureTours = $allActiveTours->slice(6, 3)->values();
        }

        $homeTestimonials = Testimonial::where('is_active', true)
            ->where('type', 'client_feedback')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('frontend.pages.index', [
            'heroSlides' => $heroSlides,
            'homeSections' => $homeSections,
            'themes' => $themes,
            'destinations' => $destinations,
            'featuredTours' => $featuredTours,
            'kailashTours' => $kailashTours,
            'signatureTours' => $signatureTours,
            'homeTestimonials' => $homeTestimonials,
            'searchMatrix' => $searchMatrix,
        ]);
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
     * Format a DB Tour model into the view payload expected by listing/detail blades.
     */
    private function formatTour(Tour $tour): array
    {
        return [
            'id' => $tour->id,
            'slug' => $tour->slug,
            'code' => $tour->code ?? ('T-' . str_pad((string) $tour->id, 3, '0', STR_PAD_LEFT)),
            'title' => $tour->title,
            'short_title' => $tour->short_title ?: $tour->title,
            'tagline' => $tour->tagline ?? '',
            'duration' => $tour->duration ?? ($tour->days_count . ' Days'),
            'route' => $tour->route ?? '',
            'theme' => $tour->tripTheme?->title ?? 'Tibet Tour',
            'theme_slug' => $tour->tripTheme?->slug ?? '',
            'best_for' => $tour->best_for ?? 'All International Travelers',
            'highlights' => $tour->highlights ?? '',
            'travel_notice' => $tour->travel_notice ?? '',
            'overview' => $tour->overview ?? '',
            'image' => $tour->image ?: 'img/Potala.webp',
            'gallery' => $tour->gallery_images ?? [],
            'included' => $tour->included ?? [],
            'excluded' => $tour->excluded ?? [],
            'remarks' => $tour->remarks ?? [],
            'itinerary' => $tour->relationLoaded('itineraries')
                ? $tour->itineraries->sortBy('day_number')->map(fn ($it) => [
                    'day' => str_starts_with(strtolower((string) $it->day_title), 'day ')
                        ? $it->day_title
                        : 'Day ' . $it->day_number . ': ' . $it->day_title,
                    'desc' => $it->description ?? '',
                    'accommodation' => $it->accommodation ?: 'Selected Hotel / Guesthouse',
                    'meals' => $it->meals ?: 'Breakfast',
                ])->values()->all()
                : [],
        ];
    }

    /**
     * Format a DB TripTheme model for listing views.
     */
    private function formatTheme(TripTheme $theme): array
    {
        return [
            'slug' => $theme->slug,
            'title' => $theme->title,
            'image' => $theme->image ?: 'img/Potala.webp',
            'description' => $theme->description ?? '',
            'intro' => $theme->intro ?? $theme->description ?? '',
            'moretext' => $theme->moretext ?? '',
            'tour_count' => $theme->tours_count ?? $theme->tours()->where('is_active', true)->count(),
        ];
    }

    /**
     * Format a DB Destination model for listing views.
     */
    private function formatDestination(Destination $dest): array
    {
        return [
            'slug' => $dest->slug,
            'title' => $dest->title,
            'subtitle' => $dest->subtitle ?? '',
            'description' => $dest->description ?? '',
            'image' => $dest->image ?: 'img/Potala.webp',
            'tour_codes' => $dest->relationLoaded('tours')
                ? $dest->tours->pluck('code')->filter()->values()->all()
                : [],
        ];
    }

    /**
     * Display the Trip Themes page from the database.
     */
    public function themes(): View
    {
        $themes = TripTheme::withCount(['tours' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (TripTheme $t) => $this->formatTheme($t))
            ->all();

        return view('frontend.pages.themes', [
            'themes' => $themes,
        ]);
    }

    /**
     * Display a single Trip Theme page from the database.
     */
    public function themeDetail(Request $request, string $slug): View
    {
        $theme = TripTheme::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $tours = Tour::with('tripTheme')
            ->where('is_active', true)
            ->where('trip_theme_id', $theme->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Tour $t) => $this->formatTour($t));

        return view('frontend.pages.tours', [
            'paginator' => $this->paginateTours($tours, $request, 6),
            'pageTitle' => $theme->title,
            'pageIntro' => $theme->intro ?? $theme->description ?? '',
            'pageMoreIntro' => $theme->moretext ?? '',
            'breadcrumbParent' => ['label' => 'Trip Themes', 'url' => route('themes.index')],
            'themes' => TripTheme::where('is_active', true)->orderBy('sort_order')->get()->map(fn (TripTheme $t) => $this->formatTheme($t))->all(),
            'destinations' => Destination::where('is_active', true)->orderBy('sort_order')->get()->map(fn (Destination $d) => $this->formatDestination($d))->all(),
        ]);
    }

    /**
     * Display the Destinations page from the database.
     */
    public function destinations(): View
    {
        $destinations = Destination::with(['tours' => fn ($q) => $q->where('is_active', true)->select('tours.id', 'tours.code')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Destination $d) => $this->formatDestination($d))
            ->all();

        return view('frontend.pages.destinations', [
            'destinations' => $destinations,
        ]);
    }

    /**
     * Display the Tibet Tours listing page from the database with optional filters.
     */
    public function tours(Request $request, ?string $category = null): View
    {
        $query = Tour::with(['tripTheme', 'destinations'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');

        $pageTitle = 'Tibet Tours & Packages';
        $pageIntro = 'Tibet offers journeys for every traveler, from gentle monastery and lakeside walks to classic valley pass treks, cycling routes, festival tours, and sacred mountain circuits.';

        if ($category) {
            $categoryMap = [
                'trekking' => ['title' => 'Tibet Trekking & Hiking', 'keyword' => 'trek'],
                'kailash' => ['title' => 'Mount Kailash Yatra & Pilgrimage', 'keyword' => 'kailash'],
                'special' => ['title' => 'Special Cultural & Festival Tours', 'keyword' => 'monastery'],
                'overland' => ['title' => 'China National Highway 318 & Overland', 'keyword' => 'overland'],
            ];
            if (isset($categoryMap[$category])) {
                $pageTitle = $categoryMap[$category]['title'];
                $kw = $categoryMap[$category]['keyword'];
                $query->where(function ($q) use ($kw) {
                    $q->where('title', 'like', "%{$kw}%")
                        ->orWhere('route', 'like', "%{$kw}%")
                        ->orWhere('highlights', 'like', "%{$kw}%");
                });
            }
        }

        if ($themeSlug = $request->query('theme')) {
            $theme = TripTheme::where('slug', $themeSlug)->where('is_active', true)->first();
            if ($theme) {
                $query->where('trip_theme_id', $theme->id);
                $pageTitle = $theme->title;
                $pageIntro = $theme->intro ?? $theme->description ?? $pageIntro;
            }
        }

        if ($destSlug = $request->query('destination')) {
            $dest = Destination::where('slug', $destSlug)->where('is_active', true)->first();
            if ($dest) {
                $query->whereHas('destinations', fn ($q) => $q->where('destinations.id', $dest->id));
                $pageTitle = $dest->title . ' Tours';
                $pageIntro = $dest->description ?? $pageIntro;
            }
        }

        if ($daysRange = $request->query('days')) {
            match ($daysRange) {
                '1-4' => $query->where('days_count', '<=', 4),
                '4-6' => $query->whereBetween('days_count', [4, 6]),
                '5-7' => $query->whereBetween('days_count', [5, 7]),
                '7-10' => $query->whereBetween('days_count', [7, 10]),
                '8-15' => $query->where('days_count', '>=', 8),
                '11-15' => $query->whereBetween('days_count', [11, 15]),
                '16+' => $query->where('days_count', '>=', 16),
                default => null,
            };
        }

        $tours = $query->get()->map(fn (Tour $t) => $this->formatTour($t));

        return view('frontend.pages.tours', [
            'paginator' => $this->paginateTours($tours, $request, 6),
            'pageTitle' => $pageTitle,
            'pageIntro' => $pageIntro,
            'pageMoreIntro' => '',
            'breadcrumbParent' => ['label' => 'Destinations', 'url' => route('destinations.index')],
            'themes' => TripTheme::where('is_active', true)->orderBy('sort_order')->get()->map(fn (TripTheme $t) => $this->formatTheme($t))->all(),
            'destinations' => Destination::with('tours:id,code')->where('is_active', true)->orderBy('sort_order')->get()->map(fn (Destination $d) => $this->formatDestination($d))->all(),
        ]);
    }

    /**
     * Display a single Tibet tour detail page from the database.
     */
    public function showTour(string $slug): View
    {
        $dbTour = Tour::with(['tripTheme', 'itineraries'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $tour = $this->formatTour($dbTour);
        $otherTours = Tour::with('tripTheme')
            ->where('is_active', true)
            ->where('id', '!=', $dbTour->id)
            ->orderBy('sort_order')
            ->take(6)
            ->get()
            ->map(fn (Tour $t) => $this->formatTour($t))
            ->all();

        return view('frontend.pages.tour-detail', [
            'tour' => $tour,
            'included' => $tour['included'],
            'excluded' => $tour['excluded'],
            'remarks' => $tour['remarks'],
            'otherTours' => $otherTours,
        ]);
    }

    /**
     * Display a Private or Group Tour Collection page from the database.
     */
    private function renderCollection(Request $request, string $groupType, ?string $slug, string $groupLabel, string $routeName): View
    {
        $collections = TourCollection::where('group_type', $groupType)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $current = $slug !== null
            ? $collections->firstWhere('slug', $slug)
            : $collections->first();
        abort_if(! $current, 404);

        $tours = $current->tours()
            ->with('tripTheme')
            ->where('tours.is_active', true)
            ->orderBy('tours.sort_order')
            ->get()
            ->map(fn (Tour $t) => $this->formatTour($t));

        $navItems = $collections->map(fn (TourCollection $c) => [
            'slug' => $c->slug,
            'label' => $c->title,
        ])->values()->all();

        return view('frontend.pages.collection', [
            'groupLabel' => $groupLabel,
            'parentRoute' => route($routeName, $collections->first()->slug),
            'routeName' => $routeName,
            'activeSlug' => $current->slug,
            'pageTitle' => $current->title,
            'pageIntro' => $current->intro ?? '',
            'navItems' => $navItems,
            'paginator' => $this->paginateTours($tours, $request, 6),
        ]);
    }

    /**
     * Display the Private Tours modern showcase page.
     */
    public function privateTours(Request $request, ?string $slug = null): View
    {
        return $this->renderCollection($request, 'private', $slug, 'Private Tours', 'private-tours.show');
    }

    /**
     * Display the Group Tours modern showcase page.
     */
    public function groupTours(Request $request, ?string $slug = null): View
    {
        return $this->renderCollection($request, 'group', $slug, 'Group Tours', 'group-tours.show');
    }

    /**
     * Display the modern Testimonials pages (Client Feedback, Video Feedback, Travel Stories, Tripadvisor).
     */
    public function testimonials(string $type = 'client-feedback'): View
    {
        $allowed = ['client-feedback', 'video-feedback', 'travel-stories', 'tripadvisor-review'];
        abort_if(! in_array($type, $allowed, true), 404);

        $all = Testimonial::with('tour')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get()
            ->groupBy('type');

        $clientFeedback = ($all->get('client_feedback') ?? collect())->map(fn (Testimonial $item) => [
            'name' => $item->author_name,
            'country' => $item->country ?? '',
            'date' => $item->date_label ?? '',
            'tour' => $item->title ?: ($item->tour?->short_title ?? $item->tour?->title ?? 'Tibet Tour'),
            'quote' => $item->quote,
            'rating' => max(1, min(5, (int) ($item->rating ?? 5))),
        ])->values()->all();

        $videoFeedback = ($all->get('video_feedback') ?? collect())->map(fn (Testimonial $item) => [
            'title' => $item->title ?? 'Traveler Video Story',
            'guest' => $item->author_name,
            'country' => $item->country ?? '',
            'route' => $item->date_label ?: ($item->tour?->short_title ?? $item->tour?->title ?? 'Tibet Tour'),
            'duration' => $item->duration ?: '03:00',
            'image' => $item->image ?: 'img/Potala.webp',
            'video_url' => $item->video_url,
            'summary' => $item->quote,
        ])->values()->all();

        $travelStories = ($all->get('travel_story') ?? collect())->map(fn (Testimonial $item) => [
            'title' => $item->title ?? 'Tibet Travel Story',
            'author' => $item->author_name,
            'tag' => $item->country ?: 'Travel Story',
            'read_time' => $item->read_time ?: '5 min read',
            'image' => $item->image ?: 'img/Potala.webp',
            'tour_slug' => $item->tour?->slug ?? 'lhasa-easy-hikes',
            'excerpt' => $item->quote,
        ])->values()->all();

        $tripadvisorReviews = ($all->get('tripadvisor') ?? collect())->map(fn (Testimonial $item) => [
            'headline' => $item->title ?? 'Verified Tibet Tour Review',
            'author' => $item->author_name,
            'trip' => $item->country ?: ($item->tour?->short_title ?? $item->tour?->title ?? 'Tibet Tour'),
            'date' => $item->date_label ?? '',
            'body' => $item->quote,
            'rating' => max(1, min(5, (int) ($item->rating ?? 5))),
        ])->values()->all();

        return view('frontend.pages.testimonials', [
            'activeType' => $type,
            'clientFeedback' => $clientFeedback,
            'videoFeedback' => $videoFeedback,
            'travelStories' => $travelStories,
            'tripadvisorReviews' => $tripadvisorReviews,
        ]);
    }

    /**
     * Display the Brochures & Guides page from the database.
     */
    public function brochures(): View
    {
        $tours = Tour::with('tripTheme')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(20)
            ->get()
            ->map(fn (Tour $t) => $this->formatTour($t))
            ->all();

        return view('frontend.pages.brochures', [
            'tours' => $tours,
        ]);
    }

    /**
     * Display the Contact Us page from the database.
     */
    public function contact(Request $request): View
    {
        $tours = Tour::with('tripTheme')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Tour $t) => $this->formatTour($t))
            ->all();

        $requestedTour = trim((string) $request->query('tour', ''));
        $selectedTour = collect($tours)->first(function ($t) use ($requestedTour) {
            if ($requestedTour === '') {
                return false;
            }

            return strcasecmp((string) ($t['slug'] ?? ''), $requestedTour) === 0
                || strcasecmp((string) ($t['code'] ?? ''), $requestedTour) === 0;
        });

        $contactPage = Page::where('slug', 'contact-us')
            ->where('is_active', true)
            ->first();

        $monthNames = ['4' => 'April', '5' => 'May', '6' => 'June', '7' => 'July', '8' => 'August', '9' => 'September', '10' => 'October'];
        $rawMonth = trim((string) $request->query('month', ''));
        if (preg_match('/^\d{4}-\d{2}$/', $rawMonth)) {
            try {
                $prefillTravelDates = \Carbon\Carbon::createFromFormat('Y-m', $rawMonth)->format('F Y');
            } catch (\Throwable $e) {
                $prefillTravelDates = $rawMonth;
            }
        } else {
            $prefillTravelDates = $monthNames[$rawMonth] ?? $rawMonth;
        }

        return view('frontend.pages.contact', [
            'tours' => $tours,
            'contactPage' => $contactPage,
            'selectedTour' => $selectedTour,
            'enquirySource' => $request->query('source', $selectedTour ? 'tour_detail' : 'contact'),
            'originDetail' => $request->query('origin', ''),
            'prefillTravelDates' => $prefillTravelDates,
        ]);
    }

    /**
     * Store a Quick Enquiry or Contact Us submission.
     */
    public function submitEnquiry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'tour_code' => ['nullable', 'string', 'max:120'],
            'travel_dates' => ['nullable', 'string', 'max:120'],
            'group_size' => ['nullable', 'string', 'max:60'],
            'message' => ['required', 'string', 'max:2000'],
            'source' => ['nullable', 'string', 'max:40'],
            'origin_detail' => ['nullable', 'string', 'max:255'],
        ]);

        $tourId = null;
        if (! empty($validated['tour_code'])) {
            $lookup = trim($validated['tour_code']);
            $tourId = Tour::where('slug', $lookup)
                ->orWhere('code', $lookup)
                ->value('id');
        }

        Enquiry::create([
            'tour_id' => $tourId,
            'source' => $validated['source'] ?: 'contact',
            'origin_detail' => $validated['origin_detail'] ?? null,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'country' => $validated['country'] ?? null,
            'travel_dates' => $validated['travel_dates'] ?? null,
            'group_size' => $validated['group_size'] ?? null,
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return back()->with('enquiry_success', 'Thank you! Your enquiry has been sent to our Lhasa & Kathmandu team.');
    }

    /**
     * Subscribe an email address to the newsletter.
     */
    public function subscribeNewsletter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        NewsletterSubscriber::updateOrCreate(
            ['email' => strtolower(trim($validated['email']))],
            ['subscribed_at' => now()]
        );

        return back()->with('newsletter_success', 'Thank you for subscribing to our Tibet Dispatch newsletter!');
    }
}
