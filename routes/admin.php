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




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ---=-=-=-=-=-=-=-=-=-=-=-=-=-=-== Back-End Routing
Route::name('admin.')->prefix(LaravelLocalization::setLocale() . '/admin')->middleware(['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'])->group(function () {
    Route::middleware(['admin.auth'])->group(function () {

        Route::view('/', 'backend.index')->name('index');

        // //  =================================== SERVICES module
        Route::controller(ServiceController::class)->group(function () {

            Route::group(['as' => 'services.'], function () {
                // =================================== SERVICES
                Route::get('services', 'index')->name('index');
                Route::get('services/create', 'create')->name('create');
                Route::post('services', 'store')->name('store');
                Route::get('services/{service}', 'show')->name('show');
                Route::get('services/{service}/edit', 'edit')->name('edit');
                Route::put('services/{service}', 'update')->name('update');
                Route::delete('services/{service}', 'destroy')->name('destroy');
            });
        });


        // =================================== Feature module
        Route::controller(FeatureController::class)->group(function () {
            Route::group(['as' => 'features.'], function () {
                // =================================== FEATURES
                Route::get('features', 'index')->name('index');
                Route::get('features/create', 'create')->name('create');
                Route::post('features', 'store')->name('store');
                Route::get('features/{feature}', 'show')->name('show');
                Route::get('features/{feature}/edit', 'edit')->name('edit');
                Route::put('features/{feature}', 'update')->name('update');
                Route::delete('features/{feature}', 'destroy')->name('destroy');
            });
        });


        // =================================== MESSAGES module
        Route::controller(MessageController::class)->group(function () {
            Route::group(['as' => 'messages.'], function () {
                // =================================== MESSAGES (only: index, show, destroy)
                Route::get('messages', 'index')->name('index');
                Route::get('messages/{message}', 'show')->name('show');
                Route::delete('messages/{message}', 'destroy')->name('destroy');
            });
        });


        // =================================== Subscribers module
        Route::controller(SubscriberController::class)->group(function () {
            Route::group(['as' => 'subscribers.'], function () {
                // =================================== SUBSCRIBERS (only: index, destroy)
                Route::get('subscribers', 'index')->name('index');
                Route::delete('subscribers/{subscriber}', 'destroy')->name('destroy');
            });
        });

        // // =================================== Testmonials module
        Route::controller(TestmonialController::class)->group(function () {

            Route::group(['as' => 'testmonials.'], function () {
                // =================================== TESTIMONIALS
                Route::get('testmonials', 'index')->name('index');
                Route::get('testmonials/create', 'create')->name('create');
                Route::post('testmonials', 'store')->name('store');
                Route::get('testmonials/{testmonial}', 'show')->name('show');
                Route::get('testmonials/{testmonial}/edit', 'edit')->name('edit');
                Route::put('testmonials/{testmonial}', 'update')->name('update');
                Route::delete('testmonials/{testmonial}', 'destroy')->name('destroy');
            });
        });


        // // // =================================== Team Members module
        Route::controller(MemberController::class)->group(function () {
            Route::group(['as' => 'members.'], function () {
                // =================================== TEAM MEMBERS
                Route::get('members', 'index')->name('index');
                Route::get('members/create', 'create')->name('create');
                Route::post('members', 'store')->name('store');
                Route::get('members/{member}', 'show')->name('show');
                Route::get('members/{member}/edit', 'edit')->name('edit');
                Route::put('members/{member}', 'update')->name('update');
                Route::delete('members/{member}', 'destroy')->name('destroy');
            });
        });


        // // // =================================== Settings module
        Route::controller(SettingController::class)->group(function () {

            Route::group(['as' => 'settings.'], function () {
                // =================================== SETTINGS (only: index, update)
                Route::get('settings', 'index')->name('index');
                Route::put('settings/{setting}', 'update')->name('update');
            });
        });

        // // // =================================== Companies module
        Route::controller(CompanyController::class)->group(function () {
            Route::group(['as' => 'companies.'], function () {
                // =================================== COMPANIES
                Route::get('companies', 'index')->name('index');
                Route::get('companies/create', 'create')->name('create');
                Route::post('companies', 'store')->name('store');
                Route::get('companies/{company}', 'show')->name('show');
                Route::get('companies/{company}/edit', 'edit')->name('edit');
                Route::put('companies/{company}', 'update')->name('update');
                Route::delete('companies/{company}', 'destroy')->name('destroy');
            });
        });
    });


    require __DIR__ . '/adminAuth.php';
});
// ---=-=-=-=-=-=-=-=-=-=-=-=-=-=-==
