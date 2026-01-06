@extends('layouts.dashboard')

@section('role', 'Student Portal')
@section('user-initials', 'U')
@section('user-name', 'Student Name')
@section('user-role', 'Student')

@section('page-title', 'Attendance Record')
@section('page-subtitle', 'Track your daily attendance')

@section('sidebar-menu')
@include('student.partials.sidebar')
@endsection

@section('content')
<!-- Attendance Summary Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
    <div class="card p-6 text-center">
        <div class="w-14 h-14 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-3">
            <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <h3 class="text-3xl font-bold text-green-600">-</h3>
        <p class="text-slate-500 text-sm">Present</p>
    </div>
    <div class="card p-6 text-center">
        <div class="w-14 h-14 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-3">
            <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </div>
        <h3 class="text-3xl font-bold text-amber-600">-</h3>
        <p class="text-slate-500 text-sm">Sick</p>
    </div>
    <div class="card p-6 text-center">
        <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-3">
            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
        </div>
        <h3 class="text-3xl font-bold text-blue-600">-</h3>
        <p class="text-slate-500 text-sm">Permission</p>
    </div>
    <div class="card p-6 text-center">
        <div class="w-14 h-14 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-3">
            <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </div>
        <h3 class="text-3xl font-bold text-red-600">-</h3>
        <p class="text-slate-500 text-sm">Absent</p>
    </div>
</div>

<!-- Attendance Percentage -->
<div class="card p-6 mb-8">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
        <h3 class="text-lg font-bold text-slate-800">Attendance Rate</h3>
        <select class="input w-40">
            <option>January 2026</option>
            <option>December 2025</option>
            <option>November 2025</option>
        </select>
    </div>
    <div class="flex items-center gap-4">
        <div class="flex-1">
            <div class="h-4 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-green-500 rounded-full" style="width: 0%"></div>
            </div>
        </div>
        <span class="text-2xl font-bold text-slate-800">--%</span>
    </div>
</div>

<!-- Calendar View -->
<div class="card p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-slate-800">Attendance Calendar</h3>
        <div class="flex items-center gap-2">
            <button class="p-2 rounded-lg hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <span class="font-medium text-slate-800 w-32 text-center">January 2026</span>
            <button class="p-2 rounded-lg hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
        </div>
    </div>
    
    <!-- Calendar Grid -->
    <div class="grid grid-cols-7 gap-2">
        <!-- Day Headers -->
        <div class="p-2 text-center text-sm font-semibold text-slate-500">Sun</div>
        <div class="p-2 text-center text-sm font-semibold text-slate-500">Mon</div>
        <div class="p-2 text-center text-sm font-semibold text-slate-500">Tue</div>
        <div class="p-2 text-center text-sm font-semibold text-slate-500">Wed</div>
        <div class="p-2 text-center text-sm font-semibold text-slate-500">Thu</div>
        <div class="p-2 text-center text-sm font-semibold text-slate-500">Fri</div>
        <div class="p-2 text-center text-sm font-semibold text-slate-500">Sat</div>
        
        <!-- Calendar Days Placeholder -->
        @for($i = 1; $i <= 31; $i++)
        <div class="aspect-square p-2 rounded-lg bg-slate-50 flex items-center justify-center text-sm text-slate-600 hover:bg-slate-100 cursor-pointer">
            {{ $i }}
        </div>
        @endfor
    </div>
</div>

<!-- Attendance History -->
<div class="card p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Attendance History</h3>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Day</th>
                    <th>Status</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="4" class="text-center py-8 text-slate-500">
                        <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        No attendance records found
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Legend -->
<div class="card p-4 mt-6">
    <div class="flex flex-wrap gap-6">
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded bg-green-500"></div>
            <span class="text-sm text-slate-600">Present</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded bg-amber-500"></div>
            <span class="text-sm text-slate-600">Sick</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded bg-blue-500"></div>
            <span class="text-sm text-slate-600">Permission</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded bg-red-500"></div>
            <span class="text-sm text-slate-600">Absent</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded bg-slate-300"></div>
            <span class="text-sm text-slate-600">Weekend/Holiday</span>
        </div>
    </div>
</div>
@endsection
