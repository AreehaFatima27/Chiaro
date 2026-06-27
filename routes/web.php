<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\JobController;
// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (only for logged-in users)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/skills', [SkillController::class, 'index'])->name('skills');
    Route::post('/skills/add', [SkillController::class, 'add'])->name('skills.add');
    Route::post('/skills/remove', [SkillController::class, 'remove'])->name('skills.remove');

    // Job routes
    Route::get('/jobs/{job_id}', [JobController::class, 'show'])->name('jobs.show');
    Route::post('/jobs/{job_id}/apply', [JobController::class, 'apply'])->name('jobs.apply');
});