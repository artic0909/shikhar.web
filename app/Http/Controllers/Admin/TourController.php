<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesIndexTable;
use App\Http\Controllers\Admin\Concerns\HandlesMediaUploads;
use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourCollection;
use App\Models\TripTheme;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TourController extends Controller
{
    use HandlesIndexTable;
    use HandlesMediaUploads;

    public function index(Request $request): View
    {
        $query = Tour::with('tripTheme')->withCount('itineraries')->orderByDesc('id');

        $this->applySearchFilter($query, $request, ['title', 'code', 'route']);
        $this->applyActiveStatusFilter($query, $request);

        if ($themeId = $request->query('theme_id')) {
            $query->where('trip_theme_id', $themeId);
        }

        if ($tourType = $request->query('tour_type')) {
            $query->where('tour_type', $tourType);
        }

        if ($featuredSection = $request->query('featured_section')) {
            $query->where('featured_section', $featuredSection);
        }

        return view('admin.tours.index', [
            'tours' => $this->paginateIndex($query, $request, 10),
            'themes' => TripTheme::orderBy('title')->get(),
        ]);
    }

    public function updateFeaturedSection(Request $request, Tour $tour): RedirectResponse
    {
        $validated = $request->validate([
            'featured_section' => ['nullable', 'in:featured,kailash,signature'],
        ]);

        $tour->update([
            'featured_section' => $validated['featured_section'] ?: null,
        ]);

        return back()->with('success', 'Tour home section updated.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModel($request, Tour::class, 'tour package(s)');
    }

    public function create(): View
    {
        return view('admin.tours.form', [
            'tour' => new Tour(['is_active' => true, 'tour_type' => 'both', 'days_count' => 1]),
            'themes' => TripTheme::orderBy('title')->get(),
            'destinations' => Destination::orderBy('title')->get(),
            'collections' => TourCollection::orderBy('group_type')->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTour($request);
        $validated['slug'] = $this->uniqueSlug(($validated['slug'] ?? '') ?: $validated['title']);

        $tour = Tour::create($validated);
        $this->syncRelations($tour, $request);

        return redirect()->route('admin.tours.index')->with('success', 'Tour package created successfully.');
    }

    public function edit(Tour $tour): View
    {
        $tour->load(['itineraries', 'destinations', 'collections']);

        return view('admin.tours.form', [
            'tour' => $tour,
            'themes' => TripTheme::orderBy('title')->get(),
            'destinations' => Destination::orderBy('title')->get(),
            'collections' => TourCollection::orderBy('group_type')->orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, Tour $tour): RedirectResponse
    {
        $validated = $this->validateTour($request, $tour->id);
        $validated['slug'] = $this->uniqueSlug(($validated['slug'] ?? '') ?: $validated['title'], $tour->id);

        $tour->update($validated);
        $this->syncRelations($tour, $request);

        return redirect()->route('admin.tours.index')->with('success', 'Tour package updated successfully.');
    }

    public function destroy(Tour $tour): RedirectResponse
    {
        $tour->delete();

        return redirect()->route('admin.tours.index')->with('success', 'Tour package deleted.');
    }

    private function validateTour(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'trip_theme_id' => ['nullable', 'exists:trip_themes,id'],
            'code' => ['nullable', 'string', 'max:30'],
            'slug' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'short_title' => ['nullable', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:80'],
            'days_count' => ['nullable', 'integer', 'min:1', 'max:60'],
            'route' => ['nullable', 'string', 'max:500'],
            'best_for' => ['nullable', 'string', 'max:255'],
            'highlights' => ['nullable', 'string'],
            'travel_notice' => ['nullable', 'string'],
            'overview' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'gallery_files' => ['nullable', 'array'],
            'gallery_files.*' => ['image', 'max:5120'],
            'tour_type' => ['required', 'in:private,group,both'],
            'featured_section' => ['nullable', 'in:featured,kailash,signature'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data = $this->resolveMediaFields($request, $data, 'img/uploads', true);

        $data['is_active'] = $request->boolean('is_active');
        $data['short_title'] = ($data['short_title'] ?? null) ?: $data['title'];
        $data['days_count'] = ($data['days_count'] ?? null) ?: 1;
        $data['sort_order'] = $data['sort_order'] ?? 0;

        foreach (['included', 'excluded', 'remarks'] as $listField) {
            $raw = (string) $request->input($listField.'_text', '');
            $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
            $data[$listField] = ! empty($lines) ? $lines : config('tibet_tours.'.$listField, []);
        }

        return $data;
    }

    private function syncRelations(Tour $tour, Request $request): void
    {
        $tour->destinations()->sync($request->input('destinations', []));
        $tour->collections()->sync($request->input('collections', []));

        $days = $request->input('itineraries', []);
        if (is_array($days)) {
            $tour->itineraries()->delete();
            $num = 1;
            foreach ($days as $row) {
                if (empty(trim((string) ($row['day_title'] ?? '')))) {
                    continue;
                }
                $tour->itineraries()->create([
                    'day_number' => $num++,
                    'day_title' => trim($row['day_title']),
                    'description' => trim((string) ($row['description'] ?? '')),
                    'accommodation' => trim((string) ($row['accommodation'] ?? '—')),
                    'meals' => trim((string) ($row['meals'] ?? '—')),
                ]);
            }
        }
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: 'tour';
        $original = $slug;
        $i = 1;
        while (Tour::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $original.'-'.$i++;
        }

        return $slug;
    }
}
