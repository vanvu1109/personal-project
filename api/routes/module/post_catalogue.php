<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Post\PostCatalogueController;


$except = ['create', 'edit'];
Route::middleware('jwt:api', 'convert', 'checkApi', 'setLocale')->prefix('v1')->group(function () use ($except) {
    Route::prefix('post_catalogues/bulk')->group(function() {
        Route::post('store', [PostCatalogueController::class, 'bulkstore']);
        Route::put('update', [PostCatalogueController::class, 'bulkupdate']);
        Route::patch('update', [PostCatalogueController::class, 'bulkupdate']);
        Route::delete('destroy', [PostCatalogueController::class, 'bulkDestroy']);
    });
    Route::post('/post_catalogues/{user_catalogue}/{relation}', [PostCatalogueController::class, 'attach']);
    Route::delete('/post_catalogues/{user_catalogue}/{relation}', [PostCatalogueController::class, 'detach']);
    Route::resource('post_catalogues', PostCatalogueController::class)->except($except);
});
