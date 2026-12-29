<?php

use App\Models\Destination;
use App\Models\Tour;
use App\Models\TripTheme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('unauthenticated users are redirected to admin login', function () {
    $this->get('/admin/dashboard')
        ->assertRedirect('/admin/login');
});

test('admin login screen can be rendered', function () {
    $this->get('/admin/login')
        ->assertStatus(200)
        ->assertSee('Sign in to Dashboard');
});

test('admin can log in and access all admin crud pages', function () {
    $admin = User::factory()->create([
        'name' => 'Admin',
        'email' => 'admin@mail.com',
        'password' => Hash::make('12345678'),
    ]);

    $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
        ->post('/admin/login', [
            'email' => 'admin@mail.com',
            'password' => '12345678',
        ])
        ->assertRedirect('/admin/dashboard');

    $this->assertAuthenticatedAs($admin);

    foreach ([
        '/admin/dashboard',
        '/admin/tours',
        '/admin/tours/create',
        '/admin/themes',
        '/admin/themes/create',
        '/admin/destinations',
        '/admin/destinations/create',
        '/admin/collections',
        '/admin/collections/create',
        '/admin/testimonials',
        '/admin/testimonials/create',
        '/admin/hero-slides',
        '/admin/hero-slides/create',
        '/admin/pages',
        '/admin/enquiries',
        '/admin/partners',
        '/admin/settings',
    ] as $url) {
        $this->get($url)->assertStatus(200);
    }

    $theme = TripTheme::create(['title' => 'Test Theme', 'slug' => 'test-theme']);
    $dest = Destination::create(['title' => 'Lhasa', 'slug' => 'lhasa']);

    $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
        ->post('/admin/tours', [
            'trip_theme_id' => $theme->id,
            'code' => 'T-999',
            'title' => 'Test Tibet Tour',
            'tour_type' => 'both',
            'is_active' => 1,
            'destinations' => [$dest->id],
            'itineraries' => [
                ['day_title' => 'Day 1: Arrival', 'description' => 'Arrive in Lhasa', 'accommodation' => 'Lhasa', 'meals' => 'None'],
            ],
        ])
        ->assertRedirect('/admin/tours');

    $tour = Tour::where('code', 'T-999')->firstOrFail();
    expect($tour->tripTheme->id)->toBe($theme->id);
    expect($tour->destinations->pluck('id')->all())->toContain($dest->id);
    expect($tour->itineraries)->toHaveCount(1);

    $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
        ->post('/admin/logout')
        ->assertRedirect('/admin/login');

    $this->assertGuest();
});

test('admin can update email and password from settings', function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
    $admin = User::where('email', 'admin@mail.com')->firstOrFail();

    $this->actingAs($admin)
        ->put(route('admin.settings.account'), [
            'name' => 'Super Admin',
            'email' => 'newadmin@mail.com',
            'current_password' => '12345678',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])
        ->assertRedirect(route('admin.settings'));

    $admin->refresh();
    expect($admin->name)->toBe('Super Admin');
    expect($admin->email)->toBe('newadmin@mail.com');
    expect(\Illuminate\Support\Facades\Hash::check('newpass123', $admin->password))->toBeTrue();
});
