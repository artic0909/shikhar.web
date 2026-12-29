<?php

use App\Models\Destination;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\TripTheme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

uses(RefreshDatabase::class);

test('admin can upload multiple gallery images for tours, destinations, themes, and testimonials', function () {
    $admin = User::factory()->create();
    $createdFiles = [];

    try {
        $response = $this->actingAs($admin)->post(route('admin.tours.store'), [
            'title' => 'Multi Gallery Tour',
            'tour_type' => 'both',
            'is_active' => '1',
            'gallery_files' => [
                UploadedFile::fake()->image('slide1.jpg', 400, 300),
                UploadedFile::fake()->image('slide2.png', 400, 300),
            ],
        ]);

        $response->assertRedirect(route('admin.tours.index'));
        $tour = Tour::where('title', 'Multi Gallery Tour')->firstOrFail();
        expect($tour->gallery_images)->toHaveCount(2);
        expect($tour->image)->toBe($tour->gallery_images[0]);
        $createdFiles = array_merge($createdFiles, $tour->gallery_images);

        $destResponse = $this->actingAs($admin)->post(route('admin.destinations.store'), [
            'title' => 'Lhasa Valley',
            'is_active' => '1',
            'gallery_files' => [
                UploadedFile::fake()->image('dest1.jpg', 300, 200),
                UploadedFile::fake()->image('dest2.jpg', 300, 200),
            ],
        ]);

        $destResponse->assertRedirect(route('admin.destinations.index'));
        $dest = Destination::where('title', 'Lhasa Valley')->firstOrFail();
        expect($dest->gallery_images)->toHaveCount(2);
        $createdFiles = array_merge($createdFiles, $dest->gallery_images);

        $themeResponse = $this->actingAs($admin)->post(route('admin.themes.store'), [
            'title' => 'Scenic Overland',
            'is_active' => '1',
            'gallery_files' => [
                UploadedFile::fake()->image('theme1.jpg', 300, 200),
            ],
        ]);

        $themeResponse->assertRedirect(route('admin.themes.index'));
        $theme = TripTheme::where('title', 'Scenic Overland')->firstOrFail();
        expect($theme->gallery_images)->toHaveCount(1);
        $createdFiles = array_merge($createdFiles, $theme->gallery_images);

        $testiResponse = $this->actingAs($admin)->post(route('admin.testimonials.store'), [
            'type' => 'travel_story',
            'author_name' => 'Elena Rostova',
            'title' => 'Everest Sunrise',
            'quote' => 'Unforgettable Tibet journey with safe acclimatisation.',
            'rating' => 5,
            'is_active' => '1',
            'gallery_files' => [
                UploadedFile::fake()->image('story1.jpg', 300, 200),
                UploadedFile::fake()->image('story2.jpg', 300, 200),
            ],
        ]);

        $testiResponse->assertRedirect(route('admin.testimonials.index', ['type' => 'travel_story']));
        $testimonial = Testimonial::where('author_name', 'Elena Rostova')->firstOrFail();
        expect($testimonial->gallery_images)->toHaveCount(2);
        $createdFiles = array_merge($createdFiles, $testimonial->gallery_images);

        $this->actingAs($admin)
            ->get(route('admin.testimonials.create', ['type' => 'video_feedback']))
            ->assertOk()
            ->assertSee('Create Video Feedback');

        $this->actingAs($admin)
            ->get(route('admin.testimonials.index', ['type' => 'travel_story', 'search' => 'Elena']))
            ->assertOk()
            ->assertSee('Elena Rostova')
            ->assertSee('Everest Sunrise');
    } finally {
        foreach ($createdFiles as $relPath) {
            $fullPath = public_path($relPath);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
});
