<?php

use App\Http\Controllers\student\ScheduleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\student\GradesController;

Route::get('/ping', fn() => response()->json(['ok' => true]));

Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

// This route will be accessible via: http://localhost:8000/api/student/profile
Route::prefix('student')->group(
    function () {
        Route::get('/profile', [StudentController::class, 'getProfile']);
        Route::post('/profile/update', [StudentController::class, 'updateProfile']); // Route update data

        Route::middleware('auth:sanctum')->get('/grades', [GradesController::class, 'get_my_grades']);
        Route::get('/schedule', [ScheduleController::class, 'index']);

        Route::middleware('auth:sanctum')->get('/grades', [GradesController::class, 'get_my_grades']);
        Route::get('/schedule', [ScheduleController::class, 'index']);
    }
);
