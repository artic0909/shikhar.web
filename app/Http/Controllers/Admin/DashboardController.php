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
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $themes = TripTheme::withCount('tours')->orderByDesc('tours_count')->orderBy('sort_order')->get();

        $allEnquiries = Enquiry::select('id', 'status', 'source', 'created_at')->get();

        $chartRanges = [
            '7D' => $this->buildDailySeries($allEnquiries, 7),
            '30D' => $this->buildDailySeries($allEnquiries, 30),
            '90D' => $this->buildDailySeries($allEnquiries, 90, 6),
            '1Y' => $this->buildMonthlySeries($allEnquiries, 12),
        ];

        return view('admin.dashboard', [
            'totalTours' => Tour::count(),
            'activeToursCount' => Tour::where('is_active', true)->count(),
            'totalThemes' => $themes->count(),
            'totalDestinations' => Destination::count(),
            'totalEnquiries' => $allEnquiries->count(),
            'newEnquiriesCount' => $allEnquiries->where('status', 'new')->count(),
            'confirmedEnquiriesCount' => $allEnquiries->where('status', 'confirmed')->count(),
            'totalTestimonials' => Testimonial::count(),
            'totalSlides' => HeroSlide::count(),
            'totalCollections' => TourCollection::count(),
            'totalPartners' => Partner::count(),
            'totalSubscribers' => NewsletterSubscriber::count(),
            'themes' => $themes,
            'recentEnquiries' => Enquiry::with('tour')->orderByDesc('id')->take(5)->get(),
            'chartRanges' => $chartRanges,
        ]);
    }

    /**
     * Build daily (or multi-day step) enquiry and confirmed-booking series.
     */
    private function buildDailySeries($enquiries, int $days, int $stepDays = 1): array
    {
        $labels = [];
        $totalData = [];
        $confirmedData = [];
        $today = Carbon::today();

        for ($offset = $days - 1; $offset >= 0; $offset -= $stepDays) {
            $end = $today->copy()->subDays($offset)->endOfDay();
            $start = $today->copy()->subDays($offset + $stepDays - 1)->startOfDay();

            $labels[] = $stepDays > 1 ? $start->format('M d') : $end->format('M d');
            $bucket = $enquiries->filter(fn ($e) => $e->created_at && $e->created_at->between($start, $end));
            $totalData[] = $bucket->count();
            $confirmedData[] = $bucket->where('status', 'confirmed')->count();
        }

        return [
            'labels' => $labels,
            'enquiries' => $totalData,
            'confirmed' => $confirmedData,
        ];
    }

    /**
     * Build monthly enquiry and confirmed-booking series for the past N months.
     */
    private function buildMonthlySeries($enquiries, int $months): array
    {
        $labels = [];
        $totalData = [];
        $confirmedData = [];
        $now = Carbon::now()->startOfMonth();

        for ($i = $months - 1; $i >= 0; $i--) {
            $monthStart = $now->copy()->subMonths($i)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();

            $labels[] = $monthStart->format('M');
            $bucket = $enquiries->filter(fn ($e) => $e->created_at && $e->created_at->between($monthStart, $monthEnd));
            $totalData[] = $bucket->count();
            $confirmedData[] = $bucket->where('status', 'confirmed')->count();
        }

        return [
            'labels' => $labels,
            'enquiries' => $totalData,
            'confirmed' => $confirmedData,
        ];
    }
}
