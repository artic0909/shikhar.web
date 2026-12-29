<?php

use App\Models\Destination;
use App\Models\Page;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('about page renders dynamic cms pages, why choose us items, contact settings, and top regions', function () {
    Page::create([
        'slug' => 'our-story',
        'title' => 'Our Story',
        'subtitle' => 'Local Lhasa Roots',
        'content' => '<p>Dynamic Our Story Content</p>',
        'is_active' => true,
    ]);

    Destination::create([
        'title' => 'Lhasa & Potala',
        'slug' => 'lhasa-potala',
        'is_active' => true,
    ]);

    SiteSetting::updateOrCreate(['key' => 'contact_email'], ['value' => 'desk@tibettest.com']);
    SiteSetting::updateOrCreate(['key' => 'home_sections'], ['value' => json_encode([
        'why_choose_us' => [
            'title' => 'Why Choose Us',
            'subtitle' => 'Local Experts',
            'items' => [
                ['title' => 'Direct Lhasa Team', 'content' => 'Zero middlemen'],
            ],
        ],
    ])]);

    $this->get(route('about'))
        ->assertOk()
        ->assertSee('Dynamic Our Story Content')
        ->assertSee('Direct Lhasa Team')
        ->assertSee('Lhasa &amp; Potala', false)
        ->assertSee('desk@tibettest.com');

    $this->get(route('about.our-story'))->assertOk()->assertSee('Dynamic Our Story Content');
});
