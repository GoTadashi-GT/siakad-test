@extends('layouts.dashboard')

@section('role', 'Teacher Portal')
@section('user-initials', 'T')
@section('user-name', 'Teacher Name')
@section('user-role', 'Teacher')

@section('page-title', 'Grade Input')
@section('page-subtitle', 'Enter and manage student grades')

@section('sidebar-menu')
@include('teacher.partials.sidebar')
@endsection

@section('content')
<!-- Class & Component Selector -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <select class="input w-48">
            <option>-- Select Class --</option>
        </select>
        <select class="input w-48">
            <option>-- Grade Component --</option>
            <option>Assignment</option>
            <option>Quiz</option>
            <option>Mid-term Exam</option>
            <option>Final Exam</option>
        </select>
        <select class="input w-48">
            <option>Semester 2 (2025/2026)</option>
        </select>
        <div class="flex-1"></div>
        <button class="btn btn-primary" disabled>
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Save Grades
        </button>
    </div>
</div>

<!-- Grade Input Table -->
<div class="card p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-slate-800">Student Grades</h3>
        <div class="flex gap-2">
            <button class="btn btn-secondary text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                </svg>
                Import
            </button>
            <button class="btn btn-secondary text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Export
            </button>
        </div>
    </div>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>NIS</th>
                    <th>Student Name</th>
                    <th class="text-center">Score</th>
                    <th class="text-center">Grade</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="6" class="text-center py-8 text-slate-500">
                        <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Select a class and grade component to enter grades
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Grade Statistics -->
<div class="card p-6 mt-6">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Grade Statistics</h3>
    <div class="grid md:grid-cols-4 gap-6">
        <div class="text-center p-4 bg-slate-50 rounded-xl">
            <p class="text-3xl font-bold text-slate-800">-</p>
            <p class="text-sm text-slate-500">Average</p>
        </div>
        <div class="text-center p-4 bg-green-50 rounded-xl">
            <p class="text-3xl font-bold text-green-600">-</p>
            <p class="text-sm text-slate-500">Highest</p>
        </div>
        <div class="text-center p-4 bg-red-50 rounded-xl">
            <p class="text-3xl font-bold text-red-600">-</p>
            <p class="text-sm text-slate-500">Lowest</p>
        </div>
        <div class="text-center p-4 bg-blue-50 rounded-xl">
            <p class="text-3xl font-bold text-blue-600">-</p>
            <p class="text-sm text-slate-500">Pass Rate</p>
        </div>
    </div>
</div>
@endsection
