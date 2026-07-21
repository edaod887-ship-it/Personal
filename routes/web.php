<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\ExperiencesController;
use App\Http\Controllers\EducationsController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\LanguagesController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\SkillsController;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/resume', [FrontController::class, 'resume'])->name('front.resume');
Route::get('/projects', [FrontController::class, 'projects'])->name('front.projects');
Route::get('/contact', [FrontController::class, 'contact'])->name('front.contact');
Route::post('/contact', [FrontController::class, 'contact_data']);

Route::prefix('dashboard')->middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/experiences', ExperiencesController::class);
    Route::resource('/educations', EducationsController::class);
    Route::resource('/skills', SkillsController::class);
    Route::resource('/languages', LanguagesController::class);
    Route::resource('/projects', ProjectsController::class);
    Route::resource('/messages', MessagesController::class);
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::put('/settings', [DashboardController::class, 'settings_data']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__ . '/auth.php';
