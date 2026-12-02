<?php

use App\Http\Controllers\Api\V1\ExperienceController;
use App\Http\Controllers\Api\V1\MessageController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\SkillController;
use Illuminate\Support\Facades\Route;

Route::apiResource('skills', SkillController::class);
Route::apiResource('experiences', ExperienceController::class);
Route::apiResource('messages', MessageController::class)->only(['index', 'show', 'update', 'destroy']);
Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
