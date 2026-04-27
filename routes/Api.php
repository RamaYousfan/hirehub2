<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\BidController;
use App\Http\Controllers\Api\FreelancerController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\StatsController;

/*
|--------------------------------------------------------------------------
| Public Routes (Auth)
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Public Browse Routes
|--------------------------------------------------------------------------
*/

Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/{project}', [ProjectController::class, 'show']);

Route::get('/freelancers', [FreelancerController::class, 'index']);
Route::get('/freelancers/{id}', [FreelancerController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Protected Routes (Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    /*
    |--------------------------------
    | Auth
    |--------------------------------
    */
    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------
    | Projects
    |--------------------------------
    */
    Route::post('/projects', [ProjectController::class, 'store']);
    Route::put('/projects/{project}', [ProjectController::class, 'update']);

    /*
    |--------------------------------
    | Bids
    |--------------------------------
    */
    Route::post('/bids', [BidController::class, 'store']);
    Route::get('/bids/{bid}', [BidController::class, 'show']);

    /*
    | Accept / Reject bid (logic inside service)
    */
    Route::post('/bids/{bid}/accept', [BidController::class, 'accept'] ?? null);
    Route::post('/bids/{bid}/reject', [BidController::class, 'reject'] ?? null);

    /*
    |--------------------------------
    | Profile
    |--------------------------------
    */
    Route::put('/profile', [ProfileController::class, 'update']);

    /*
    |--------------------------------
    | Stats (Dashboard)
    |--------------------------------
    */
    Route::get('/stats', [StatsController::class, 'index']);
});