<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/home-new', fn () => view('home-new', ['page' => config('home_new')]))->name('home-new');
Route::get('/sitemap.xml', fn () => response()->view('sitemap')->header('Content-Type', 'application/xml'))->name('sitemap');
Route::get('/{service}', ServiceController::class)->whereIn('service', array_keys(config('service_pages')))->name('service');
Route::get('/bali-activities/{package}', PackageController::class)->whereIn('package', array_column(config('package_pages'), 'slug'))->name('package');

Route::middleware('throttle:20,1')->group(function () {
    Route::post('/booking', [InquiryController::class, 'booking'])->name('booking.store');
    Route::post('/custom-tour', [InquiryController::class, 'customTour'])->name('custom-tour.store');
    Route::post('/trip-enquiry', [InquiryController::class, 'tripEnquiry'])->name('trip-enquiry.store');
});

Route::post('/visit', VisitController::class)->middleware('throttle:60,1,visit')->name('visit.store');
