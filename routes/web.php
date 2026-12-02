<?php

use App\Http\Controllers\FoodController;
// use Illuminate\Support\Facades\Request;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/w', function () {
//     return view('welcome');
// });

// Route::view('/', 'home');


Route::get('/', function (Request $request) {
    return view('home', [
        'food'    => FoodController::photos(),
        'isOwner' => FoodController::isOwner($request),
    ]);
});

Route::prefix('owner')->group(function () {
    Route::post('unlock', [FoodController::class, 'unlock'])->middleware('throttle:5,1');
    Route::post('lock', [FoodController::class, 'lock']);
    Route::post('food', [FoodController::class, 'store'])->middleware('throttle:20,1');
    Route::delete('food/{file}', [FoodController::class, 'destroy'])->where('file', '[A-Za-z0-9._-]+');
});
