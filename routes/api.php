<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\student\GradesController;

Route::get('/ping', fn() => response()->json(['ok' => true]));

Route::post('/login', [AuthController::class, 'login']);

// This route will be accessible via: http://localhost:8000/api/student/profile
Route::prefix('student')->group(
    function () {
        Route::get('/profile', [StudentController::class, 'getProfile']);
    }
);
