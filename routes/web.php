<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Landing Page
Route::get('/', fn() => Inertia::render('Welcome'));

// Authentication
Route::get('/login', fn() => Inertia::render('auth/Login'));

// Student Routes
Route::prefix('student')->group(function () {
    Route::get('/dashboard', fn() => Inertia::render('student/Dashboard'));
    Route::get('/profile', fn() => Inertia::render('student/Profile'));
    Route::get('/schedule', fn() => Inertia::render('student/Schedule'));
    Route::get('/grades', fn() => Inertia::render('student/Grades'));
    Route::get('/attendance', fn() => Inertia::render('student/Attendance'));
    Route::get('/assignments', fn() => Inertia::render('student/Assignments'));
    Route::get('/payments', fn() => Inertia::render('student/Payments'));
});

// Parent Routes
Route::prefix('parent')->group(function () {
    Route::get('/dashboard', fn() => Inertia::render('parent/Dashboard'));
    Route::get('/grades', fn() => Inertia::render('parent/Grades'));
    Route::get('/attendance', fn() => Inertia::render('parent/Attendance'));
    Route::get('/messages', fn() => Inertia::render('parent/Messages'));
    Route::get('/payments', fn() => Inertia::render('parent/Payments'));
});

// Teacher Routes
Route::prefix('teacher')->group(function () {
    Route::get('/dashboard', fn() => Inertia::render('teacher/Dashboard'));
    Route::get('/classes', fn() => Inertia::render('teacher/Classes'));
    Route::get('/classes/{id}', fn() => Inertia::render('teacher/Classes'));
    Route::get('/grades', fn() => Inertia::render('teacher/Grades'));
    Route::get('/attendance', fn() => Inertia::render('teacher/Attendance'));
    Route::get('/assignments', fn() => Inertia::render('teacher/Assignments'));
    Route::get('/materials', fn() => Inertia::render('teacher/Materials'));
    Route::get('/messages', fn() => Inertia::render('teacher/Messages'));
});

// Principal Routes
Route::prefix('principal')->group(function () {
    Route::get('/dashboard', fn() => Inertia::render('principal/Dashboard'));
    Route::get('/academic', fn() => Inertia::render('principal/Academic'));
    Route::get('/reports', fn() => Inertia::render('principal/Reports'));
    Route::get('/approvals', fn() => Inertia::render('principal/Approvals'));
    Route::get('/teachers', fn() => Inertia::render('principal/Teachers'));
});

// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', fn() => Inertia::render('admin/Dashboard'));
    Route::get('/users', fn() => Inertia::render('admin/Users'));
    Route::get('/users/create', fn() => Inertia::render('admin/Users'));
    Route::get('/master-data', fn() => Inertia::render('admin/MasterData'));
    Route::get('/master-data/{type}', fn() => Inertia::render('admin/MasterData'));
    Route::get('/curriculum', fn() => Inertia::render('admin/Curriculum'));
    Route::get('/system', fn() => Inertia::render('admin/System'));
    Route::get('/announcements', fn() => Inertia::render('admin/Announcements'));
    Route::get('/announcements/create', fn() => Inertia::render('admin/Announcements'));
});
