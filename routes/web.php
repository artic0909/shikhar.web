<?php

use App\Http\Controllers\frontend\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('home');
Route::get('/about', [IndexController::class, 'about'])->name('about');
Route::get('/our-story', [IndexController::class, 'ourStory'])->name('about.our-story');
Route::get('/why-travel-with-us', [IndexController::class, 'whyTravelWithUs'])->name('about.why-travel-with-us');
Route::get('/tibet-permit-guide', [IndexController::class, 'tibetPermitGuide'])->name('about.tibet-permit-guide');
Route::get('/altitude-and-safety', [IndexController::class, 'altitudeSafety'])->name('about.altitude-safety');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
