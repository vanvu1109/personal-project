<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\User\UserCatalogueController;
use App\Http\Controllers\Api\V1\User\UserController;
use App\Http\Controllers\Api\V1\Permission\PermissionController;
use App\Http\Controllers\Api\V1\Post\PostCatalogueController;
$except = ['create', 'edit'];
Route::middleware('jwt:api', 'convert', 'checkApi')->prefix('v1')->group(function () use ($except) {
    Route::prefix('user_catalogues/bulk')->group(function() {
        Route::post('store', [UserCatalogueController::class, 'bulkstore']);
        Route::put('update', [UserCatalogueController::class, 'bulkupdate']);
        Route::patch('update', [UserCatalogueController::class, 'bulkupdate']);
        Route::delete('destroy', [UserCatalogueController::class, 'bulkDestroy']);
    });
    Route::post('/user_catalogues/{user_catalogue}/{relation}', [UserCatalogueController::class, 'attach']);
    Route::delete('/user_catalogues/{user_catalogue}/{relation}', [UserCatalogueController::class, 'detach']);
    Route::resource('user_catalogues', UserCatalogueController::class)->except($except);


    Route::prefix('users/bulk')->group(function() {
        Route::post('store', [UserController::class, 'bulkstore']);
        Route::put('update', [UserController::class, 'bulkupdate']);
        Route::patch('update', [UserController::class, 'bulkupdate']);
        Route::delete('destroy', [UserController::class, 'bulkDestroy']);
    });
    Route::post('/users/{user}/{relation}', [UserController::class, 'attach']);
    Route::delete('/users/{user}/{relation}', [UserController::class, 'detach']);
    Route::resource('users', UserController::class)->except($except);

    //PERMISSION ROUTE
    Route::prefix('permissions/bulk')->group(function() {
        Route::post('store', [PermissionController::class, 'bulkstore']);
        Route::put('update', [PermissionController::class, 'bulkupdate']);
        Route::patch('update', [PermissionController::class, 'bulkupdate']);
        Route::delete('destroy', [PermissionController::class, 'bulkDestroy']);
    });
    Route::post('/permissions/{user}/{relation}', [PermissionController::class, 'attach']);
    Route::delete('/permissions/{user}/{relation}', [PermissionController::class, 'detach']);
    Route::resource('permissions', PermissionController::class)->except($except);

    //POST_CATALOGUE ROUTE
    Route::prefix('post_catalogues/bulk')->group(function() {
        Route::post('store', [PostCatalogueController::class, 'bulkstore']);
        Route::put('update', [PostCatalogueController::class, 'bulkupdate']);
        Route::patch('update', [PostCatalogueController::class, 'bulkupdate']);
        Route::delete('destroy', [PostCatalogueController::class, 'bulkDestroy']);
    });
    Route::post('/post_catalogues/{user}/{relation}', [PostCatalogueController::class, 'attach']);
    Route::delete('/post_catalogues/{user}/{relation}', [PostCatalogueController::class, 'detach']);
    Route::resource('post_catalogues', PostCatalogueController::class)->except($except);

    
});
