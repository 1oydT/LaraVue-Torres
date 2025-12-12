<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController; // <-- This is the controller you created

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by the RouteServiceProvider and are grouped 
| with the "api" middleware group. These routes are usually stateless.
|
*/

// Default Laravel Breeze/Sanctum route (often included in this file)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ----------------------------------------------------
// Our custom route for fetching product data:
// This route will return the JSON data we set up in the controller.
// ----------------------------------------------------
Route::get('/products', [ProductController::class, 'index']);