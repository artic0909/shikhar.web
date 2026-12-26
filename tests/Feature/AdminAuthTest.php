<?php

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

test('admin can log in with seeded credentials and view dashboard pages', function () {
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

    $this->get('/admin/dashboard')->assertStatus(200)->assertSee('Dashboard');
    $this->get('/admin/tours')->assertStatus(200)->assertSee('Tour Packages');
    $this->get('/admin/themes')->assertStatus(200)->assertSee('Trip Themes');
    $this->get('/admin/enquiries')->assertStatus(200)->assertSee('Enquiries');
    $this->get('/admin/settings')->assertStatus(200)->assertSee('admin@mail.com');

    $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
        ->post('/admin/logout')
        ->assertRedirect('/admin/login');

    $this->assertGuest();
});
