<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMediaUploads;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\Tour;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    use HandlesMediaUploads;

    private const TYPES = [
        'client_feedback' => [
            'label' => 'Client Feedback',
            'singular' => 'Client Feedback',
            'subtitle' => 'Star-rated traveler quotes with tour badge, guest name, country & date',
        ],
        'video_feedback' => [
            'label' => 'Video Feedback',
            'singular' => 'Video Feedback',
            'subtitle' => 'Video review cards with thumbnail, duration badge, video URL, summary & guest',
        ],
        'travel_story' => [
            'label' => 'Travel Stories',
            'singular' => 'Travel Story',
            'subtitle' => 'Photo travel stories with tag, read time, excerpt, author & linked tour',
        ],
        'tripadvisor' => [
            'label' => 'Tripadvisor Review',
            'singular' => 'Tripadvisor Review',
            'subtitle' => 'Tripadvisor bubble-rated reviews with headline, review body, trip & date',
        ],
    ];

    public function index(Request $request): View
    {
        $activeType = $request->query('type');
        if ($activeType && ! array_key_exists($activeType, self::TYPES)) {
            $activeType = null;
        }

        $query = Testimonial::with('tour')->orderBy('sort_order')->orderByDesc('id');

        if ($activeType) {
            $query->where('type', $activeType);
        } else {
            $query->orderBy('type');
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('author_name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('quote', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%");
            });
        }

        return view('admin.testimonials.index', [
            'testimonials' => $query->paginate(15)->withQueryString(),
            'activeType' => $activeType,
            'typesMeta' => self::TYPES,
            'typeCounts' => [
                'all' => Testimonial::count(),
                'client_feedback' => Testimonial::where('type', 'client_feedback')->count(),
                'video_feedback' => Testimonial::where('type', 'video_feedback')->count(),
                'travel_story' => Testimonial::where('type', 'travel_story')->count(),
                'tripadvisor' => Testimonial::where('type', 'tripadvisor')->count(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $type = $request->query('type', 'client_feedback');
        if (! array_key_exists($type, self::TYPES)) {
            $type = 'client_feedback';
        }

        return view('admin.testimonials.form', [
            'testimonial' => new Testimonial(['type' => $type, 'rating' => 5, 'is_active' => true, 'sort_order' => 0]),
            'tours' => Tour::orderBy('title')->get(),
            'typesMeta' => self::TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $testimonial = Testimonial::create($this->validated($request));

        return redirect()
            ->route('admin.testimonials.index', ['type' => $testimonial->type])
            ->with('success', (self::TYPES[$testimonial->type]['singular'] ?? 'Testimonial').' created.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', [
            'testimonial' => $testimonial,
            'tours' => Tour::orderBy('title')->get(),
            'typesMeta' => self::TYPES,
        ]);
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update($this->validated($request));

        return redirect()
            ->route('admin.testimonials.index', ['type' => $testimonial->type])
            ->with('success', (self::TYPES[$testimonial->type]['singular'] ?? 'Testimonial').' updated.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $type = $testimonial->type;
        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials.index', ['type' => $type])
            ->with('success', 'Testimonial deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'tour_id' => ['nullable', 'exists:tours,id'],
            'type' => ['required', 'in:client_feedback,video_feedback,travel_story,tripadvisor'],
            'title' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'date_label' => ['nullable', 'string', 'max:60'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'gallery_files' => ['nullable', 'array'],
            'gallery_files.*' => ['image', 'max:5120'],
            'video_url' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:30'],
            'read_time' => ['nullable', 'string', 'max:30'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data = $this->resolveMediaFields($request, $data, 'img/uploads', true);

        $data['is_active'] = $request->boolean('is_active');
        $data['rating'] = $data['rating'] ?? 5;
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
