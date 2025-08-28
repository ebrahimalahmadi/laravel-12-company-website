<?php

use App\Http\Controllers\backend\CompanyController;
use App\Http\Controllers\backend\FeatureController;
use App\Http\Controllers\backend\MemberController;
use App\Http\Controllers\backend\MessageController;
use App\Http\Controllers\backend\ServiceController;
use App\Http\Controllers\backend\SettingController;
use App\Http\Controllers\backend\SubscriberController;
use App\Http\Controllers\backend\TestmonialController;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Route::get('/', function () {
//     return view('welcome');
// });


// Route::group(['prefix' => 'frontend', 'as' => 'frontend.'], function () {
// Route::group(['as' => 'frontend.'], function () {
Route::group(['as' => 'frontend.'], function () {
    Route::controller(HomeController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/service', 'Service')->name('service');
        Route::get('/about', 'about')->name('about');
        Route::get('/contact', 'contact')->name('contact');

        // =================================== Subscribers PAGE
        Route::post('/subscriber/store', 'SubscriberStore')->name('subscriber.store');

        // =================================== CONTACT PAGE
        Route::post('/contact/store', 'contactStore')->name('contact.store');
    });
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__ . '/admin.php';

// require __DIR__ . '/auth.php';


// // frontend
// Route::group(['prefix' => 'frontend', 'as' => 'frontend.'], function () {
//     Route::controller(HomeController::class)->group(function () {
//         Route::get('/', 'index');
//         Route::get('/service', 'Service')->name('service');
//         Route::get('/about', 'about')->name('about');
//         Route::get('/contact', 'contact')->name('contact');

//         // =================================== Subscribers PAGE
//         Route::post('/subscriber/store', 'SubscriberStore')->name('subscriber.store');

//         // =================================== CONTACT PAGE
//         Route::post('/contact/store', 'contactStore')->name('contact.store');
//     });
// });

// ---=-=-=-=-=-=-=-=-=-=-=-=-=-=-==
// Route::name('admin.')->prefix(LaravelLocalization::setLocale() . '/admin')->middleware(['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'])->group(function () {
//     Route::middleware(['admin.auth'])->group(function () {
//         Route::view('/', 'backend.index')->name('index');

//         // =================================== SERVICES
//         Route::controller(ServiceController::class)->group(function () {
//             Route::resource('services', ServiceController::class);
//         });
//         // =================================== Feature module
//         Route::controller(FeatureController::class)->group(function () {
//             Route::resource('features', FeatureController::class);
//         });
//         // =================================== MESSAGES module
//         Route::controller(MessageController::class)->group(function () {
//             Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
//         });
//         // =================================== Subscribers module
//         Route::controller(SubscriberController::class)->group(function () {
//             Route::resource('subscribers', SubscriberController::class)->only(['index', 'destroy']);
//         });

//         // // =================================== Testmonials module
//         Route::controller(TestmonialController::class)->group(function () {
//             Route::resource('testmonials', TestmonialController::class);
//         });

//         // // // =================================== Team Members module
//         Route::controller(MemberController::class)->group(function () {
//             Route::resource('members', MemberController::class);
//         });

//         // // // =================================== Settings module
//         Route::controller(SettingController::class)->group(function () {
//             Route::resource('settings', SettingController::class)->only(['index', 'update']);
//         });

//         // // // =================================== Companies module
//         Route::controller(CompanyController::class)->group(function () {
//             Route::resource('companies', CompanyController::class);
//         });
//     });

//     require __DIR__ . '/adminAuth.php';
//     // require __DIR__ . '/admin.php';
// });
// ---=-=-=-=-=-=-=-=-=-=-=-=-=-=-==


// -=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
// -=-=
// -=-=
// -=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=
// php artisan make:component FrontEndCompaniesComponent
// git commit -m " Create And Display  FrontEnd Companies Component Section in Home Page "