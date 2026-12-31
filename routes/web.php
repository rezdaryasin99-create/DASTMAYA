<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AreaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Agent;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\WebsiteRequestController;
use Illuminate\Support\Facades\Route;

// Pages for everyone
Route::get('/', HomeController::class)->name('home');
Route::resource('properties', PropertyController::class)->only(['index', 'show']);
Route::get('/about', AboutController::class)->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/photo-credits', 'photo-credits')->name('photo-credits');

Route::get('/tell-us', [WebsiteRequestController::class, 'create'])->name('website-requests.create');
Route::post('/tell-us', [WebsiteRequestController::class, 'store'])
    ->middleware('throttle:5,1,tell-us')
    ->name('website-requests.store');
Route::get('/tell-us/saved', [WebsiteRequestController::class, 'saved'])->name('website-requests.saved');

Route::get('/language/{language}', LanguageController::class)
    ->whereIn('language', array_keys(config('dastmaya.languages')))
    ->name('language');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1,login')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

// Pages for the office: agents and admins
Route::middleware(['auth', 'role:agent,admin'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {
        Route::resource('owners', Agent\OwnerController::class)->except('destroy');

        Route::resource('properties', Agent\PropertyController::class)->except('show');
        Route::patch('/properties/{property}/status', Agent\PropertyStatusController::class)
            ->name('properties.status');
        Route::delete('/property-images/{propertyImage}', [Agent\PropertyImageController::class, 'destroy'])
            ->name('property-images.destroy');
        Route::patch('/properties/{property}/check', Agent\PropertyCheckController::class)
            ->name('properties.check');

        Route::resource('buyer-requests', Agent\BuyerRequestController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy'])
            ->parameters(['buyer-requests' => 'buyerRequest']);
        Route::get('/properties/{property}/matches', Agent\PropertyMatchController::class)
            ->name('properties.matches');
        Route::patch('/buyer-requests/{buyerRequest}/told/{property}', Agent\BuyerToldController::class)
            ->name('buyer-requests.told');
    });

// Pages for the admin only
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::resource('areas', AreaController::class)->only(['index', 'store', 'destroy']);
    });
