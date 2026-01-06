@extends('layouts.dashboard')

@section('role', 'Student Portal')
@section('user-initials', 'U')
@section('user-name', 'Student Name')
@section('user-role', 'Student')

@section('page-title', 'Academic Grades')
@section('page-subtitle', 'View your academic performance and report cards')

@section('sidebar-menu')
@include('student.partials.sidebar')
@endsection

@section('content')
<!-- Semester Selector -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <select class="input w-48">
                <option>2025/2026 - Semester 2</option>
                <option>2025/2026 - Semester 1</option>
                <option>2024/2025 - Semester 2</option>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button class="btn btn-secondary">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Download Report Card
            </button>
        </div>
    </div>
</div>

<!-- Grade Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm">Current GPA</p>
                <h3 class="text-3xl font-bold text-slate-800">-</h3>
            </div>
            <div class="w-12 h-12 rounded-xl stat-card-blue flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm">Total Subjects</p>
                <h3 class="text-3xl font-bold text-slate-800">-</h3>
            </div>
            <div class="w-12 h-12 rounded-xl stat-card-green flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm">Highest Grade</p>
                <h3 class="text-3xl font-bold text-green-600">-</h3>
            </div>
            <div class="w-12 h-12 rounded-xl stat-card-amber flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm">Class Rank</p>
                <h3 class="text-3xl font-bold text-slate-800">-</h3>
            </div>
            <div class="w-12 h-12 rounded-xl stat-card-purple flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Grades Table -->
<div class="card p-6 mb-8">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Subject Grades</h3>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Teacher</th>
                    <th class="text-center">Assignment</th>
                    <th class="text-center">Quiz</th>
                    <th class="text-center">Mid-term</th>
                    <th class="text-center">Final</th>
                    <th class="text-center">Average</th>
                    <th class="text-center">Grade</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="8" class="text-center py-8 text-slate-500">
                        <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        No grade data available
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Grade Progress Chart -->
<div class="card p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Grade Progress</h3>
    <div class="chart-container">
        <canvas id="gradeProgressChart"></canvas>
    </div>
</div>

@push('scripts')
<script>
const ctx = document.getElementById('gradeProgressChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [],
        datasets: [{
            label: 'Average Score',
            data: [],
            backgroundColor: 'rgba(59, 130, 246, 0.8)',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { min: 0, max: 100, grid: { color: 'rgba(0,0,0,0.05)' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
@endsection
