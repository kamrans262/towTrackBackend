<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AlertController;
use App\Http\Controllers\Admin\PayoutController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\LookupController;
use App\Http\Controllers\Admin\NewsLetterController;
use App\Http\Controllers\Admin\DisputeTowContentController;
use App\Http\Controllers\Admin\TowingPatternController;

Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    Route::middleware('IsAdmin')->group(function () {

        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('profile', [AdminController::class, 'profile'])->name('profile');
        Route::post('profile/update', [AdminController::class, 'profileUpdate'])->name('profile.update');
        Route::get('revenue/analytics', [AdminController::class, 'getRevenueData'])->name('analytics.index');

         // Dashboard
        // Users
        Route::get('/users/data', [UserController::class, 'getUsers'])->name('users.data');
        Route::resource('users', UserController::class)->names('users');

        // Alerts
        Route::get('/alerts/data', [AlertController::class, 'getAlerts'])->name('alerts.data');
        Route::resource('alerts', AlertController::class)->names('alerts');
        Route::post('/alerts/toggle-verified', [AlertController::class, 'toggleVerified'])
        ->name('alerts.toggleVerified');

        // Payouts
        Route::get('payouts/{id}/approve', [PayoutController::class, 'approve'])->name('payouts.approve');
        Route::get('payouts/{id}/deny', [PayoutController::class, 'deny'])->name('payouts.deny');
        Route::resource('payouts', PayoutController::class)->names('payouts');

        // Vehicles
        Route::resource('vehicles', VehicleController::class)->names('vehicles');
        Route::resource('logs', LogController::class)->names('logs');

        // Settings
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::resource('lookups', LookupController::class);

        // Towing pattern city zones
        Route::get('towing-patterns', [TowingPatternController::class, 'index'])->name('towing-patterns.index');
        Route::post('towing-patterns', [TowingPatternController::class, 'update'])->name('towing-patterns.update');

        // Dispute a Tow content and scoring configuration
        Route::get('dispute-tow', [DisputeTowContentController::class, 'index'])->name('dispute-tow.index');
        Route::post('dispute-tow', [DisputeTowContentController::class, 'update'])->name('dispute-tow.update');

        Route::get('newsletters', [NewsLetterController::class,'index'])->name('newsletter.index');
        Route::delete('newsletters/{id}', [NewsLetterController::class,'destroy'])->name('newsletter.destroy');

     });

});
