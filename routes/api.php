<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\AlertController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\AlertVerificationController;
use App\Http\Controllers\Api\LookupController;
use App\Http\Controllers\Api\PayoutController;
use App\Http\Controllers\Api\TowingPatternController;
use App\Http\Controllers\Api\ParkingSpotController;
use App\Http\Controllers\Api\ParkingSignExplainerController;
use App\Http\Controllers\Api\DisputeTowContentController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'sendResetCode']);
Route::post('/verify-code', [AuthController::class, 'verifyCode']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/social/login', [AuthController::class, 'socialLogin']);
Route::post('/apple/login', [AuthController::class, 'appleLogin']);

Route::get('vehicles/list', [VehicleController::class, 'allList']);
Route::post('/location', [DashboardController::class, 'store']);

Route::get('/lookups', [LookupController::class, 'index']);
Route::get('/dispute-tow/config', [DisputeTowContentController::class, 'show']);

Route::get('/phase2/demo-data', function () {
    if (!config('services.phase2_demo_data_enabled')) {
        return response()->json([
            'status' => false,
            'message' => 'Demo data is disabled.',
        ], 404);
    }

    $demoPath = base_path('phase2_demo_data.json');
    $demoData = is_file($demoPath)
        ? json_decode(file_get_contents($demoPath), true)
        : null;

    if (!is_array($demoData)) {
        return response()->json([
            'status' => false,
            'message' => 'Demo data could not be loaded.',
        ], 500);
    }

    return response()->json([
        'status' => true,
        'demo_only' => true,
        'data' => $demoData,
    ]);
});

// Enhancement #1: Towing Patterns (public access)
Route::prefix('towing-patterns')->group(function () {
    Route::get('/', [TowingPatternController::class, 'index']);
    Route::get('/stats', [TowingPatternController::class, 'stats']);
    Route::get('/{zipCode}', [TowingPatternController::class, 'show']);
});

// Updates are restricted to active administrators authenticated with Sanctum.
Route::post('/towing-patterns/bulk-update', [TowingPatternController::class, 'bulkUpdate'])
    ->middleware(['auth:sanctum', 'ApiAdmin']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/toggle-notification', [AuthController::class, 'toggleNotification']);

    Route::post('/profile/update', [AuthController::class, 'updateProfile']);
    Route::post('/delete/profile', [AuthController::class, 'deleteProfile']);

    Route::get('/get/analytics', [DashboardController::class, 'getAnalytics']);
    Route::get('/methods', [DashboardController::class, 'methods']);
    Route::get('/payment', [DashboardController::class, 'getPayments']);

    Route::prefix('vehicles')->group(function () {
        Route::get('/list', [VehicleController::class, 'index']);
        Route::post('/store', [VehicleController::class, 'store']);
        Route::post('/update/{id}', [VehicleController::class, 'update']);
        Route::get('/show/{id}', [VehicleController::class, 'show']);
        Route::delete('/delete/{id}', [VehicleController::class, 'destroy']);
    });

    Route::prefix('tow-reports')->group(function () {
        Route::post('/store', [AlertController::class, 'store']);
        Route::get('/all/list', [AlertController::class, 'list']);
        Route::get('/all/list/map', [AlertController::class, 'mapList']);
        Route::get('/my/list', [AlertController::class, 'myAlerts']);
        Route::get('/my/verified/list', [AlertController::class, 'myVerifiedAlerts']);

        Route::post('update/{id}', [AlertController::class, 'update']);
        Route::delete('delete/{id}', [AlertController::class, 'destroy']);
    });

    Route::prefix('varifications')->group(function () {
        Route::post('/submit', [AlertVerificationController::class, 'verify']);
    });

    Route::prefix('payouts')->group(function () {
        Route::get('/list', [PayoutController::class, 'index']);
        Route::post('/submit', [PayoutController::class, 'store']);
    });

    // Enhancement #2: Parking Spots (Interactive Street-Level Parking Notes)
    Route::prefix('parking-spots')->group(function () {
        Route::post('/store', [ParkingSpotController::class, 'store']);
        Route::get('/my-favorites', [ParkingSpotController::class, 'myFavorites']);
        Route::get('/public-nearby', [ParkingSpotController::class, 'publicNearby']);
        Route::get('/public', [ParkingSpotController::class, 'publicSpots']);
        Route::get('/{id}', [ParkingSpotController::class, 'show']);
        Route::get('/{id}/private', [ParkingSpotController::class, 'showPrivate']);
        Route::put('/{id}/update', [ParkingSpotController::class, 'update']);
        Route::post('/{id}/update', [ParkingSpotController::class, 'update']); // Alternative POST method
        Route::delete('/{id}', [ParkingSpotController::class, 'destroy']);
        Route::post('/{id}/toggle-visibility', [ParkingSpotController::class, 'toggleVisibility']);
    });

    // Enhancement #3: AI Parking Sign Explainer
    Route::prefix('parking-signs')->group(function () {
        Route::post('/explain', [ParkingSignExplainerController::class, 'explain']);
        Route::post('/check', [ParkingSignExplainerController::class, 'check']);
        Route::post('/feedback', [ParkingSignExplainerController::class, 'feedback']);
        Route::get('/history', [ParkingSignExplainerController::class, 'history']);
        Route::delete('/history/{id}', [ParkingSignExplainerController::class, 'deleteHistory']);
    });
});