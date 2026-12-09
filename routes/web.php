<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website routes
|--------------------------------------------------------------------------
|
| These routes power the frontend-only initial build. Page content is
| currently supplied from config files; the same named routes can be kept
| when database-backed content and a CMS are introduced later.
|
*/

Route::get('/', [PageController::class, 'home'])->name('home');

Route::prefix('about')->name('about.')->group(function () {
    Route::get('town-profile', [PageController::class, 'townProfile'])->name('town-profile');
    Route::get('history', [PageController::class, 'history'])->name('history');
    Route::get('mission-vision', [PageController::class, 'missionVision'])->name('mission-vision');
    Route::get('attractions', [PageController::class, 'attractions'])->name('attractions');
    Route::get('news-events', [PageController::class, 'newsEvents'])->name('news-events');
});

Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::get('/news/{slug}', [PageController::class, 'showNews'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('news.show');

Route::get('/announcements/{slug}', [PageController::class, 'showAnnouncement'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('announcements.show');

Route::get('/events/{slug}', [PageController::class, 'showEvent'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('events.show');
