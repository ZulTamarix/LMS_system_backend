<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\QuestionController;


// a. public
Route::post('/login', [AuthController::class, 'login']); 

// b. protected
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']); 

    Route::apiResource('user', UserController::class);
    Route::apiResource('course', CourseController::class);
    Route::apiResource('assessment', AssessmentController::class);
    Route::apiResource('question', QuestionController::class);
});
