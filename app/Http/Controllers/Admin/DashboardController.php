<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\HeroSlide;
use App\Models\NewsletterSubscriber;
use App\Models\Partner;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\TourCollection;
use App\Models\TripTheme;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $themes = TripTheme::withCount('tours')->orderBy('sort_order')->get();

        return view('admin.dashboard', [
            'totalTours' => Tour::count(),
            'totalThemes' => $themes->count(),
            'totalDestinations' => Destination::count(),
            'totalEnquiries' => Enquiry::count(),
            'newEnquiriesCount' => Enquiry::where('status', 'new')->count(),
            'totalTestimonials' => Testimonial::count(),
            'totalSlides' => HeroSlide::count(),
            'totalCollections' => TourCollection::count(),
            'totalPartners' => Partner::count(),
            'totalSubscribers' => NewsletterSubscriber::count(),
            'themes' => $themes,
            'recentEnquiries' => Enquiry::with('tour')->latest()->take(5)->get(),
        ]);
    }
}
