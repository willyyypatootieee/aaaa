<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfilePhotoController;
use Illuminate\Support\Facades\Route;

Route::get('/', PortfolioController::class)->name('home');
Route::get('/profile-photo/{filename}', ProfilePhotoController::class)
    ->where('filename', '[A-Za-z0-9]+\.(png|jpg|jpeg)')->name('profile.photo');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:3,1')->name('contact.store');
Route::get('/admin/login', [SessionController::class, 'create'])->middleware('guest')->name('login');
Route::post('/admin/login', [SessionController::class, 'store'])->middleware(['guest', 'throttle:5,1'])->name('login.store');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:manage-cv'])->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
    Route::match(['PUT', 'PATCH'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::resource('skills', SkillController::class)->except(['index', 'show']);
    Route::resource('experiences', ExperienceController::class)->except(['index', 'show']);
    Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
});
