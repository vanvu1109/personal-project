<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use Illuminate\Routing\RouteRegistrar;
use Illuminate\Support\Facades\Route;

Route::post('v1/authenticate',[AuthController::class,'authenticate']);
Route::post('v1/refresh',[AuthController::class,'refreshToken']);

Route::middleware('jwt:api')->prefix('v1')->group(function (){
    Route::get('me',[AuthController::class,'me']);
    Route::post('logout',[AuthController::class,'logout']);
});
    