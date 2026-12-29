<?php

use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\HeroSlide;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\TourCollection;
use App\Models\TripTheme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin index tables support latest-first, continuous indexing, per-page options, search, filter, and bulk delete', function () {
    $admin = User::factory()->create();

    $tours = collect();
    for ($i = 1; $i <= 12; $i++) {
        $tours->push(Tour::create([
            'code' => 'T-'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
            'slug' => 'tour-'.$i,
            'title' => 'Tibet Tour '.$i,
            'short_title' => 'Tour '.$i,
            'tour_type' => $i % 2 === 0 ? 'private' : 'group',
            'is_active' => $i <= 10,
        ]));
    }

    // Page 1 shows latest first (Tour 12 down to Tour 3)
    $this->actingAs($admin)
        ->get(route('admin.tours.index', ['per_page' => 10, 'page' => 1]))
        ->assertOk()
        ->assertSee('Tibet Tour 12')
        ->assertDontSee('Tibet Tour 1<');

    // Page 2 shows Tour 2 and Tour 1 with continuous index 11 and 12
    $this->actingAs($admin)
        ->get(route('admin.tours.index', ['per_page' => 10, 'page' => 2]))
        ->assertOk()
        ->assertSee('Tibet Tour 2')
        ->assertSee('Tibet Tour 1')
        ->assertSee('<td class="tt-index-col">11</td>', false)
        ->assertSee('<td class="tt-index-col">12</td>', false);

    // ALL option shows all 12 items on one page
    $this->actingAs($admin)
        ->get(route('admin.tours.index', ['per_page' => 'all']))
        ->assertOk()
        ->assertSee('Tibet Tour 12')
        ->assertSee('Tibet Tour 1');

    // Status & search filter
    $this->actingAs($admin)
        ->get(route('admin.tours.index', ['status' => 'hidden']))
        ->assertOk()
        ->assertSee('Tibet Tour 11')
        ->assertSee('Tibet Tour 12')
        ->assertDontSee('Tibet Tour 10');

    // Bulk delete 2 tours
    $this->actingAs($admin)
        ->post(route('admin.tours.bulk-destroy'), ['ids' => [$tours[0]->id, $tours[1]->id]])
        ->assertRedirect();

    expect(Tour::count())->toBe(10);

    // Smoke-check all other admin index routes
    TripTheme::create(['title' => 'Culture', 'slug' => 'culture', 'is_active' => true]);
    Destination::create(['title' => 'Lhasa', 'slug' => 'lhasa', 'is_active' => true]);
    TourCollection::create(['group_type' => 'private', 'title' => 'Top 5', 'slug' => 'top-5', 'is_active' => true]);
    Testimonial::create(['type' => 'client_feedback', 'author_name' => 'Alex', 'quote' => 'Great!', 'is_active' => true]);
    HeroSlide::create(['title' => 'Hero 1', 'image' => 'img/hero1.webp', 'is_active' => true]);
    Enquiry::create(['full_name' => 'Sam', 'email' => 'sam@example.com', 'message' => 'Hello', 'status' => 'new']);
    Page::create(['slug' => 'about', 'title' => 'About Us', 'content' => 'Content', 'is_active' => true]);
    Partner::create(['name' => 'IATO', 'image' => 'partner/iato.jpg', 'is_active' => true]);
    NewsletterSubscriber::create(['email' => 'sub@example.com']);

    foreach ([
        'admin.themes.index',
        'admin.destinations.index',
        'admin.collections.index',
        'admin.testimonials.index',
        'admin.hero-slides.index',
        'admin.enquiries.index',
        'admin.pages.home',
        'admin.pages.index',
        'admin.partners.index',
        'admin.subscribers.index',
    ] as $routeName) {
        $this->actingAs($admin)->get(route($routeName, ['per_page' => 'all']))->assertOk();
    }

    $this->actingAs($admin)
        ->put(route('admin.pages.home.update'), [
            'sections' => [
                'find_tour' => ['title' => 'Find Your Tibet Trip', 'subtitle' => 'Search by region or days'],
                'why_choose_us' => [
                    'title' => 'Why Travel With Us',
                    'subtitle' => 'Local expertise',
                    'items' => [
                        ['title' => 'Direct Operator', 'content' => 'Zero middlemen.'],
                        ['title' => 'Tibetan Guides', 'content' => 'Fluent local guides.'],
                    ],
                ],
            ],
        ])
        ->assertRedirect(route('admin.pages.home'));

    $savedHome = json_decode((string) \App\Models\SiteSetting::where('key', 'home_sections')->value('value'), true);
    expect($savedHome['find_tour']['title'])->toBe('Find Your Tibet Trip');
    expect($savedHome['why_choose_us']['items'])->toHaveCount(2);
});
