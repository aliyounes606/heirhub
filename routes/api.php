<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{ProjectController, FreelancerController, BidController, StatsController, AuthController, ReviewController};

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware(['auth:sanctum'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{project}', [ProjectController::class, 'show']);
    Route::post('/projects', [ProjectController::class, 'store'])->middleware('role:client');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->middleware('role:client');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->middleware('role:client');

    Route::get('/freelancers', [FreelancerController::class, 'index']);
    Route::get('/freelancers/{freelancer}', [FreelancerController::class, 'show']);
    Route::patch('/admin/freelancers/{freelancer}/verify', [FreelancerController::class, 'verify'])->middleware('role:admin');

    Route::post('/bids', [BidController::class, 'store'])->middleware('verified.freelancer');
    Route::get('/bids/{bid}', [BidController::class, 'show']);
    Route::patch('/bids/{bid}/accept', [BidController::class, 'accept'])->middleware('role:client');
    Route::patch('/bids/{bid}/reject', [BidController::class, 'reject'])->middleware('role:client');

    Route::get('/admin/stats', StatsController::class)->middleware('role:admin');

    Route::put('/profile', [ProfileController::class, 'update'])->middleware('verified.freelancer');

    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::get('/reviews/{review}', [ReviewController::class, 'show']);
    Route::post('/reviews', [ReviewController::class, 'store']);
});