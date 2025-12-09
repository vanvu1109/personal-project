<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\User\UserCatalogueController;
use App\Http\Controllers\Api\V1\Language\LanguageController;
$except = ['create', 'edit'];
Route::middleware('jwt:api', 'convert', 'checkApi')->prefix('v1')->group(function () use ($except) {
    Route::prefix('languages/bulk')->group(function() {
        Route::post('store', [LanguageController::class, 'bulkstore']);
        Route::put('update', [LanguageController::class, 'bulkupdate']);
        Route::patch('update', [LanguageController::class, 'bulkupdate']);
        Route::delete('destroy', [LanguageController::class, 'bulkDestroy']);
    });
    Route::post('/languages/{user_catalogue}/{relation}', [LanguageController::class, 'attach']);
    Route::delete('/languages/{user_catalogue}/{relation}', [LanguageController::class, 'detach']);
    Route::resource('languages', LanguageController::class)->except($except);
});
