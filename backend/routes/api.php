<?php

use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('user')->controller(AuthController::class)->group(function(){
    Route::post('register','register')->name('user.register');
    Route::post('login','login')->name('user.login');
    Route::post('logout','logOut')->middleware('auth:sanctum')->name('user.logout');
});

Route::apiResource('/project',ProjectController::class);

Route::apiResource('/task',TaskController::class);
