<?php

use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

require __DIR__ . '/auth.php';


// -=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-==
// assets-front
// {{ asset('assets-front') }}/
// {{ asset('assets-frontend') }}/

// "img/
// "{{ asset('assets-frontend') }}/img/




Route::controller(HomeController::class)->name('frontend.')->prefix('frontend')->group(function () {
    // Route::get('/frontend', [HomeController::class, 'index']);
    // Route::get('/frontend/Service', [HomeController::class, 'Service']);
    // Route::get('/frontend/about', [HomeController::class, 'about']);
    // Route::get('/frontend/contact', [HomeController::class, 'contact']);    

    Route::get('/', 'index');
    Route::get('/service', 'Service')->name('service');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::name('admin.')->prefix('admin')->group(function () {
    // return view('backend.master');
    // Route::view('/', 'admin.index')->name('index');
    // Route::view('/', 'backend.master')->name('index');
    Route::view('/', 'backend.index')->name('index');
});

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