<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StaffAccountController;
use App\Http\Controllers\DocumentController;

// Halaman utama (publik, bisa diakses siapapun)
Route::get('/', function () {
    return view('index');
})->name('home');

// Middleware Group untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Middleware Group untuk Auth (Sudah Login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Penerbitan Dokumen
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/',                          [DocumentController::class, 'index'])->name('index');
        Route::get('/recommendation',            [DocumentController::class, 'rekomendasi'])->name('recommendation');
        Route::post('/recommendation',           [DocumentController::class, 'storeRekomendasi'])->name('recommendation.store');
        Route::get('/recommendation/{recomendation}/edit',          [DocumentController::class, 'editRekomendasi'])->name('recommendation.edit');
        Route::put('/recommendation/{recomendation}',             [DocumentController::class, 'updateRekomendasi'])->name('recommendation.update');
        Route::get('/recommendation/{recomendation}/download-pdf', [DocumentController::class, 'downloadPdfRekomendasi'])->name('recommendation.download-pdf');
        Route::delete('/recommendation/{recomendation}',          [DocumentController::class, 'destroyRekomendasi'])->name('recommendation.destroy');
        Route::get('/social-media',              [DocumentController::class, 'medsos'])->name('social-media');
        Route::post('/social-media',             [DocumentController::class, 'storeMedsos'])->name('social-media.store');
        Route::get('/social-media/{socmed}/edit',           [DocumentController::class, 'editMedsos'])->name('social-media.edit');
        Route::put('/social-media/{socmed}',                [DocumentController::class, 'updateMedsos'])->name('social-media.update');
        Route::get('/social-media/{socmed}/download-pdf',   [DocumentController::class, 'downloadPdfMedsos'])->name('social-media.download-pdf');
        Route::delete('/social-media/{socmed}',             [DocumentController::class, 'destroyMedsos'])->name('social-media.destroy');
        Route::get('/newspaper',                 [DocumentController::class, 'koran'])->name('newspaper');
        Route::post('/newspaper',                [DocumentController::class, 'storeKoran'])->name('newspaper.store');
        Route::get('/newspaper/{newspaper}/edit',          [DocumentController::class, 'editKoran'])->name('newspaper.edit');
        Route::put('/newspaper/{newspaper}',               [DocumentController::class, 'updateKoran'])->name('newspaper.update');
        Route::get('/newspaper/{newspaper}/download-pdf',  [DocumentController::class, 'downloadPdfKoran'])->name('newspaper.download-pdf');
        Route::delete('/newspaper/{newspaper}',            [DocumentController::class, 'destroyKoran'])->name('newspaper.destroy');
    });

    // Manajemen Akun Staff
    Route::prefix('staff')->name('staff.')->group(function () {
        Route::get('/',                [StaffAccountController::class, 'index'])->name('index');
        Route::get('/search',          [StaffAccountController::class, 'search'])->name('search');
        Route::get('/check-username',  [StaffAccountController::class, 'checkUsername'])->name('checkUsername');
        Route::get('/check-email',     [StaffAccountController::class, 'checkEmail'])->name('checkEmail');
        Route::post('/',               [StaffAccountController::class, 'store'])->name('store');
        Route::get('/{user}',          [StaffAccountController::class, 'show'])->name('show');
        Route::put('/{user}',          [StaffAccountController::class, 'update'])->name('update');
        Route::delete('/{user}',       [StaffAccountController::class, 'destroy'])->name('destroy');
    });
});