<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProjectController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\CertificationController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CVController;
use App\Http\Controllers\ChatBotController;



// ==================== FRONTEND ROUTES ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
// CV Generation Routes
Route::get('/cv/download', [CVController::class, 'generate'])->name('cv.download');
Route::get('/cv/preview', [CVController::class, 'preview'])->name('cv.preview');
Route::post('/chatbot/send', [ChatBotController::class, 'sendMessage'])->name('chatbot.send');

// ==================== AUTH ROUTES ====================
require __DIR__.'/auth.php';

// ==================== PROFILE ROUTES ====================
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ==================== ADMIN DASHBOARD ROUTE ====================
Route::middleware(['auth'])->get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

// ==================== ADMIN RESOURCE ROUTES ====================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('projects', AdminProjectController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('skills', SkillController::class);
    Route::resource('experiences', ExperienceController::class);
    Route::resource('certifications', CertificationController::class);
    Route::resource('galleries', GalleryController::class);
    Route::resource('blogs', AdminBlogController::class);
    Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
});

// Redirect /admin to /dashboard
Route::middleware(['auth'])->get('/admin', function () {
    return redirect('/dashboard');
});