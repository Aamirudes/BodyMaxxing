<?php

use App\Http\Controllers\Api\FoodScanController;
use App\Http\Controllers\Web\AdminWebController;
use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\EcosystemController;
use App\Http\Controllers\Web\MemberWebController;
use App\Http\Controllers\Web\OwnerWebController;
use App\Http\Middleware\EnsureOwnerUnlocked;
use Illuminate\Support\Facades\Route;

// Public & Auth
Route::get('/', [AuthWebController::class, 'welcome'])->name('home');
Route::get('/login', [AuthWebController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthWebController::class, 'login'])->name('login.post');
Route::get('/admin/login', [AuthWebController::class, 'showAdminLogin'])->name('admin.login');
Route::get('/register', [AuthWebController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthWebController::class, 'register'])->name('register.post');
Route::post('/register/send-otp', [AuthWebController::class, 'sendRegistrationOtp'])->name('register.send-otp');
Route::post('/register/verify-otp', [AuthWebController::class, 'verifyRegistrationOtp'])->name('register.verify-otp');
Route::get('/member/login', [AuthWebController::class, 'showMemberLogin'])->name('member.login');
Route::post('/member/login', [AuthWebController::class, 'memberLogin'])->name('member.login.post');
Route::get('/member/signup', [AuthWebController::class, 'showMemberSignup'])->name('member.signup');
Route::post('/member/signup', [AuthWebController::class, 'memberSignup'])->name('member.signup.post');
Route::post('/member/signup/send-otp', [AuthWebController::class, 'sendMemberSignupOtp'])->name('member.signup.send-otp');
Route::post('/member/signup/verify-otp', [AuthWebController::class, 'verifyMemberSignupOtp'])->name('member.signup.verify-otp');

Route::get('/forgot-password', [AuthWebController::class, 'showForgotPassword'])->name('password.forgot');
Route::post('/forgot-password', [AuthWebController::class, 'sendOtp'])->name('password.send-otp');
Route::get('/verify-otp', [AuthWebController::class, 'showVerifyOtp'])->name('password.verify-otp');
Route::post('/verify-otp', [AuthWebController::class, 'verifyOtp'])->name('password.verify-otp.post');
Route::get('/reset-password', [AuthWebController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthWebController::class, 'resetPassword'])->name('password.reset.post');

Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');

// Admin Portal
Route::prefix('admin')->name('admin.')->middleware('web.role:admin')->group(function () {
    Route::get('/', [AdminWebController::class, 'dashboard'])->name('dashboard');
    Route::get('/pending', [AdminWebController::class, 'pending'])->name('pending');
    Route::get('/approved', [AdminWebController::class, 'approved'])->name('approved');
    Route::get('/locked', [AdminWebController::class, 'locked'])->name('locked');
    Route::get('/renewals', [AdminWebController::class, 'renewals'])->name('renewals');
    Route::post('/owners/{owner}/approve', [AdminWebController::class, 'approveOwner'])->name('owners.approve');
    Route::post('/owners/{owner}/toggle-lock', [AdminWebController::class, 'toggleLock'])->name('owners.toggle-lock');
    Route::delete('/owners/{owner}', [AdminWebController::class, 'deleteOwner'])->name('owners.delete');
    Route::post('/owners/{owner}/renewal', [AdminWebController::class, 'handleRenewal'])->name('owners.renewal');
    Route::get('/codes', [AdminWebController::class, 'codes'])->name('codes');
    Route::post('/codes', [AdminWebController::class, 'generateCode'])->name('codes.generate');
    Route::get('/exercises', [AdminWebController::class, 'exercises'])->name('exercises');
    Route::post('/exercises', [AdminWebController::class, 'storeExercise'])->name('exercises.store');
    Route::post('/exercises/{exercise}', [AdminWebController::class, 'updateExercise'])->name('exercises.update');
    Route::delete('/exercises/{exercise}', [AdminWebController::class, 'deleteExercise'])->name('exercises.delete');
    Route::get('/meals', [AdminWebController::class, 'meals'])->name('meals');
    Route::post('/meals', [AdminWebController::class, 'storeMeal'])->name('meals.store');
    Route::post('/meals/{meal}/toggle', [AdminWebController::class, 'toggleMeal'])->name('meals.toggle');
    Route::delete('/meals/{meal}', [AdminWebController::class, 'deleteMeal'])->name('meals.delete');
    Route::get('/settings', [AdminWebController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminWebController::class, 'updateSettings'])->name('settings.update');
    Route::get('/ecosystem', [EcosystemController::class, 'adminEcosystem'])->name('ecosystem');
    Route::post('/ecosystem/challenges', [EcosystemController::class, 'adminStoreChallenge'])->name('ecosystem.challenges.store');
    Route::post('/ecosystem/dropship', [EcosystemController::class, 'adminStoreDropship'])->name('ecosystem.dropship.store');
    Route::post('/ecosystem/trainers', [EcosystemController::class, 'adminStoreTrainer'])->name('ecosystem.trainers.store');
});

// Gym Owner Portal
Route::prefix('owner')->name('owner.')->middleware('web.role:owner')->group(function () {
    Route::get('/renew', [OwnerWebController::class, 'renew'])->name('renew');
    Route::post('/renew', [OwnerWebController::class, 'submitRenewal'])->name('renew.submit');

    Route::middleware(EnsureOwnerUnlocked::class)->group(function () {
        Route::get('/', [OwnerWebController::class, 'dashboard'])->name('dashboard');
        Route::get('/members', [OwnerWebController::class, 'members'])->name('members.index');
        Route::get('/members/create', [OwnerWebController::class, 'createMember'])->name('members.create');
        Route::post('/members', [OwnerWebController::class, 'storeMember'])->name('members.store');
        Route::get('/members/{member}', [OwnerWebController::class, 'showMember'])->name('members.show');
        Route::post('/members/{member}/extend', [OwnerWebController::class, 'extendMember'])->name('members.extend');
        Route::post('/members/{member}/pt', [OwnerWebController::class, 'ptAction'])->name('members.pt');
        Route::delete('/members/{member}', [OwnerWebController::class, 'deleteMember'])->name('members.delete');
        Route::get('/analytics', [OwnerWebController::class, 'analytics'])->name('analytics');
        Route::get('/qr', [OwnerWebController::class, 'qrPoster'])->name('qr');
        Route::get('/products', [OwnerWebController::class, 'products'])->name('products.index');
        Route::post('/products', [OwnerWebController::class, 'storeProduct'])->name('products.store');
        Route::post('/products/offer', [OwnerWebController::class, 'updateOnlineOffer'])->name('products.offer');
        Route::patch('/products/{product}/stock', [OwnerWebController::class, 'updateProductStock'])->name('products.stock');
        Route::delete('/products/{product}', [OwnerWebController::class, 'deleteProduct'])->name('products.delete');
        Route::patch('/orders/{order}/status', [OwnerWebController::class, 'updateOrderStatus'])->name('orders.status');
        Route::get('/payment-settings', [OwnerWebController::class, 'paymentSettings'])->name('payment-settings');
        Route::post('/payment-settings', [OwnerWebController::class, 'updatePaymentSettings'])->name('payment-settings.update');
        Route::get('/workouts', [OwnerWebController::class, 'workouts'])->name('workouts');
        Route::post('/workouts/preset', [OwnerWebController::class, 'applyPresetSplit'])->name('workouts.preset');
        Route::post('/workouts/day', [OwnerWebController::class, 'saveDayWorkout'])->name('workouts.day');
        Route::get('/growth', [EcosystemController::class, 'ownerGrowth'])->name('growth');
        Route::post('/growth/day-pass', [EcosystemController::class, 'ownerDayPassSettings'])->name('growth.day-pass');
        Route::post('/growth/redeem-pass', [EcosystemController::class, 'ownerRedeemPass'])->name('growth.redeem-pass');
        Route::post('/growth/winback/{member}', [EcosystemController::class, 'ownerLogWinback'])->name('growth.winback');
        Route::post('/growth/trainers', [EcosystemController::class, 'ownerStoreTrainer'])->name('growth.trainers.store');
        Route::post('/growth/bookings/{booking}/reply', [EcosystemController::class, 'ownerReplyBooking'])->name('growth.bookings.reply');
    });
});

// Member Arena Portal (Unified BodyMaxxing PWA + Cloud Sync)
Route::prefix('member')->name('member.')->middleware('web.role:member')->group(function () {
    Route::get('/', [MemberWebController::class, 'dashboard'])->name('dashboard');
    Route::get('/tracker/bootstrap', [MemberWebController::class, 'bootstrap'])->name('tracker.bootstrap');
    Route::get('/gyms/nearby', [MemberWebController::class, 'nearbyGyms'])->name('gyms.nearby');
    Route::get('/ecosystem', [EcosystemController::class, 'memberEcosystem'])->name('ecosystem');
    Route::post('/league/freeze', [EcosystemController::class, 'useStreakFreeze'])->name('league.freeze');
    Route::post('/day-pass', [EcosystemController::class, 'buyDayPass'])->name('day-pass.store');
    Route::post('/ai-coach', [EcosystemController::class, 'aiCoachChat'])->name('ai-coach');
    Route::post('/challenges/{challenge}/join', [EcosystemController::class, 'joinChallenge'])->name('challenges.join');
    Route::post('/feed', [EcosystemController::class, 'storePost'])->name('feed.store');
    Route::post('/feed/{post}/like', [EcosystemController::class, 'togglePostLike'])->name('feed.like');
    Route::post('/dropship/order', [EcosystemController::class, 'orderDropship'])->name('dropship.order');
    Route::post('/health/sync', [EcosystemController::class, 'syncHealth'])->name('health.sync');
    Route::post('/trainers/book', [EcosystemController::class, 'bookTrainer'])->name('trainers.book');
    Route::put('/tracker/sync', [MemberWebController::class, 'syncTracker'])->name('tracker.sync');
    Route::post('/checkin/json', [MemberWebController::class, 'checkinJson'])->name('checkin.json');
    Route::post('/ghost-mode/json', [MemberWebController::class, 'ghostModeJson'])->name('ghost-mode.json');
    Route::post('/prs/json', [MemberWebController::class, 'savePrJson'])->name('prs.json');
    Route::post('/scan-food', [FoodScanController::class, 'scan'])->name('scan-food');

    Route::post('/ghost-mode', [MemberWebController::class, 'toggleGhostMode'])->name('ghost-mode');
    Route::get('/checkin', [MemberWebController::class, 'checkinPage'])->name('checkin');
    Route::post('/checkin', [MemberWebController::class, 'submitCheckin'])->name('checkin.submit');
    Route::get('/prs', [MemberWebController::class, 'prs'])->name('prs');
    Route::post('/prs', [MemberWebController::class, 'savePr'])->name('prs.save');
    Route::get('/leaderboard', [MemberWebController::class, 'leaderboard'])->name('leaderboard');
    Route::get('/products', [MemberWebController::class, 'products'])->name('products');
    Route::get('/orders', [MemberWebController::class, 'listOrders'])->name('orders.index');
    Route::post('/orders', [MemberWebController::class, 'placeOrder'])->name('orders.store');
});
