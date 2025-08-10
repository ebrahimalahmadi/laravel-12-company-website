<?php

use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// require __DIR__ . '/auth.php';

Route::controller(HomeController::class)->name('frontend.')->prefix('frontend')->group(function () {

    Route::get('/', 'index');
    Route::get('/service', 'Service')->name('service');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

// // ---=-=-=-=-=-=-=-=-=-=-=-=-=-=-==
// Route::name('admin.')->prefix('admin')->group(function () {
//     Route::middleware(['admin.auth'])->group(function () {
//         Route::view('/', 'backend.index')->name('index');
//     });

//     require __DIR__ . '/adminAuth.php';
// });
// // ---=-=-=-=-=-=-=-=-=-=-=-=-=-=-==


// ---=-=-=-=-=-=-=-=-=-=-=-=-=-=-==
Route::name('admin.')->prefix(LaravelLocalization::setLocale() . '/admin')->middleware(['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'])->group(function () {
    Route::middleware(['admin.auth'])->group(function () {
        Route::view('/', 'backend.index')->name('index');
    });

    require __DIR__ . '/adminAuth.php';
});
// ---=-=-=-=-=-=-=-=-=-=-=-=-=-=-==

// php artisan make:Controller frontend/HomeController
// php artisan make:Model frontend/Service --all
// php artisan make:Model Service --all

// -=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
// -=-=
// -=-= | "js/
// -=-= | "{{ asset('assets-frontend') }}/js/
// -=-= | "{{ asset('assets-backend') }}/js/
// -=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=


// -=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
// -=-=
// -=-= | "./assets/
// -=-= | "{{ asset('assets-backend') }}/./assets/
// -=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=



// -=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
// -=-=  Install & configure mcamara localization  I Using version 2.3 for mcamara laravel-localization
// -=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
// {{ __('keywords.welcome') }}

// 