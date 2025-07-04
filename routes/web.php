<?php

use App\Http\Controllers\MyPlaceController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return 'aaaaaaaaaaaaa';
});

Route::get('/my_page', [MyPlaceController::class,'index']);


Route::get('/my_huawei', function () {
    return 'huawei FreeBuds 5i';
});


Route::get('/', function (){
    return "DELL";
});


Route::get('/HH', function () {
    return 'Канатная дорога';
});


require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
