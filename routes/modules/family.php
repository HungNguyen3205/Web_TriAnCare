<?php

use App\Modules\Care\Http\Controllers\FamilyController;
use Illuminate\Support\Facades\Route;

// Trang nhận lời mời: cần đăng nhập (khách được chuyển tới đăng nhập rồi quay lại).
Route::middleware(['auth', 'onboarded'])->group(function () {
    Route::get('/loi-moi/{token}', [FamilyController::class, 'showInvitation'])->where('token', '[A-Za-z0-9]{20,80}')->name('invitations.show');
    Route::post('/loi-moi/{token}', [FamilyController::class, 'respondInvitation'])->where('token', '[A-Za-z0-9]{20,80}')->middleware('throttle:20,1')->name('invitations.respond');
});

Route::middleware(['auth', 'onboarded', 'profile'])->prefix('app')->name('app.')->group(function () {
    Route::get('/gia-dinh', [FamilyController::class, 'index'])->name('family.index');
    Route::post('/gia-dinh/loi-moi', [FamilyController::class, 'invite'])->middleware('throttle:20,1')->name('family.invite');
    Route::delete('/gia-dinh/loi-moi/{invitation}', [FamilyController::class, 'revokeInvitation'])->name('family.invitations.revoke');

    Route::get('/gia-dinh/quyen/{grant}', [FamilyController::class, 'showGrant'])->name('family.grants.show');
    Route::put('/gia-dinh/quyen/{grant}', [FamilyController::class, 'updateGrant'])->name('family.grants.update');
    Route::delete('/gia-dinh/quyen/{grant}', [FamilyController::class, 'revokeGrant'])->name('family.grants.revoke');

    Route::put('/gia-dinh/thanh-vien/{membership}', [FamilyController::class, 'updateMember'])->name('family.members.update');
    Route::post('/gia-dinh/nhom/{group}/roi', [FamilyController::class, 'leave'])->name('family.leave');

    Route::get('/gia-dinh/lien-he-khan-cap', [FamilyController::class, 'contacts'])->name('family.contacts');
    Route::post('/gia-dinh/lien-he-khan-cap', [FamilyController::class, 'storeContact'])->name('family.contacts.store');
    Route::put('/gia-dinh/lien-he-khan-cap/{contact}', [FamilyController::class, 'updateContact'])->name('family.contacts.update');
    Route::delete('/gia-dinh/lien-he-khan-cap/{contact}', [FamilyController::class, 'destroyContact'])->name('family.contacts.destroy');
});
