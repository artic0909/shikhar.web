<?php

use App\Http\Controllers\frontend\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('home');
Route::get('/about', [IndexController::class, 'about'])->name('about');
Route::get('/our-story', [IndexController::class, 'ourStory'])->name('about.our-story');
Route::get('/why-travel-with-us', [IndexController::class, 'whyTravelWithUs'])->name('about.why-travel-with-us');
Route::get('/tibet-permit-guide', [IndexController::class, 'tibetPermitGuide'])->name('about.tibet-permit-guide');
Route::get('/altitude-and-safety', [IndexController::class, 'altitudeSafety'])->name('about.altitude-safety');

Route::get('/trip-themes', [IndexController::class, 'themes'])->name('themes.index');
Route::get('/trip-themes/{slug}', [IndexController::class, 'themeDetail'])->name('themes.show');
Route::get('/destinations', [IndexController::class, 'destinations'])->name('destinations.index');
Route::get('/tibet-tours', [IndexController::class, 'tours'])->name('tours.index');
Route::get('/trekking', [IndexController::class, 'tours'])->defaults('category', 'trekking')->name('tours.trekking');
Route::get('/kailash-yatra', [IndexController::class, 'tours'])->defaults('category', 'kailash')->name('tours.kailash');
Route::get('/special-tours', [IndexController::class, 'tours'])->defaults('category', 'special')->name('tours.special');
Route::get('/overland', [IndexController::class, 'tours'])->defaults('category', 'overland')->name('tours.overland');
Route::get('/tours/{slug}', [IndexController::class, 'showTour'])->name('tours.show');

Route::get('/private-tours/{slug?}', [IndexController::class, 'privateTours'])->name('private-tours.show');
Route::get('/group-tours/{slug?}', [IndexController::class, 'groupTours'])->name('group-tours.show');
Route::get('/testimonials/{type?}', [IndexController::class, 'testimonials'])->name('testimonials.show');

Route::get('/brochures', [IndexController::class, 'brochures'])->name('brochures.index');
Route::get('/contact', [IndexController::class, 'contact'])->name('contact');
Route::post('/enquiry', [IndexController::class, 'submitEnquiry'])->name('enquiry.store');
Route::post('/newsletter', [IndexController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
