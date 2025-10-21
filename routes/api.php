<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::middleware('api')->get('/user', function (Request $request) {
//     return $request->user();
// });

use App\Http\Controllers\ProfileController;
Route::apiResource('profiles', ProfileController::class);
Route::get('/profiles/search/{query}', [ProfileController::class, 'search']);