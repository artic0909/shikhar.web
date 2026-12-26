<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Load parsed themes & tours catalog for admin stats and tables.
     *
     * @return array{themes: array<int, array<string, mixed>>, tours: array<int, array<string, mixed>>}
     */
    private function loadCatalog(): array
    {
        $path = storage_path('app/tibet_themes.json');
        $data = file_exists($path) ? json_decode((string) file_get_contents($path), true) : [];

        return [
            'themes' => $data['themes'] ?? config('tibet_tours.themes', []),
            'tours' => $data['tours'] ?? config('tibet_tours.tours', []),
        ];
    }

    /**
     * Display the Metis-style admin dashboard.
     */
    public function index(): View
    {
        $catalog = $this->loadCatalog();
        $themes = collect($catalog['themes']);
        $tours = collect($catalog['tours']);
        $destinations = collect(config('tibet_tours.destinations', []));

        return view('admin.dashboard', [
            'totalTours' => $tours->count(),
            'totalThemes' => $themes->count(),
            'totalDestinations' => $destinations->count(),
            'themes' => $themes->all(),
            'recentTours' => $tours->take(6)->all(),
        ]);
    }

    /**
     * Display all Tibet tour packages in the admin panel.
     */
    public function tours(): View
    {
        $catalog = $this->loadCatalog();

        return view('admin.tours', [
            'tours' => $catalog['tours'],
            'themes' => $catalog['themes'],
        ]);
    }

    /**
     * Display all trip themes in the admin panel.
     */
    public function themes(): View
    {
        $catalog = $this->loadCatalog();

        return view('admin.themes', [
            'themes' => $catalog['themes'],
        ]);
    }

    /**
     * Display admin enquiries overview.
     */
    public function enquiries(): View
    {
        return view('admin.enquiries');
    }

    /**
     * Display admin settings overview.
     */
    public function settings(): View
    {
        return view('admin.settings');
    }
}
