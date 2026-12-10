<?php

use App\Http\Controllers\Public\AnnouncementController;
use App\Http\Controllers\Public\EventController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

Route::get('/news', [AnnouncementController::class, 'index'])->name('news.index');
Route::get('/news/{announcement}', [AnnouncementController::class, 'show'])->name('news.show');

// Catch-all for block-built pages: keep it last so real routes win.
Route::get('/{page}', PageController::class)->name('pages.show');
