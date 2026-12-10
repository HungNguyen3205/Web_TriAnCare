<?php

use App\Modules\Identity\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'onboarded', 'profile'])->group(function () {
    Route::prefix('app/ca-nhan')->name('app.settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::put('/tai-khoan', [SettingsController::class, 'updateAccount'])->name('account');
        Route::put('/hien-thi', [SettingsController::class, 'updatePreferences'])->name('preferences');
        Route::put('/mat-khau', [SettingsController::class, 'updatePassword'])->middleware('throttle:10,1')->name('password');
        Route::delete('/phien/{session}', [SettingsController::class, 'revokeSession'])->name('sessions.revoke');
        Route::delete('/phien', [SettingsController::class, 'revokeAllSessions'])->name('sessions.revoke-all');
        Route::post('/xoa-tai-khoan', [SettingsController::class, 'requestDeletion'])->name('deletion.request');
        Route::delete('/xoa-tai-khoan', [SettingsController::class, 'cancelDeletion'])->name('deletion.cancel');
    });
    Route::get('/tai-khoan/xac-thuc-hai-lop', [SettingsController::class, 'showMfa'])->name('account.mfa.show');
    Route::post('/tai-khoan/xac-thuc-hai-lop', [SettingsController::class, 'enableMfa'])->middleware('throttle:10,1')->name('account.mfa.enable');
    Route::delete('/tai-khoan/xac-thuc-hai-lop', [SettingsController::class, 'disableMfa'])->middleware('throttle:10,1')->name('account.mfa.disable');
});
