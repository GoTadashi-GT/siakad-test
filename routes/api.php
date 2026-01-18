<?php

use App\Http\Controllers\student\ScheduleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\student\AttendanceController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\student\GradesController;

Route::get('/ping', fn() => response()->json(['ok' => true]));

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// This route will be accessible via: http://localhost:8000/api/student/profile
Route::prefix('student')->middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'getDashboardData']);

    // Route Profile (Sekarang aman dengan Sanctum)
    Route::get('/profile', [StudentController::class, 'getProfile']);
    Route::post('/profile/update', [StudentController::class, 'updateProfile']);

    // Route Akademik lainnya
    Route::get('/grades', [GradesController::class, 'get_my_grades']);
    Route::get('/schedule', [ScheduleController::class, 'index']);
    Route::get('/student/schedule', [StudentController::class, 'getSchedule']);
    Route::get('/attendance', [AttendanceController::class, 'get_my_attendance']);
});
