<?php

use App\Http\Controllers\MyMonitor;
use App\Http\Controllers\PostController;
use App\Http\Controllers\MyPlaceController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return 'aaaaaaaaaaaaa';
});

Route::get('/my_page', [MyPlaceController::class,'index']);

Route::get('/posts', [PostController::class, 'index']);

Route::get('/posts/create', [PostController::class, 'create']);

Route::get('/posts/update', [PostController::class, 'update']);

Route::get('/posts/delete', [PostController::class, 'delete']);

Route::get('/posts/first_or_create', [PostController::class, 'firstOrCreate']);

Route::get('/posts/update_or_create', [PostController::class, 'updateOrCreate']);


require __DIR__.'/settings.php';
require __DIR__.'/auth.php';


