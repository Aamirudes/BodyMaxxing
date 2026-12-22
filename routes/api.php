<?php

use App\Http\Controllers\Api\AdminApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CronApiController;
use App\Http\Controllers\Api\FoodScanController;
use App\Http\Controllers\Api\MemberApiController;
use App\Http\Controllers\Api\OwnerApiController;
use Illuminate\Support\Facades\Route;

// Public Auth Routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthApiController::class, 'register']);
    Route::post('/login', [AuthApiController::class, 'login']);
    Route::post('/member-login', [AuthApiController::class, 'memberLogin']);
    Route::post('/validate-admin-code', [AuthApiController::class, 'validateAdminCode']);
    Route::post('/forgot-password/send-otp', [AuthApiController::class, 'sendOtp']);
    Route::post('/forgot-password/verify-otp', [AuthApiController::class, 'verifyOtp']);
    Route::post('/forgot-password/reset', [AuthApiController::class, 'resetPassword']);
    Route::get('/verify', [AuthApiController::class, 'verify'])->middleware('api.auth');
});

// Public Settings read (used by registration, renewal & updater check)
Route::get('/admin/settings', [AdminApiController::class, 'getSettings']);

// Cron Endpoint (protect with Authorization: Bearer <CRON_SECRET>)
Route::get('/cron/lock-owners', [CronApiController::class, 'lockOwners']);

// Admin Protected Routes
Route::prefix('admin')->middleware('api.auth:admin')->group(function () {
    Route::get('/pending', [AdminApiController::class, 'pending']);
    Route::post('/approve', [AdminApiController::class, 'approve']);
    Route::get('/profiles', [AdminApiController::class, 'profiles']);
    Route::patch('/profiles', [AdminApiController::class, 'toggleLock']);
    Route::delete('/profiles', [AdminApiController::class, 'deleteProfile']);
    Route::post('/renewals', [AdminApiController::class, 'handleRenewal']);
    Route::get('/codes', [AdminApiController::class, 'listCodes']);
    Route::post('/codes', [AdminApiController::class, 'createCode']);
    Route::post('/settings', [AdminApiController::class, 'updateSettings']);
});

// Owner Protected Routes (profile & renew stay accessible when locked)
Route::prefix('owner')->middleware('api.auth:owner')->group(function () {
    Route::get('/profile', [OwnerApiController::class, 'profile']);
    Route::patch('/profile', [OwnerApiController::class, 'updateProfile']);
    Route::post('/renew', [OwnerApiController::class, 'renew']);

    Route::middleware('api.auth:owner,unlocked')->group(function () {
        Route::get('/analytics', [OwnerApiController::class, 'analytics']);
        Route::get('/members', [OwnerApiController::class, 'listMembers']);
        Route::post('/members', [OwnerApiController::class, 'createMember']);
        Route::post('/members/extend', [OwnerApiController::class, 'extendMember']);
        Route::post('/members/pt', [OwnerApiController::class, 'ptAction']);
        Route::get('/members/attendance-count', [OwnerApiController::class, 'attendanceCount']);
        Route::get('/members/{id}', [OwnerApiController::class, 'showMember']);
        Route::get('/products', [OwnerApiController::class, 'listProducts']);
        Route::post('/products', [OwnerApiController::class, 'createProduct']);
        Route::put('/products/{id}', [OwnerApiController::class, 'updateProduct']);
        Route::delete('/products/{id}', [OwnerApiController::class, 'deleteProduct']);
    });
});

// AI Food Plate Scanner (requires logged-in Bearer token so API quota stays protected)
Route::post('/scan-food', [FoodScanController::class, 'scan'])->middleware('api.auth');

// Member Protected Routes
Route::prefix('member')->middleware('api.auth:member')->group(function () {
    Route::get('/stats', [MemberApiController::class, 'stats']);
    Route::post('/checkin', [MemberApiController::class, 'checkin']);
    Route::get('/leaderboard', [MemberApiController::class, 'leaderboard']);
    Route::get('/live-status', [MemberApiController::class, 'liveStatus']);
    Route::get('/products', [MemberApiController::class, 'products']);
    Route::post('/prs', [MemberApiController::class, 'savePr']);
    Route::put('/settings', [MemberApiController::class, 'updateSettings']);
    Route::get('/tracker', [MemberApiController::class, 'getTracker']);
    Route::put('/tracker', [MemberApiController::class, 'saveTracker']);
});
