<?php

use App\Http\Controllers\Web\Admin\HowItWorksStepController;
use App\Http\Controllers\Web\Admin\LandingCategoryController;
use App\Http\Controllers\Web\Admin\LandingFeatureController;
use App\Http\Controllers\Web\Admin\LandingPromoController;
use App\Http\Controllers\Web\Admin\LandingServiceController;
use App\Http\Controllers\Web\Admin\LandingStatController;
use App\Http\Controllers\Web\Admin\SiteSettingController;
use App\Http\Controllers\Web\Admin\CategoryController;
use App\Http\Controllers\Web\Admin\DashboardController;
use App\Http\Controllers\Web\Admin\EarningController;
use App\Http\Controllers\Web\Admin\OrderController;
use App\Http\Controllers\Web\Admin\ReportController;
use App\Http\Controllers\Web\Admin\ReviewController;
use App\Http\Controllers\Web\Admin\ServiceController;
use App\Http\Controllers\Web\Admin\SurveyController;
use App\Http\Controllers\Web\Admin\UserController;
use App\Http\Controllers\Web\Admin\WithdrawalController;
use App\Http\Controllers\Web\Auth\AuthController;
use App\Http\Controllers\Web\Customer\CategoryController as CustomerCategoryController;
use App\Http\Controllers\Web\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Web\Customer\OrderProgressController;
use App\Http\Controllers\Web\Customer\PaymentController;
use App\Http\Controllers\Web\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\Web\Customer\SurveyRequestController;
use App\Http\Controllers\Web\landing\LandingController;
use App\Http\Controllers\Web\Public\CategoryController as PublicCategoryController;
use App\Http\Controllers\Web\Public\ServiceController as PublicServiceController;
use App\Http\Controllers\Web\Public\TukangController as PublicTukangController;
use App\Http\Controllers\Web\shared\BcaVaController;
use App\Http\Controllers\Web\shared\ChatController;
use App\Http\Controllers\Web\shared\MessageController;
use App\Http\Controllers\Web\shared\NotificationController;
use App\Http\Controllers\Web\Tukang\EarningController as TukangEarningController;
use App\Http\Controllers\Web\Tukang\JobOrderController;
use App\Http\Controllers\Web\Tukang\JobSurveyController;
use App\Http\Controllers\Web\Tukang\PartnerDashboardController;
use App\Http\Controllers\Web\Tukang\TukangLocationController;
use App\Http\Controllers\Web\Tukang\TukangProfileController;
use App\Http\Controllers\Web\Tukang\WithdrawalController as TukangWithdrawalController;
use App\Services\Bca\TokenService;
use App\Services\Bca\VirtualAccountService;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Customer\PaymentController as CustomerPaymentController;

// =============================================================
// PUBLIC — Tanpa Auth
// =============================================================

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::resource('landing', LandingController::class)->only(['index']);

// ── Katalog Publik (kategori, layanan, tukang) ──────────────
Route::prefix('katalog')->name('public.')->group(function () {
    Route::get('categories', [PublicCategoryController::class, 'index'])->name('categories.index');
    Route::get('categories/{category}', [PublicCategoryController::class, 'show'])->name('categories.show');

    Route::get('services', [PublicServiceController::class, 'index'])->name('services.index');
    Route::get('services/{service}', [PublicServiceController::class, 'show'])->name('services.show');

    Route::get('tukangs', [PublicTukangController::class, 'index'])->name('tukangs.index');
    Route::get('tukangs/{tukang}', [PublicTukangController::class, 'show'])->name('tukangs.show');
    Route::get('tukangs/{tukang}/reviews', [PublicTukangController::class, 'reviews'])->name('tukangs.reviews');
    Route::get('tukangs/{tukang}/services', [PublicTukangController::class, 'services'])->name('tukangs.services');
});

// ── Auth ──────────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/login-admin', [AuthController::class, 'loginAdminOnly'])->name('login.admin');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// ── Webhook / callback pihak ketiga (tanpa auth) ────────────
Route::post('/webhooks/iris', [TukangWithdrawalController::class, 'irisWebhook'])->name('webhooks.iris');
Route::get('/bca/callback', [BcaVaController::class, 'callback'])->name('bca.callback');
Route::post('/webhooks/midtrans', [CustomerPaymentController::class, 'notificationHandler'])->name('webhooks.midtrans');


// ── Route test/utility integrasi VA BCA (sementara, tidak butuh login) ─
Route::get('/test-token', function () {
    return app(TokenService::class)->getToken();
});
Route::get('/test-va', function () {
    return app(VirtualAccountService::class)->createVA();
 
});



Route::get('/debug-nearby/{serviceId}', function ($serviceId) {
    $result = \App\Models\TukangLocation::join('tukang_services', 'tukang_services.tukang_id', '=', 'tukang_locations.tukang_id')
        ->join('users', 'users.id', '=', 'tukang_locations.tukang_id')
        ->join('tukang_profiles', 'tukang_profiles.user_id', '=', 'tukang_locations.tukang_id')
        ->where('tukang_locations.is_online', true)
        ->where('tukang_services.service_id', $serviceId)
        ->where('tukang_profiles.is_available', true)
        ->where('tukang_profiles.is_verified', true)
        ->get([
            'users.name',
            'tukang_locations.latitude',
            'tukang_locations.longitude',
        ]);

    return response()->json(['total_match' => $result->count(), 'data' => $result]);
});
// =============================================================
// PROTECTED — Auth Required (semua role)
// =============================================================

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ── Profil (semua role) ─────────────────────────────────
    Route::get('/me', [AuthController::class, 'me'])->name('me');
    Route::put('/me', [AuthController::class, 'updateProfile'])->name('me.update');
    Route::put('/me/password', [AuthController::class, 'updatePassword'])->name('me.password');
    Route::post('/me/avatar', [AuthController::class, 'updateAvatar'])->name('me.avatar');

    // ── BCA VA (butuh login, mis. admin memicu pembuatan token/VA) ──
    Route::get('/bca/token', [BcaVaController::class, 'token'])->name('bca.token');
    Route::post('/bca/create-va', [BcaVaController::class, 'createVa'])->name('bca.create-va');

    // ── Notifikasi (shared) ─────────────────────────────────
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread-count');
        Route::put('/{id}/read', [NotificationController::class, 'markRead'])->name('read');
        Route::put('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
    });

    // // ── Chat / Percakapan ────────────────────────────────────
    // Route::prefix('chat')->name('chat.')->group(function () {
    //     Route::get('/', [ChatController::class, 'conversations'])->name('index');
    //     Route::get('/users', [ChatController::class, 'listUsers'])->name('users');
    //     Route::post('/open', [ChatController::class, 'openConversation'])->name('open');
    //     Route::get('/{conversationId}', [ChatController::class, 'messages'])->name('messages');
    //     Route::post('/{conversationId}/messages', [ChatController::class, 'sendMessage'])->name('messages.send');
    //     Route::put('/messages/{messageId}', [ChatController::class, 'editMessage'])->name('messages.edit');
    //     Route::delete('/messages/{messageId}', [ChatController::class, 'deleteMessage'])->name('messages.delete');
    //     Route::put('/{conversationId}/read', [ChatController::class, 'markAsRead'])->name('read');
    // });

    // // ── Pesan per Chat model (shared, dipakai order/survey chat) ─
    // Route::prefix('chats/{chat}/messages')->name('chats.messages.')->group(function () {
    //     Route::get('/', [MessageController::class, 'index'])->name('index');
    //     Route::post('/', [MessageController::class, 'store'])->name('store');
    //     Route::put('/read', [MessageController::class, 'markRead'])->name('read');
    // });

      Route::get('/chats', [ChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/unread-count', [ChatController::class, 'unreadCount'])->name('chats.unread-count');
    Route::get('/chats/{chat}', [ChatController::class, 'show'])->name('chats.show');

    Route::get('/chats/{chat}/messages', [MessageController::class, 'index'])->name('chats.messages.index');
    Route::post('/chats/{chat}/messages', [MessageController::class, 'store'])->name('chats.messages.store');
    Route::put('/chats/{chat}/messages/read', [MessageController::class, 'markRead'])->name('chats.messages.read');

});

// // =============================================================
// // SUPERADMIN ROUTES
// // =============================================================

// Route::middleware(['auth', 'role:superadmin'])
//     ->prefix('superadmin')
//     ->name('superadmin.')
//     ->group(function () {

//         // ── Users ─────────────────────────────────────────
//         Route::get('/users', [SuperadminUserController::class, 'index'])->name('users.index');
//         Route::get('/users/create', [SuperadminUserController::class, 'create'])->name('users.create');
//         Route::post('/users', [SuperadminUserController::class, 'store'])->name('users.store');
//         Route::get('/users/{id}/edit', [SuperadminUserController::class, 'edit'])->name('users.edit');
//         Route::put('/users/{id}', [SuperadminUserController::class, 'update'])->name('users.update');
//         Route::delete('/users/{id}', [SuperadminUserController::class, 'destroy'])->name('users.destroy');

//         // ── Tukangs (verifikasi mitra) ──────────────────────
//         Route::get('/tukangs', [SuperadminTukangController::class, 'index'])->name('tukangs.index');
//         Route::get('/tukangs/create', [SuperadminTukangController::class, 'create'])->name('tukangs.create');
//         Route::post('/tukangs', [SuperadminTukangController::class, 'store'])->name('tukangs.store');
//         Route::get('/tukangs/{id}/edit', [SuperadminTukangController::class, 'edit'])->name('tukangs.edit');
//         Route::put('/tukangs/{id}', [SuperadminTukangController::class, 'update'])->name('tukangs.update');
//         Route::post('/tukangs/{id}/verify', [SuperadminTukangController::class, 'verify'])->name('tukangs.verify');
//         Route::post('/tukangs/{id}/reject', [SuperadminTukangController::class, 'reject'])->name('tukangs.reject');
//         Route::delete('/tukangs/{id}', [SuperadminTukangController::class, 'destroy'])->name('tukangs.destroy');

//         // ── Categories ────────────────────────────────────
//         Route::get('/categories', [SuperadminCategoryController::class, 'index'])->name('categories.index');
//         Route::get('/categories/create', [SuperadminCategoryController::class, 'create'])->name('categories.create');
//         Route::post('/categories', [SuperadminCategoryController::class, 'store'])->name('categories.store');
//         Route::get('/categories/{id}/edit', [SuperadminCategoryController::class, 'edit'])->name('categories.edit');
//         Route::put('/categories/{id}', [SuperadminCategoryController::class, 'update'])->name('categories.update');
//         Route::delete('/categories/{id}', [SuperadminCategoryController::class, 'destroy'])->name('categories.destroy');

//         // ── Services ──────────────────────────────────────
//         Route::get('/services', [SuperadminServiceController::class, 'index'])->name('services.index');
//         Route::get('/services/create', [SuperadminServiceController::class, 'create'])->name('services.create');
//         Route::post('/services', [SuperadminServiceController::class, 'store'])->name('services.store');
//         Route::get('/services/edit', [SuperadminServiceController::class, 'edit'])->name('services.edit');
//         Route::put('/services/{id}', [SuperadminServiceController::class, 'update'])->name('services.update');
//         Route::delete('/services/{id}', [SuperadminServiceController::class, 'destroy'])->name('services.destroy');

//         // ── Orders ────────────────────────────────────────
//         Route::get('/orders', [SuperadminOrderController::class, 'index'])->name('orders.index');
//         Route::get('/orders/{id}', [SuperadminOrderController::class, 'show'])->name('orders.show');

//         // ── Surveys ───────────────────────────────────────
//         Route::get('/surveys', [SuperadminSurveyController::class, 'index'])->name('surveys.index');
//         Route::get('/surveys/create', [SuperadminSurveyController::class, 'create'])->name('surveys.create');
//         Route::get('/surveys/{id}/edit', [SuperadminSurveyController::class, 'edit'])->name('surveys.edit');
//         Route::put('/surveys/{id}', [SuperadminSurveyController::class, 'update'])->name('surveys.update');
//         Route::delete('/surveys/{id}', [SuperadminSurveyController::class, 'destroy'])->name('surveys.destroy');

//         // ── Earnings ──────────────────────────────────────
//         Route::get('/earnings', [SuperadminEarningsController::class, 'index'])->name('earnings.index');
//         Route::get('/earnings/create', [SuperadminEarningsController::class, 'create'])->name('earnings.create');
//         Route::post('/earnings', [SuperadminEarningsController::class, 'store'])->name('earnings.store');
//         Route::get('/earnings/{id}/edit', [SuperadminEarningsController::class, 'edit'])->name('earnings.edit');
//         Route::put('/earnings/{id}', [SuperadminEarningsController::class, 'update'])->name('earnings.update');
//         Route::get('/earnings/{id}', [SuperadminEarningsController::class, 'show'])->name('earnings.show');
//         Route::delete('/earnings/{id}', [SuperadminEarningsController::class, 'destroy'])->name('earnings.destroy');
//         Route::post('/earnings/{id}/pay', [SuperadminEarningsController::class, 'pay'])->name('earnings.pay');

//         // ── Reviews ───────────────────────────────────────
//         Route::get('/reviews', [SuperadminReviewController::class, 'index'])->name('reviews.index');
//         Route::get('/reviews/create', [SuperadminReviewController::class, 'create'])->name('reviews.create');
//         Route::post('/reviews', [SuperadminReviewController::class, 'store'])->name('reviews.store');
//         Route::get('/reviews/{id}/edit', [SuperadminReviewController::class, 'edit'])->name('reviews.edit');
//         Route::put('/reviews/{id}', [SuperadminReviewController::class, 'update'])->name('reviews.update');
//         Route::delete('/reviews/{id}', [SuperadminReviewController::class, 'destroy'])->name('reviews.destroy');
//         Route::put('/reviews/{id}/hide', [SuperadminReviewController::class, 'hide'])->name('reviews.hide');
//         Route::get('/reviews/{id}/show', [SuperadminReviewController::class, 'showReview'])->name('reviews.detail');




//         //////////////////////Landing Page Management Routes//////////////////////
//                 Route::get('/', function () {
//             return view('admin.landing.dashboard');
//         })->name('dashboard');

//         Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
//         Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');

//         Route::resource('categories', LandingCategoryController::class)->except('show');
//         Route::resource('services', LandingServiceController::class)->except('show');
//         Route::resource('promos', LandingPromoController::class)->except('show');
//         Route::resource('features', LandingFeatureController::class)->except('show');
//         Route::resource('stats', LandingStatController::class)->except('show');
//         Route::resource('steps', HowItWorksStepController::class)->except('show');

//     });





Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin']) // sesuaikan dengan middleware auth/role yang dipakai di project ini
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Categories
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Services
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
        Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

        // Orders
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

        // Surveys
        Route::get('/surveys', [SurveyController::class, 'index'])->name('surveys.index');
        Route::get('/surveys/{survey}', [SurveyController::class, 'show'])->name('surveys.show');

        // Reviews
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::get('/reviews/{review}', [ReviewController::class, 'show'])->name('reviews.show');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::put('/reviews/{review}/unpublish', [ReviewController::class, 'unpublish'])->name('reviews.unpublish');

        // Users
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::put('/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
        Route::put('/users/{user}/verify', [UserController::class, 'verify'])->name('users.verify');

        // Earnings
        Route::get('/earnings', [EarningController::class, 'index'])->name('earnings.index');
        Route::get('/earnings/{earning}', [EarningController::class, 'show'])->name('earnings.show');
        Route::put('/earnings/{earning}/settle', [EarningController::class, 'settle'])->name('earnings.settle');

        // Withdrawals (Midtrans Iris integration)
        Route::get('/withdrawals', [WithdrawalController::class, 'index'])->name('withdrawals.index');
        Route::get('/withdrawals/{withdrawal}', [WithdrawalController::class, 'show'])->name('withdrawals.show');
        Route::post('/withdrawals/{withdrawal}/approve', [WithdrawalController::class, 'approve'])->name('withdrawals.approve');
        Route::post('/withdrawals/{withdrawal}/reject', [WithdrawalController::class, 'reject'])->name('withdrawals.reject');
        Route::post('/withdrawals/{withdrawal}/sync', [WithdrawalController::class, 'syncStatus'])->name('withdrawals.sync');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/orders', [ReportController::class, 'orders'])->name('reports.orders');
        Route::get('/reports/revenue', [ReportController::class, 'revenue'])->name('reports.revenue');
        Route::get('/reports/tukangs', [ReportController::class, 'tukangs'])->name('reports.tukangs');



        ///landing
   ///landing
Route::prefix('landing')->name('landing.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', LandingCategoryController::class)->except('show');
    Route::resource('services', LandingServiceController::class)->except('show');
});

Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');

Route::resource('promos', LandingPromoController::class)->except('show');
Route::resource('features', LandingFeatureController::class)->except('show');
Route::resource('stats', LandingStatController::class)->except('show');
Route::resource('steps', HowItWorksStepController::class)->except('show');
    });

// // =============================================================
// // ADMIN ROUTES
// // =============================================================

// Route::middleware(['auth', 'role:admin,superadmin'])
//     ->prefix('admin')
//     ->name('admin.')
//     ->group(function () {

//         // ── Dashboard ─────────────────────────────────────
//         Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

//         // ── Users ─────────────────────────────────────────
//         Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
//         Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
//         Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
//         Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
//         Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
//         Route::put('/users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
//         Route::put('/users/{user}/verify', [AdminUserController::class, 'verify'])->name('users.verify');

//         // ── Categories ────────────────────────────────────
//         Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
//         Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
//         Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
//         Route::get('/categories/{category}', [AdminCategoryController::class, 'show'])->name('categories.show');
//         Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
//         Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
//         Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

//         // ── Services ──────────────────────────────────────
//         Route::get('/services', [AdminServiceController::class, 'index'])->name('services.index');
//         Route::get('/services/create', [AdminServiceController::class, 'create'])->name('services.create');
//         Route::post('/services', [AdminServiceController::class, 'store'])->name('services.store');
//         Route::get('/services/{service}', [AdminServiceController::class, 'show'])->name('services.show');
//         Route::get('/services/{service}/edit', [AdminServiceController::class, 'edit'])->name('services.edit');
//         Route::put('/services/{service}', [AdminServiceController::class, 'update'])->name('services.update');
//         Route::delete('/services/{service}', [AdminServiceController::class, 'destroy'])->name('services.destroy');

//         // ── Orders ────────────────────────────────────────
//         Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
//         Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
//         Route::put('/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');

//         // ── Survey Requests ───────────────────────────────
//         Route::get('/surveys', [AdminSurveyController::class, 'index'])->name('surveys.index');
//         Route::get('/surveys/{survey}', [AdminSurveyController::class, 'show'])->name('surveys.show');

//         // ── Earnings ──────────────────────────────────────
//         Route::get('/earnings', [AdminEarningController::class, 'index'])->name('earnings.index');
//         Route::get('/earnings/{earning}', [AdminEarningController::class, 'show'])->name('earnings.show');
//         Route::put('/earnings/{earning}/settle', [AdminEarningController::class, 'settle'])->name('earnings.settle');

//         // ── Withdrawals ─────────────────────────────────────────────
//         Route::get('/withdrawals', [AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
//         Route::get('/withdrawals/{withdrawal}', [AdminWithdrawalController::class, 'show'])->name('withdrawals.show');
//         Route::put('/withdrawals/{withdrawal}/approve', [AdminWithdrawalController::class, 'approve'])->name('withdrawals.approve');
//         Route::put('/withdrawals/{withdrawal}/reject', [AdminWithdrawalController::class, 'reject'])->name('withdrawals.reject');

//         // ── Reviews ───────────────────────────────────────
//         Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
//         Route::get('/reviews/{review}', [AdminReviewController::class, 'show'])->name('reviews.show');
//         Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
//         Route::put('/reviews/{review}/unpublish', [AdminReviewController::class, 'unpublish'])->name('reviews.unpublish');
//     });

// =============================================================
// TUKANG ROUTES
// =============================================================

Route::middleware(['auth', 'role:tukang'])
    ->prefix('tukang')
    ->name('tukang.')
    ->group(function () {

        // ── Dashboard ─────────────────────────────────────
        Route::get('/dashboard', [PartnerDashboardController::class, 'index'])->name('dashboard');

        // ── Profil Tukang ─────────────────────────────────
        Route::get('/profile', [TukangProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [TukangProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [TukangProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/photo', [TukangProfileController::class, 'updatePhoto'])->name('profile.photo');
        Route::post('/profile/id-card', [TukangProfileController::class, 'uploadIdCard'])->name('profile.id-card');

        Route::get('/services', [TukangProfileController::class, 'services'])->name('services.index');
        Route::get('/services/create', [TukangProfileController::class, 'createService'])->name('services.create');
        Route::post('/services', [TukangProfileController::class, 'addService'])->name('services.store');
        Route::delete('/services/{service}', [TukangProfileController::class, 'removeService'])->name('services.destroy');

        // ── Lokasi ────────────────────────────────────────
        Route::put('/location', [TukangLocationController::class, 'update'])->name('location.update');
        Route::put('/location/toggle', [TukangLocationController::class, 'toggle'])->name('location.toggle');

        // ── Job Orders (pesanan masuk) ─────────────────────
        Route::get('/orders', [JobOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [JobOrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}/accept', [JobOrderController::class, 'accept'])->name('orders.accept');
        Route::put('/orders/{order}/reject', [JobOrderController::class, 'reject'])->name('orders.reject');
        Route::put('/orders/{order}/start', [JobOrderController::class, 'start'])->name('orders.start');
        Route::put('/orders/{order}/complete', [JobOrderController::class, 'complete'])->name('orders.complete');
        Route::get('/orders/{order}/progress/create', [JobOrderController::class, 'createProgress'])->name('orders.progress.create');
        Route::post('/orders/{order}/progress', [JobOrderController::class, 'addProgress'])->name('orders.progress.store');
        Route::delete('/orders/{order}/progress/{progress}', [JobOrderController::class, 'deleteProgress'])->name('orders.progress.destroy');

        // ── Job Survey (permintaan survei) ─────────────────
        Route::get('/surveys', [JobSurveyController::class, 'index'])->name('surveys.index');
        Route::get('/surveys/{survey}', [JobSurveyController::class, 'show'])->name('surveys.show');
        Route::put('/surveys/{survey}/accept', [JobSurveyController::class, 'accept'])->name('surveys.accept');
        Route::put('/surveys/{survey}/reject', [JobSurveyController::class, 'reject'])->name('surveys.reject');
        Route::put('/surveys/{survey}/approve', [JobSurveyController::class, 'approve'])->name('surveys.approve');
        Route::put('/surveys/{id}/start', [JobSurveyController::class, 'startSurvey'])->name('surveys.start');
        Route::put('/surveys/{id}/finish', [JobSurveyController::class, 'finishSurvey'])->name('surveys.finish');
        Route::get('/surveys/{survey}/price/edit', [JobSurveyController::class, 'editPrice'])->name('surveys.price.edit');
        Route::put('/surveys/{survey}/price', [JobSurveyController::class, 'setPrice'])->name('surveys.price.update');

        // ── Earnings ──────────────────────────────────────
        Route::get('/earnings', [TukangEarningController::class, 'index'])->name('earnings.index');
        Route::get('/earnings/summary', [TukangEarningController::class, 'summary'])->name('earnings.summary');

        // ── Withdrawals (penarikan saldo) ──────────────────
        Route::get('/withdrawals', [TukangWithdrawalController::class, 'index'])->name('withdrawals.index');
        Route::get('/withdrawals/create', [TukangWithdrawalController::class, 'create'])->name('withdrawals.create');
        Route::post('/withdrawals', [TukangWithdrawalController::class, 'store'])->name('withdrawals.store');
        Route::get('/withdrawals/{withdrawal}', [TukangWithdrawalController::class, 'show'])->name('withdrawals.show');

        Route::get('/chat/{order}', [ChatController::class, 'open'])->name('chat.open');
    });

// =============================================================
// CUSTOMER ROUTES
// =============================================================

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // ── Kategori (view khusus customer, kalau beda dari katalog publik) ─
        Route::get('/categories', [CustomerCategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/{id}', [CustomerCategoryController::class, 'show'])->name('categories.show');

        // ── Orders ────────────────────────────────────────
        Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [CustomerOrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [CustomerOrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}/cancel', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('/orders/{order}/progresses', [CustomerOrderController::class, 'progresses'])->name('orders.progresses');
        Route::get('/orders/{order}/payment', [CustomerOrderController::class, 'paymentDetail'])->name('orders.payment');
        Route::get('/orders/{order}/chat', [ChatController::class, 'open'])->name('chat.open');
        Route::post('/booking', [CustomerOrderController::class, 'createBooking'])->name('booking.store');
        Route::get('/booking/{id}', [CustomerOrderController::class, 'getBookingDetail'])->name('booking.show');

        // ── Order Progress ──────────────────────────────────
        Route::get('/orders/{orderId}/progress', [OrderProgressController::class, 'index'])->name('orders.progress.index');

        // ── Payment ───────────────────────────────────────
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
        Route::post('/payments/{payment}/callback', [PaymentController::class, 'callback'])->name('payments.callback');
        Route::post('/surveys/{surveyId}/fee', [PaymentController::class, 'storeSurveyFee'])->name('surveys.fee.store');
        Route::post('/payments/va', [PaymentController::class, 'createVirtualAccount'])->name('payments.va');
        Route::get('/orders/{orderId}/payment-status', [PaymentController::class, 'checkStatus'])->name('orders.payment-status');
        Route::post('/payments/snap', [PaymentController::class, 'createSnap'])->name('payments.snap');

        // ── Reviews ───────────────────────────────────────
        Route::get('/reviews', [CustomerReviewController::class, 'index'])->name('reviews.index');
        Route::get('/orders/{order}/review/create', [CustomerReviewController::class, 'create'])->name('reviews.create');
        Route::post('/reviews', [CustomerReviewController::class, 'store'])->name('reviews.store');

        // ── Survey Requests ───────────────────────────────
        Route::get('/surveys', [SurveyRequestController::class, 'index'])->name('surveys.index');
        Route::get('/surveys/create', [SurveyRequestController::class, 'create'])->name('surveys.create');
        Route::post('/surveys', [SurveyRequestController::class, 'store'])->name('surveys.store');
        Route::get('/surveys/{survey}', [SurveyRequestController::class, 'show'])->name('surveys.show');
        Route::put('/surveys/{survey}/approve', [SurveyRequestController::class, 'approve'])->name('surveys.approve');
        Route::put('/surveys/{survey}/cancel', [SurveyRequestController::class, 'cancel'])->name('surveys.cancel');
        Route::put('/surveys/{survey}/reject-estimation', [SurveyRequestController::class, 'rejectEstimation'])->name('surveys.reject-estimation');
    });




    