<?php

use Illuminate\Support\Facades\Route;

// Serve the React SPA for all routes
// The React Router handles client-side routing
Route::get('/{any?}', fn() => view('app'))->where('any', '.*');

// // Landing Page
// Route::get('/', fn() => view('welcome'));

// // Authentication
// Route::get('/login', fn() => view('auth.login'))->name('login');

// // Student Routes
// Route::prefix('student')->group(function () {
//     Route::get('/dashboard', fn() => view('student.dashboard'));
//     Route::get('/profile', fn() => view('student.profile'));
//     Route::get('/schedule', fn() => view('student.schedule'));
//     Route::get('/grades', fn() => view('student.grades'));
//     Route::get('/attendance', fn() => view('student.attendance'));
//     Route::get('/assignments', fn() => view('student.assignments'));
//     Route::get('/payments', fn() => view('student.payments'));
// });

// // Parent Routes
// Route::prefix('parent')->group(function () {
//     Route::get('/dashboard', fn() => view('parent.dashboard'));
//     Route::get('/grades', fn() => view('parent.grades'));
//     Route::get('/attendance', fn() => view('parent.attendance'));
//     Route::get('/messages', fn() => view('parent.messages'));
//     Route::get('/payments', fn() => view('parent.payments'));
// });

// // Teacher Routes
// Route::prefix('teacher')->group(function () {
//     Route::get('/dashboard', fn() => view('teacher.dashboard'));
//     Route::get('/classes', fn() => view('teacher.classes'));
//     Route::get('/classes/{id}', fn() => view('teacher.classes'));
//     Route::get('/grades', fn() => view('teacher.grades'));
//     Route::get('/attendance', fn() => view('teacher.attendance'));
//     Route::get('/assignments', fn() => view('teacher.assignments'));
//     Route::get('/materials', fn() => view('teacher.materials'));
//     Route::get('/messages', fn() => view('teacher.messages'));
// });

// // Principal Routes
// Route::prefix('principal')->group(function () {
//     Route::get('/dashboard', fn() => view('principal.dashboard'));
//     Route::get('/academic', fn() => view('principal.academic'));
//     Route::get('/reports', fn() => view('principal.reports'));
//     Route::get('/approvals', fn() => view('principal.approvals'));
//     Route::get('/teachers', fn() => view('principal.teachers'));
// });

// // Admin Routes
// Route::prefix('admin')->group(function () {
//     Route::get('/dashboard', fn() => view('admin.dashboard'));
//     Route::get('/users', fn() => view('admin.users'));
//     Route::get('/users/create', fn() => view('admin.users'));
//     Route::get('/master-data', fn() => view('admin.master-data'));
//     Route::get('/master-data/{type}', fn() => view('admin.master-data'));
//     Route::get('/curriculum', fn() => view('admin.curriculum'));
//     Route::get('/system', fn() => view('admin.system'));
//     Route::get('/announcements', fn() => view('admin.announcements'));
//     Route::get('/announcements/create', fn() => view('admin.announcements'));
// });
