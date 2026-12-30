<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesIndexTable;
use App\Http\Controllers\Admin\Concerns\HandlesMediaUploads;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class PageController extends Controller
{
    use HandlesIndexTable;
    use HandlesMediaUploads;

    public const HOME_SECTIONS = [
        'find_tour' => [
            'label' => 'Find a Tour (Search Bar)',
            'title' => 'Find a Tour',
            'subtitle' => '',
            'bg_image' => '',
        ],
        'spirit' => [
            'label' => 'Travel That Matches Your Spirit',
            'title' => 'Travel That Matches Your Spirit',
            'subtitle' => 'Whether you seek sacred pilgrimage, high-altitude trails, or ancient monastic heritage – we craft your route',
            'bg_image' => '',
        ],
        'featured_tours' => [
            'label' => 'Featured Tibet & Himalayan Tours',
            'title' => 'Featured Tibet & Himalayan Tours',
            'subtitle' => 'Handpicked plateau circuits with private 4x4 transport, local Tibetan guides, and all permits included.',
            'bg_image' => '',
        ],
        'kailash_treks' => [
            'label' => 'Kailash Yatra & High-Altitude Treks',
            'title' => 'Kailash Yatra & High-Altitude Treks',
            'subtitle' => 'Guided expeditions across remote valleys and sacred mountain passes led by veteran Tibetan crews',
            'bg_image' => '',
        ],
        'signature_tours' => [
            'label' => 'Signature Cultural & Overland Tours',
            'title' => 'Signature Cultural & Overland Tours',
            'subtitle' => 'Immersive routes through ancient Tibetan valleys, sky-train corridors, and alpine forests',
            'bg_image' => '',
        ],
        'why_choose_us' => [
            'label' => 'Why Travelers Choose Tibet Trekking Tour',
            'title' => 'Why Travelers Choose Tibet Trekking Tour',
            'subtitle' => 'Locally owned Lhasa operator – licensed guides, transparent pricing, and altitude-first care',
            'bg_image' => '',
            'items' => [
                ['title' => 'Direct Local Lhasa Operator', 'content' => 'No third-party middlemen or hidden markups – direct service from start to finish.'],
                ['title' => 'Licensed Native Tibetan Guides', 'content' => 'Fluent English-speaking guides with deep knowledge of monasteries, rituals & culture.'],
                ['title' => 'Official Tibet & Border Permits', 'content' => 'Tibet Travel Permits and Alien’s Travel Permits handled in-house (15–20 working days).'],
                ['title' => 'Altitude-First Safety Protocol', 'content' => 'Gradual acclimatisation routes, pulse oximeters, first-aid kits & emergency oxygen.'],
                ['title' => 'Experienced Highland Drivers', 'content' => 'Careful plateau drivers and well-maintained 4WD Land Cruisers & tourist coaches.'],
                ['title' => '24-Hour Local Support', 'content' => 'Round-the-clock assistance from our Lhasa team throughout your stay in Tibet.'],
            ],
        ],
        'sacred_regions' => [
            'label' => "Discover Tibet's Sacred Regions",
            'title' => "Discover Tibet's Sacred Regions",
            'subtitle' => 'Thoughtfully paced routes blending spiritual depth, alpine scenery, and warm Tibetan hospitality',
            'bg_image' => '',
        ],
        'best_services' => [
            'label' => 'Our Best Services',
            'title' => 'Our Best Services',
            'subtitle' => 'Seamless Ground Operations, Permits & Altitude Safety Across Tibet',
            'bg_image' => '',
            'items' => [
                ['icon' => 'fa-file-text-o', 'title' => 'Official Tibet Travel Permits', 'content' => 'Complete processing of Tibet Travel Permits and Alien’s Travel Permits for Everest Base Camp, Mount Kailash, and Ngari (15–20 working days).'],
                ['icon' => 'fa-car', 'title' => 'Private 4x4 Overland Fleet', 'content' => 'High-altitude-ready Land Cruisers and tourist vehicles with experienced plateau drivers for smooth mountain crossings.'],
                ['icon' => 'fa-users', 'title' => 'Licensed Native Tibetan Guides', 'content' => 'Fluent English-speaking local professionals sharing authentic monastery history, Buddhist philosophy, and hidden valley trails.'],
                ['icon' => 'fa-train', 'title' => 'Qinghai-Tibet Sky Train', 'content' => 'Confirmed soft-sleeper rail tickets from Xining, Chengdu, or Beijing into Lhasa along the world’s highest railway.'],
                ['icon' => 'fa-medkit', 'title' => 'Altitude & Oxygen Safety Care', 'content' => 'Gradual acclimatisation itineraries, daily guide monitoring, first-aid kits, pulse oximeters, and emergency oxygen in every vehicle.'],
                ['icon' => 'fa-phone', 'title' => '24-Hour Local Lhasa Support', 'content' => 'Round-the-clock assistance from our Lhasa team for route adjustments, hotel support, and responsible community travel.'],
            ],
        ],
        'customers_review' => [
            'label' => 'Customers Review',
            'title' => 'Customers Review',
            'subtitle' => 'Verified Experiences Across Tibet',
            'bg_image' => '',
        ],
        'quick_enquiry' => [
            'label' => 'Quick Enquiry',
            'title' => 'Quick Enquiry',
            'subtitle' => '',
            'bg_image' => '',
        ],
        'partners' => [
            'label' => 'Licensed Operations & Partners',
            'title' => 'Licensed Tibet & Himalayan Operations',
            'subtitle' => 'Authorized for Tibet Travel Permit processing, Mount Kailash overland expeditions, and high-altitude trekking logistics across the Tibetan plateau.',
            'bg_image' => '',
        ],
    ];

    public function index(Request $request): View
    {
        $query = Page::orderByDesc('id');

        $this->applySearchFilter($query, $request, ['title', 'slug', 'subtitle']);
        $this->applyActiveStatusFilter($query, $request);

        return view('admin.pages.index', [
            'pages' => $this->paginateIndex($query, $request, 10),
        ]);
    }

    public function editHome(): View
    {
        $savedRaw = SiteSetting::where('key', 'home_sections')->value('value');
        $saved = $savedRaw ? json_decode($savedRaw, true) : [];
        if (! is_array($saved)) {
            $saved = [];
        }

        $sections = [];
        foreach (self::HOME_SECTIONS as $key => $defaults) {
            $row = $saved[$key] ?? [];
            $sections[$key] = [
                'label' => $defaults['label'],
                'title' => $row['title'] ?? $defaults['title'],
                'subtitle' => $row['subtitle'] ?? $defaults['subtitle'],
                'bg_image' => $row['bg_image'] ?? $defaults['bg_image'],
                'items' => isset($defaults['items']) ? (is_array($row['items'] ?? null) ? $row['items'] : $defaults['items']) : null,
            ];
        }

        return view('admin.pages.home', [
            'sections' => $sections,
        ]);
    }

    public function updateHome(Request $request): RedirectResponse
    {
        $request->validate([
            'sections' => ['required', 'array'],
            'sections_bg_files' => ['nullable', 'array'],
            'sections_bg_files.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $savedRaw = SiteSetting::where('key', 'home_sections')->value('value');
        $existing = $savedRaw ? json_decode($savedRaw, true) : [];
        if (! is_array($existing)) {
            $existing = [];
        }

        $inputSections = $request->input('sections', []);
        $uploadedFiles = $request->file('sections_bg_files', []);
        $updated = [];

        foreach (self::HOME_SECTIONS as $key => $defaults) {
            $row = $inputSections[$key] ?? [];
            $bgImage = $existing[$key]['bg_image'] ?? ($row['existing_bg'] ?? $defaults['bg_image']);

            if (! empty($row['remove_bg'])) {
                $bgImage = '';
            }

            if (isset($uploadedFiles[$key]) && $uploadedFiles[$key] instanceof UploadedFile && $uploadedFiles[$key]->isValid()) {
                $bgImage = $this->storeUploadedImage($uploadedFiles[$key], 'img/uploads');
            }

            $entry = [
                'title' => trim((string) ($row['title'] ?? $defaults['title'])),
                'subtitle' => trim((string) ($row['subtitle'] ?? $defaults['subtitle'])),
                'bg_image' => $bgImage,
            ];

            if (isset($defaults['items'])) {
                $rawItems = is_array($row['items'] ?? null) ? $row['items'] : [];
                $entry['items'] = collect($rawItems)
                    ->map(fn ($item) => [
                        'title' => trim((string) ($item['title'] ?? '')),
                        'content' => trim((string) ($item['content'] ?? '')),
                    ])
                    ->filter(fn ($item) => $item['title'] !== '' || $item['content'] !== '')
                    ->values()
                    ->all();
            }

            $updated[$key] = $entry;
        }

        SiteSetting::updateOrCreate(['key' => 'home_sections'], ['value' => json_encode($updated)]);

        return redirect()->route('admin.pages.home')->with('success', 'Home Page sections updated.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModel($request, Page::class, 'page(s)');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', ['page' => $page]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        $page->update($data);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page updated.');
    }
}
