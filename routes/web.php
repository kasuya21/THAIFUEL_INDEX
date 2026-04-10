<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Dashboard');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
});

Route::get('/privacy', function () {
    return Inertia::render('PrivacyPolicy');
});

Route::get('/terms', function () {
    return Inertia::render('TermsOfUse');
});

Route::get('/api-docs', function () {
    return Inertia::render('ApiDoc');
});

Route::get('/charts', function () {
    return Inertia::render('Charts');
});

Route::get('/calculator', function () {
    return Inertia::render('Calculator');
});

Route::get('/share', function () {
    return Inertia::render('Share');
});

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,15');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');
