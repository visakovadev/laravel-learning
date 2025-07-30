<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Post\IndexController;

Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'

], function ($router) {
    Route::post('login', [AuthController::class, "login"])->name('login');
    Route::post('logout', [AuthController::class, "logout"])->name( 'logout');
    Route::post('refresh', [AuthController::class, "refresh"])->name('refresh');
    Route::post('me', [AuthController::class, "me"])->name( 'me');
});


Route::group(["middleware" => "jwt.auth"], function (){
    Route::get('/posts', IndexController::class);
});
