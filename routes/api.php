<?php


use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// This route will be accessible via: http://localhost:8000/api/student/profile
Route::get('/student/profile', [StudentController::class, 'getProfile']);
