<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CollectionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\TourController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::middleware('admin.auth')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/tours/bulk-destroy', [TourController::class, 'bulkDestroy'])->name('tours.bulk-destroy');
    Route::patch('/tours/{tour}/featured-section', [TourController::class, 'updateFeaturedSection'])->name('tours.featured-section');
    Route::resource('tours', TourController::class)->except(['show']);

    Route::post('/themes/bulk-destroy', [ThemeController::class, 'bulkDestroy'])->name('themes.bulk-destroy');
    Route::resource('themes', ThemeController::class)->except(['show']);

    Route::post('/destinations/bulk-destroy', [DestinationController::class, 'bulkDestroy'])->name('destinations.bulk-destroy');
    Route::resource('destinations', DestinationController::class)->except(['show']);

    Route::post('/collections/bulk-destroy', [CollectionController::class, 'bulkDestroy'])->name('collections.bulk-destroy');
    Route::resource('collections', CollectionController::class)->except(['show']);

    Route::post('/testimonials/bulk-destroy', [TestimonialController::class, 'bulkDestroy'])->name('testimonials.bulk-destroy');
    Route::resource('testimonials', TestimonialController::class)->except(['show']);

    Route::post('/hero-slides/bulk-destroy', [HeroSlideController::class, 'bulkDestroy'])->name('hero-slides.bulk-destroy');
    Route::resource('hero-slides', HeroSlideController::class)->except(['show']);

    Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
    Route::get('/pages/home', [PageController::class, 'editHome'])->name('pages.home');
    Route::put('/pages/home', [PageController::class, 'updateHome'])->name('pages.home.update');
    Route::post('/pages/bulk-destroy', [PageController::class, 'bulkDestroy'])->name('pages.bulk-destroy');
    Route::get('/pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
    Route::put('/pages/{page}', [PageController::class, 'update'])->name('pages.update');

    Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
    Route::post('/enquiries/bulk-destroy', [EnquiryController::class, 'bulkDestroy'])->name('enquiries.bulk-destroy');
    Route::patch('/enquiries/{enquiry}/status', [EnquiryController::class, 'updateStatus'])->name('enquiries.status');
    Route::delete('/enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

    Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
    Route::post('/partners', [PartnerController::class, 'store'])->name('partners.store');
    Route::post('/partners/bulk-destroy', [PartnerController::class, 'bulkDestroy'])->name('partners.bulk-destroy');
    Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->name('partners.destroy');
    Route::get('/subscribers', [PartnerController::class, 'subscribers'])->name('subscribers.index');
    Route::post('/subscribers/bulk-destroy', [PartnerController::class, 'bulkDestroySubscribers'])->name('subscribers.bulk-destroy');
    Route::delete('/subscribers/{subscriber}', [PartnerController::class, 'destroySubscriber'])->name('subscribers.destroy');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::put('/settings/account', [SettingController::class, 'updateAccount'])->name('settings.account');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
