<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

// a. public
Route::post('/login', [AuthController::class, 'login']); 
Route::apiResource('user', UserController::class);

// b. protected
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']); 

    Route::apiResource('category', CategoryController::class);
    Route::apiResource('course', CourseController::class);
    Route::apiResource('assessment', AssessmentController::class);
    Route::apiResource('question', QuestionController::class);
    Route::apiResource('file', FileController::class);
    Route::apiResource('enrollment', EnrollmentController::class);
    Route::apiResource('score', ScoreController::class);
    Route::apiResource('certificate', CertificateController::class);
    Route::apiResource('payment', PaymentController::class);

    Route::apiResource('dashboard', DashboardController::class);
    Route::apiResource('report', ReportController::class);
});
