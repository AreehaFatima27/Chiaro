<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\RecruiterController;
use App\Http\Controllers\AdminController;

// Landing page
Route::get('/', function () {
    return view('landing');
});

// Auth routes — jobseeker
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Recruiter signup (public)
Route::get('/recruiter/register', [RecruiterController::class, 'showRegister'])->name('recruiter.register');
Route::post('/recruiter/register', [RecruiterController::class, 'register']);

// Jobseeker protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/skills', [SkillController::class, 'index'])->name('skills');
    Route::post('/skills/add', [SkillController::class, 'add'])->name('skills.add');
    Route::post('/skills/remove', [SkillController::class, 'remove'])->name('skills.remove');

    Route::get('/jobs/{job_id}', [JobController::class, 'show'])->name('jobs.show');
    Route::post('/jobs/{job_id}/apply', [JobController::class, 'apply'])->name('jobs.apply');

    Route::get('/applications', [JobController::class, 'myApplications'])->name('applications.mine');
    // Profile routes
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/basic', [\App\Http\Controllers\ProfileController::class, 'updateBasic'])->name('profile.basic');
    Route::post('/profile/education', [\App\Http\Controllers\ProfileController::class, 'addEducation'])->name('profile.education.add');
    Route::post('/profile/education/{education_id}/remove', [\App\Http\Controllers\ProfileController::class, 'removeEducation'])->name('profile.education.remove');
    Route::post('/profile/work', [\App\Http\Controllers\ProfileController::class, 'addWork'])->name('profile.work.add');
    Route::post('/profile/work/{work_id}/remove', [\App\Http\Controllers\ProfileController::class, 'removeWork'])->name('profile.work.remove');
    Route::get('/upgrade', [\App\Http\Controllers\UpgradeController::class, 'show'])->name('upgrade');
    Route::post('/upgrade/activate', [\App\Http\Controllers\UpgradeController::class, 'activate'])->name('upgrade.activate');
    Route::post('/upgrade/cancel', [\App\Http\Controllers\UpgradeController::class, 'cancel'])->name('upgrade.cancel');
});

// Recruiter protected routes
Route::middleware('auth')->prefix('recruiter')->name('recruiter.')->group(function () {
    Route::get('/dashboard', [RecruiterController::class, 'dashboard'])->name('dashboard');
    Route::get('/jobs/new', [RecruiterController::class, 'showPostJob'])->name('jobs.new');
    Route::post('/jobs', [RecruiterController::class, 'postJob'])->name('jobs.store');
    Route::get('/jobs/{job_id}/bench', [RecruiterController::class, 'bench'])->name('jobs.bench');
    Route::get('/jobs/{job_id}/applications', [RecruiterController::class, 'applications'])->name('jobs.applications');
    Route::post('/applications/{application_id}/status', [RecruiterController::class, 'updateApplicationStatus'])->name('applications.status');
});

// Admin protected routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/recruiters', [AdminController::class, 'pendingRecruiters'])->name('recruiters');
    Route::post('/recruiters/{user_id}/approve', [AdminController::class, 'approveRecruiter'])->name('recruiters.approve');
    Route::post('/recruiters/{user_id}/reject', [AdminController::class, 'rejectRecruiter'])->name('recruiters.reject');

    Route::get('/users', [AdminController::class, 'allUsers'])->name('users');
    Route::get('/jobs', [AdminController::class, 'allJobs'])->name('jobs');
    Route::get('/applications', [AdminController::class, 'allApplications'])->name('applications');
});