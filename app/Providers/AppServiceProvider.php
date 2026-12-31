<?php

namespace App\Providers;

use App\Http\Controllers\Admin\PageController as AdminPageController;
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
use App\Models\TripTheme;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->registerFrontendViewComposer();
        $this->registerAdminViewComposer();
    }

    /**
     * Share accurate live counts with all admin sidebar views.
     */
    protected function registerAdminViewComposer(): void
    {
        View::composer('admin.*', function ($view) {
            $counts = [
                'tours' => 0,
                'themes' => 0,
                'destinations' => 0,
                'private_tours' => 0,
                'group_tours' => 0,
                'collections' => 0,
                'client_feedback' => 0,
                'video_feedback' => 0,
                'travel_story' => 0,
                'tripadvisor' => 0,
                'testimonials' => 0,
                'hero_slides' => 0,
                'enquiries' => 0,
                'partners' => 0,
                'subscribers' => 0,
                'partners_news' => 0,
                'home_sections' => 10,
            ];

            try {
                if (Schema::hasTable('tours')) {
                    $counts['tours'] = Tour::count();
                }
                if (Schema::hasTable('trip_themes')) {
                    $counts['themes'] = TripTheme::count();
                }
                if (Schema::hasTable('destinations')) {
                    $counts['destinations'] = Destination::count();
                }
                if (Schema::hasTable('tour_collections')) {
                    $counts['private_tours'] = TourCollection::where('group_type', 'private')->count();
                    $counts['group_tours'] = TourCollection::where('group_type', 'group')->count();
                    $counts['collections'] = $counts['private_tours'] + $counts['group_tours'];
                }
                if (Schema::hasTable('testimonials')) {
                    $counts['client_feedback'] = Testimonial::where('type', 'client_feedback')->count();
                    $counts['video_feedback'] = Testimonial::where('type', 'video_feedback')->count();
                    $counts['travel_story'] = Testimonial::where('type', 'travel_story')->count();
                    $counts['tripadvisor'] = Testimonial::where('type', 'tripadvisor')->count();
                    $counts['testimonials'] = $counts['client_feedback'] + $counts['video_feedback'] + $counts['travel_story'] + $counts['tripadvisor'];
                }
                if (Schema::hasTable('hero_slides')) {
                    $counts['hero_slides'] = HeroSlide::count();
                }
                if (Schema::hasTable('enquiries')) {
                    $counts['enquiries'] = Enquiry::where('status', 'new')->count();
                }
                if (Schema::hasTable('partners')) {
                    $counts['partners'] = Partner::count();
                }
                if (Schema::hasTable('newsletter_subscribers')) {
                    $counts['subscribers'] = NewsletterSubscriber::count();
                }
                $counts['partners_news'] = $counts['partners'] + $counts['subscribers'];
            } catch (\Throwable $e) {
                // Keep zero fallbacks before migrations run.
            }

            $view->with('adminNavCounts', $counts);
        });
    }

    /**
     * Share global navigation, footer, and contact settings with frontend views.
     */
    protected function registerFrontendViewComposer(): void
    {
        View::composer('frontend.*', function ($view) {
            $settings = [];
            $privateCols = collect();
            $groupCols = collect();
            $footerDestinations = collect();
            $footerPartners = collect();
            $footerTours = collect();
            $footerPages = collect();

            try {
                if (Schema::hasTable('site_settings')) {
                    $settings = SiteSetting::pluck('value', 'key')->all();
                }
                if (Schema::hasTable('tour_collections')) {
                    $privateCols = TourCollection::where('group_type', 'private')
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->get();
                    $groupCols = TourCollection::where('group_type', 'group')
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->get();
                }
                if (Schema::hasTable('destinations')) {
                    $footerDestinations = Destination::where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->take(6)
                        ->get();
                }
                if (Schema::hasTable('partners')) {
                    $footerPartners = Partner::where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->get();
                }
                if (Schema::hasTable('tours')) {
                    $footerTours = Tour::where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->take(6)
                        ->get();
                }
                if (Schema::hasTable('pages')) {
                    $footerPages = Page::where('is_active', true)
                        ->orderBy('id')
                        ->take(6)
                        ->get();
                }
            } catch (\Throwable $e) {
                // Keep empty fallbacks when database is not yet migrated.
            }

            $rawWa = trim((string) ($settings['whatsapp_number'] ?? ''));
            if (str_starts_with($rawWa, 'http')) {
                $whatsappHref = $rawWa;
            } else {
                $digits = preg_replace('/\D+/', '', $rawWa);
                $whatsappHref = $digits ? 'https://wa.me/'.$digits : route('contact');
            }

            $homeSectionsRaw = isset($settings['home_sections']) ? json_decode((string) $settings['home_sections'], true) : [];
            $partnersDefaults = AdminPageController::HOME_SECTIONS['partners'];
            $partnersRow = is_array($homeSectionsRaw['partners'] ?? null) ? $homeSectionsRaw['partners'] : [];
            $partnersSection = [
                'title' => ! empty($partnersRow['title']) ? $partnersRow['title'] : $partnersDefaults['title'],
                'subtitle' => ! empty($partnersRow['subtitle']) ? $partnersRow['subtitle'] : $partnersDefaults['subtitle'],
            ];

            $view->with([
                'siteSettings' => $settings,
                'partnersSection' => $partnersSection,
                'navPrivateCollections' => $privateCols,
                'navGroupCollections' => $groupCols,
                'footerDestinations' => $footerDestinations,
                'footerPartners' => $footerPartners,
                'footerTours' => $footerTours,
                'footerPages' => $footerPages,
                'whatsappHref' => $whatsappHref,
            ]);
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
