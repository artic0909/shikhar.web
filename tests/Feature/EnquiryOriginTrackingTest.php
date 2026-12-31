<?php

use App\Models\Enquiry;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('book now pre-selects tour on contact page and tracks origin separately in admin enquiries', function () {
    $admin = User::factory()->create();

    $tour = Tour::create([
        'code' => 'CY-001',
        'slug' => 'lhasa-easy-cycling',
        'title' => '3 Days Lhasa Easy Valley & Monastery Cycling',
        'short_title' => 'Lhasa Easy Cycling',
        'tour_type' => 'both',
        'is_active' => true,
    ]);

    $this->get(route('contact', [
        'tour' => $tour->slug,
        'source' => 'trip_theme',
        'origin' => 'Trip Theme: Cycling Trips',
    ]))
        ->assertOk()
        ->assertSee('Trip Theme: Cycling Trips')
        ->assertSee('CY-001')
        ->assertSee('selected', false);

    $this->post(route('enquiry.store'), [
        'full_name' => 'Rohan Sen',
        'email' => 'rohan@example.com',
        'phone' => '+91 9800000001',
        'tour_code' => $tour->slug,
        'source' => 'trip_theme',
        'origin_detail' => 'Trip Theme: Cycling Trips',
        'message' => 'Please share cycling tour availability for October.',
    ])->assertRedirect();

    $enq = Enquiry::where('email', 'rohan@example.com')->firstOrFail();
    expect($enq->tour_id)->toBe($tour->id);
    expect($enq->source)->toBe('trip_theme');
    expect($enq->origin_detail)->toBe('Trip Theme: Cycling Trips');

    Enquiry::create([
        'source' => 'destination',
        'origin_detail' => 'Destination: Lhasa',
        'full_name' => 'Maria Gomez',
        'email' => 'maria@example.com',
        'message' => 'Lhasa itinerary enquiry',
        'status' => 'new',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.enquiries.index', ['source' => 'trip_theme']))
        ->assertOk()
        ->assertSee('Rohan Sen')
        ->assertSee('Trip Theme: Cycling Trips')
        ->assertSee('CY-001')
        ->assertDontSee('Maria Gomez');

    $this->actingAs($admin)
        ->get(route('admin.enquiries.index', ['source' => 'destination']))
        ->assertOk()
        ->assertSee('Maria Gomez')
        ->assertSee('Destination: Lhasa')
        ->assertDontSee('Rohan Sen');

    // Full Search -> Tour Detail -> Contact -> Admin Tour Search tracking
    $this->get(route('tours.show', ['slug' => $tour->slug, 'theme' => 'cycling-trips', 'destination' => 'lhasa', 'days' => '1-4', 'month' => '6']))
        ->assertOk()
        ->assertSee('source=search', false);

    $this->get(route('contact', [
        'tour' => $tour->slug,
        'source' => 'search',
        'origin' => 'Search (Theme: Cycling Trips | Destination: Lhasa | Days: 1-4 | Month: June)',
        'month' => '6',
    ]))
        ->assertOk()
        ->assertSee('value="June"', false);

    $this->post(route('enquiry.store'), [
        'full_name' => 'Kiran Das',
        'email' => 'kiran@example.com',
        'tour_code' => $tour->slug,
        'source' => 'search',
        'origin_detail' => 'Search (Theme: Cycling Trips | Destination: Lhasa | Days: 1-4 | Month: June)',
        'travel_dates' => 'June',
        'group_size' => '3 Travelers',
        'message' => 'Booking from search results.',
    ])->assertRedirect();

    $searchEnq = Enquiry::where('email', 'kiran@example.com')->firstOrFail();
    expect($searchEnq->source)->toBe('search');
    expect($searchEnq->travel_dates)->toBe('June');
    expect($searchEnq->group_size)->toBe('3 Travelers');

    $this->actingAs($admin)
        ->get(route('admin.enquiries.index', ['source' => 'search']))
        ->assertOk()
        ->assertSee('Kiran Das')
        ->assertSee('Search (Theme: Cycling Trips | Destination: Lhasa | Days: 1-4 | Month: June)');
});
