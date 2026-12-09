<?php

use App\Http\Controllers\LlmsController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');
Route::get('/llms.txt', [LlmsController::class, 'index'])->name('llms');
Route::get('/ads.txt', fn () => response('google.com, pub-6622968716122106, DIRECT, f08c47fec0942fa0', 200)
    ->header('Content-Type', 'text/plain; charset=utf-8')
    ->header('Cache-Control', 'public, max-age=3600'))
    ->name('ads.txt');
