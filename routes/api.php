<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EducationController;
use App\Http\Controllers\Api\ExperienceController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\Api\PersonalInfoController;
use App\Http\Controllers\Api\ResumeController;
use App\Http\Controllers\Api\SkillController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::middleware('auth:sanctum')->group(function(){
    Route::get('profile', [AuthController::class, 'profile']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::apiResource('resumes', ResumeController::class);
    Route::apiResource('resumes.educations', EducationController::class)->except('show');
    Route::apiResource('resumes.experiences', ExperienceController::class)->except('show');
    Route::apiResource('resumes.languages', LanguageController::class)->except('show');
    Route::apiResource('resumes.skills', SkillController::class)->except('show');
    // Personal Info belongs to User
    Route::post('personal-info',[PersonalInfoController::class, 'store']);

    Route::get('personal-info',[PersonalInfoController::class, 'show']);

    Route::put('personal-info',[PersonalInfoController::class, 'update']);

    Route::delete('personal-info',[PersonalInfoController::class, 'destroy']);
});
