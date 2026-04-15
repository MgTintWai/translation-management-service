<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LocaleController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\TranslationExportController;
use App\Http\Controllers\Api\TranslationKeyController;
use App\Http\Controllers\Api\TranslationValueController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/health', function () {
        return response()->json([
            'status' => 'ok',
        ]);
    });

    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

    Route::get('translations/export', [TranslationExportController::class, 'index'])->name('translations.export');

    Route::apiResource('locales', LocaleController::class)->only(['index', 'show']);
    Route::apiResource('tags', TagController::class)->only(['index', 'show']);
    Route::apiResource('translation-keys', TranslationKeyController::class)->only(['index', 'show']);
    Route::apiResource('translations', TranslationValueController::class)->only(['index', 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::put('translation-keys/{translation_key}/tags', [TranslationKeyController::class, 'syncTags'])
            ->name('translation-keys.sync-tags');

        Route::apiResource('locales', LocaleController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('tags', TagController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('translation-keys', TranslationKeyController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('translations', TranslationValueController::class)->only(['store', 'update', 'destroy']);
    });
});
