@extends('layouts.dashboard')

@section('role', 'Teacher Portal')
@section('user-initials', 'T')
@section('user-name', 'Teacher Name')
@section('user-role', 'Teacher')

@section('page-title', 'Attendance')
@section('page-subtitle', 'Record student attendance')

@section('sidebar-menu')
@include('teacher.partials.sidebar')
@endsection

@section('content')
<!-- Class & Date Selector -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <select class="input w-48">
            <option>-- Select Class --</option>
        </select>
        <input type="date" class="input w-48" value="{{ date('Y-m-d') }}">
        <div class="flex-1"></div>
        <button class="btn btn-primary" disabled>
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Save Attendance
        </button>
    </div>
</div>

<!-- Quick Actions -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <span class="text-sm text-slate-600">Quick Actions:</span>
        <button class="btn btn-secondary text-sm" disabled>Mark All Present</button>
        <button class="btn btn-secondary text-sm" disabled>Clear All</button>
    </div>
</div>

<!-- Attendance Table -->
<div class="card p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Student List</h3>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>NIS</th>
                    <th>Student Name</th>
                    <th class="text-center">Present</th>
                    <th class="text-center">Sick</th>
                    <th class="text-center">Permission</th>
                    <th class="text-center">Absent</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="8" class="text-center py-8 text-slate-500">
                        <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Select a class to record attendance
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Attendance Summary -->
<div class="card p-6 mt-6">
    <h3 class="text-lg font-bold text-slate-800 mb-4">Today's Summary</h3>
    <div class="grid md:grid-cols-4 gap-4">
        <div class="text-center p-4 bg-green-50 rounded-xl">
            <p class="text-3xl font-bold text-green-600">-</p>
            <p class="text-sm text-slate-500">Present</p>
        </div>
        <div class="text-center p-4 bg-amber-50 rounded-xl">
            <p class="text-3xl font-bold text-amber-600">-</p>
            <p class="text-sm text-slate-500">Sick</p>
        </div>
        <div class="text-center p-4 bg-blue-50 rounded-xl">
            <p class="text-3xl font-bold text-blue-600">-</p>
            <p class="text-sm text-slate-500">Permission</p>
        </div>
        <div class="text-center p-4 bg-red-50 rounded-xl">
            <p class="text-3xl font-bold text-red-600">-</p>
            <p class="text-sm text-slate-500">Absent</p>
        </div>
    </div>
</div>
@endsection
