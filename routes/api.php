<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AcademyController;
use App\Http\Controllers\CourseController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/academy/{academy}/courses', [CourseController::class, 'index']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('academies', AcademyController::class);
    Route::apiResource('academies.courses', CourseController::class)->scoped();
    Route::get('/course/{course}/students', [CourseController::class, 'students']);
    Route::post('/courses/{course}/enroll/{student}', [CourseController::class, 'enroll']);
    Route::delete('/courses/{course}/unenroll/{student}', [CourseController::class, 'desenroll']);
});
