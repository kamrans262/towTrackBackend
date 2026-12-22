<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

// Front Controllers
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Front\AboutController;
use App\Http\Controllers\Front\AlertController;
use App\Http\Controllers\Front\LookupController;
use App\Http\Controllers\Front\PayoutController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\Front\PaymentController;
use App\Http\Controllers\Front\ProfileController;
use App\Http\Controllers\Front\ServiceController;
use App\Http\Controllers\Front\SettingController;
use App\Http\Controllers\Front\VehicleController;
use App\Http\Controllers\GooglePlayWebhookController;

// Other Controllers
use App\Http\Controllers\Front\PrivacyPolicyController;
use App\Http\Controllers\Front\AlertVerificationController;
use App\Http\Controllers\Front\EmailSubscriptionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Main application routes
|--------------------------------------------------------------------------
*/

// ==========================
// Public Routes
// ==========================
Route::get('/', [HomeController::class, 'index'])->name('index');

Route::get('/privacy-policy', [PrivacyPolicyController::class, 'index'])->name('privacy_policy');
Route::get('/terms-and-conditions', [PrivacyPolicyController::class, 'termsConditions'])->name('terms_and_conditions');

Route::post('/subscribe', [EmailSubscriptionController::class, 'store'])->name('subscribe.store');
Route::post('/unsubscribe', [EmailSubscriptionController::class, 'unsubscribe'])->name('subscribe.unsubscribe');

Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/about-us', [AboutController::class, 'index'])->name('about_us');
Route::get('/contact-us', [ContactController::class, 'index'])->name('contact_us');

Route::get('/landing', fn() => view('front.landing-guest1'))->name('landing');

Route::get('/user-register', fn() => view('front.auth.register'))->name('user.register');

Route::get('/thankyou', fn() => view('front.auth.thankyou'))->name('thankyou');

// ==========================
// Google OAuth Login
// ==========================
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// ==========================
// Admin Dashboard Routes
// ==========================
Route::middleware(['IsAdmin', 'auth'])->group(function () {
    Route::get('/home', fn() => view('front.home'))->name('home');
});
Route::get('/lookups', [LookupController::class, 'index'])->name('lookups');

// ==========================
// Authenticated User Routes
// ==========================
Route::middleware('auth')->group(function () {

    // ---------- Profile ----------
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::delete('/delete/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');
    Route::put('/profile/change-password', [ProfileController::class, 'updatePassword'])->name('profile.change-password.update');
    Route::post('/toggle-notification', [ProfileController::class, 'toggleNotification'])->name('notification.toggle');

    // ---------- Vehicles ----------
    Route::resource('vehicles', VehicleController::class);

    // ---------- Alerts ----------
    Route::prefix('alerts')->group(function () {
        Route::get('/', [AlertController::class, 'index'])->name('alerts.index');
        Route::get('/community-alerts', [AlertController::class, 'communityAlerts'])->name('alerts.community');
        Route::get('/verified', [AlertController::class, 'myVerifiedAlerts'])->name('alerts.verified');
        Route::get('/create', [AlertController::class, 'create'])->name('alerts.create');
        Route::post('/store', [AlertController::class, 'store'])->name('alerts.store');
        Route::get('/{id}/edit', [AlertController::class, 'edit'])->name('alerts.edit');
        Route::put('/{id}', [AlertController::class, 'update'])->name('alerts.update');
        Route::delete('/{id}', [AlertController::class, 'destroy'])->name('alerts.destroy');
        Route::get('/{id}', [AlertController::class, 'show'])->name('alerts.show');
    });

    // ---------- Verifications ----------
    Route::prefix('verifications')->group(function () {
        Route::post('/submit', [AlertVerificationController::class, 'verify'])->name('verifications.submit');
    });

    // ---------- Settings ----------
    Route::get('/settings', [SettingController::class, 'index'])->name('setting');

    // ---------- Payments ----------
    Route::get('/methods', [PaymentController::class, 'methods'])->name('dashboard.methods');
    Route::get('/payment', [PaymentController::class, 'getPayments'])->name('dashboard.payments');

    Route::prefix('payouts')->group(function () {
        Route::get('/', [PayoutController::class, 'index'])->name('payouts.index');
        Route::post('/submit', [PayoutController::class, 'store'])->name('payouts.store');
    });
});

// ==========================
// Utility Routes
// ==========================
Route::get('/update/level/alerts', function () {
    User::chunk(500, function ($users) {
        foreach ($users as $user) {
            if ($user) {
                $count = $user->verifiedAlerts()->count() ?? 0;

                if ($count >= 60) {
                    $user->verified_level = "Community Hero";
                } elseif ($count >= 30) {
                    $user->verified_level = "Community Guardian";
                } elseif ($count >= 15) {
                    $user->verified_level = "Community Advocate";
                } elseif ($count >= 10) {
                    $user->verified_level = "Community Helper";
                } elseif ($count >= 5) {
                    $user->verified_level = "Community Watcher";
                } elseif ($count >= 1) {
                    $user->verified_level = "New WHIZ";
                } else {
                    $user->verified_level = null;
                }

                $user->total_verified_count = $count;
                $user->save();
            }
        }
    });

    return "User alert levels updated successfully.";
});

// ==========================
// Google Play Webhook
// ==========================
Route::post('/googleplay/account-deletion', [GooglePlayWebhookController::class, 'handleAccountDeletion']);

// ==========================
// Include Auth and Admin Routes
// ==========================
require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
