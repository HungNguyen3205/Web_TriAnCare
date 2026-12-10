<?php

use App\Modules\Care\Http\Controllers\DashboardController;
use App\Modules\Care\Http\Controllers\ProfileController;
use App\Modules\Identity\Http\Controllers\AuthController;
use App\Modules\Identity\Http\Controllers\DemoController;
use App\Modules\Identity\Http\Controllers\OnboardingController;
use App\Modules\PublicSite\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
| Route lõi: website công khai, xác thực, onboarding, khung /app.
| Route của từng module nằm ở routes/modules/*.php (web) và routes/api/*.php (/api/v1).
*/

// ---------- Website công khai ----------
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/dieu-khoan', [PublicController::class, 'terms'])->name('public.terms');
Route::get('/quyen-rieng-tu', [PublicController::class, 'privacy'])->name('public.privacy');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('public.sitemap');
Route::get('/manifest.webmanifest', [PublicController::class, 'manifest'])->name('pwa.manifest');
Route::get('/offline', [PublicController::class, 'offline'])->name('pwa.offline');
Route::get('/ngon-ngu/{locale}', [AuthController::class, 'setLocale'])->name('locale.set');

// ---------- Xác thực ----------
Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.store');
    Route::post('/dang-nhap/otp', [AuthController::class, 'sendLoginOtp'])->middleware('throttle:10,1')->name('login.otp');
    Route::get('/dang-ky', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/dang-ky', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
    Route::get('/xac-thuc', [AuthController::class, 'showOtp'])->name('otp.show');
    Route::post('/xac-thuc', [AuthController::class, 'verifyOtp'])->middleware('throttle:20,1')->name('otp.verify');
    Route::post('/xac-thuc/gui-lai', [AuthController::class, 'resendOtp'])->middleware('throttle:10,1')->name('otp.resend');
    Route::get('/xac-thuc-hai-lop', [AuthController::class, 'showMfaChallenge'])->name('mfa.challenge');
    Route::post('/xac-thuc-hai-lop', [AuthController::class, 'verifyMfaChallenge'])->middleware('throttle:10,1')->name('mfa.verify');
    Route::get('/khoi-phuc', [AuthController::class, 'showRecover'])->name('password.recover');
    Route::post('/khoi-phuc', [AuthController::class, 'recover'])->middleware('throttle:10,1')->name('password.recover.store');
    Route::get('/khoi-phuc/mat-khau-moi', [AuthController::class, 'showNewPassword'])->name('password.new');
    Route::post('/khoi-phuc/mat-khau-moi', [AuthController::class, 'storeNewPassword'])->name('password.new.store');
});

Route::post('/dang-xuat', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Demo switcher: route chỉ tồn tại khi bật demo và không phải production.
if (App\Support\Demo::enabled()) {
    Route::post('/demo/switch/{persona}', [DemoController::class, 'switch'])->name('demo.switch');
}

// ---------- Onboarding ----------
Route::middleware('auth')->group(function () {
    Route::get('/bat-dau', [OnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/bat-dau', [OnboardingController::class, 'store'])->name('onboarding.store');
});

// ---------- Khung ứng dụng /app ----------
Route::middleware(['auth', 'onboarded', 'profile'])->prefix('app')->name('app.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/hom-nay', [DashboardController::class, 'today'])->name('today');
    Route::get('/dich-vu', [DashboardController::class, 'more'])->name('more');
    Route::get('/tong-quan/poll', [DashboardController::class, 'poll'])->name('dashboard.poll');

    Route::get('/ho-so/tao', [ProfileController::class, 'create'])->name('profiles.create');
    Route::post('/ho-so', [ProfileController::class, 'store'])->name('profiles.store');
    Route::post('/ho-so/{profile}/chon', [ProfileController::class, 'switch'])->name('profiles.switch');
    Route::get('/ho-so/{profile}/sua', [ProfileController::class, 'edit'])->name('profiles.edit');
    Route::put('/ho-so/{profile}', [ProfileController::class, 'update'])->name('profiles.update');
    Route::post('/ho-so/{profile}/xac-nhan-dai-dien', [ProfileController::class, 'attest'])->name('profiles.attest');
});
