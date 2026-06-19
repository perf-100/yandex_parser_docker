<?php

use App\Http\Controllers\OrganisationController;
use App\Http\Controllers\ReviewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->name('user');

Route::apiResource('/organisations', OrganisationController::class);
Route::apiResource('/organisations/{organisation}/reviews', ReviewController::class);

Route::post('/organisations/{organisation}/parse', [OrganisationController::class, 'parse']);