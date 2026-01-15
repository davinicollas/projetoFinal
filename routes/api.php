<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

///Route::post('/hello-post/{name}', [App\Http\Controllers\ControllerCard::class, 'hello']);

Route::get('/bands', [App\Http\Controllers\BandController::class, 'getAll']);
Route::get('/bands/{id}', [App\Http\Controllers\BandController::class, 'getById']);
Route::get('/gender/{gender}', [App\Http\Controllers\BandController::class, 'getByGender']);
Route::post('/bands/store', [App\Http\Controllers\BandController::class, 'store']);


