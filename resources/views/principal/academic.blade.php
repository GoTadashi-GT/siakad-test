@extends('layouts.dashboard')

@section('role', 'Principal Portal')
@section('user-initials', 'P')
@section('user-name', 'Principal Name')
@section('user-role', 'Principal')

@section('page-title', 'Academic Monitoring')
@section('page-subtitle', 'Monitor school-wide academic performance')

@section('sidebar-menu')
@include('principal.partials.sidebar')
@endsection

@section('content')
<!-- Filters -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <select class="input w-48">
            <option>All Grades</option>
            <option>Grade X</option>
            <option>Grade XI</option>
            <option>Grade XII</option>
        </select>
        <select class="input w-48">
            <option>All Subjects</option>
        </select>
        <select class="input w-48">
            <option>Semester 2 (2025/2026)</option>
        </select>
        <div class="flex-1"></div>
        <button class="btn btn-secondary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
            </svg>
            Export Report
        </button>
    </div>
</div>

<!-- Stats Overview -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-primary-600">-</h3>
        <p class="text-slate-500 text-sm">Average GPA</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-green-600">-%</h3>
        <p class="text-slate-500 text-sm">Pass Rate</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-amber-600">-</h3>
        <p class="text-slate-500 text-sm">Total Students</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-purple-600">-</h3>
        <p class="text-slate-500 text-sm">Total Classes</p>
    </div>
</div>

<!-- Performance Table -->
<div class="card p-6 mb-8">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Class Performance Overview</h3>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Class</th>
                    <th>Homeroom Teacher</th>
                    <th class="text-center">Students</th>
                    <th class="text-center">Avg GPA</th>
                    <th class="text-center">Pass Rate</th>
                    <th class="text-center">Attendance</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="7" class="text-center py-8 text-slate-500">
                        No data available
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Charts -->
<div class="grid lg:grid-cols-2 gap-6">
    <div class="card p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-6">GPA Distribution</h3>
        <div class="chart-container">
            <canvas id="gpaChart"></canvas>
        </div>
    </div>
    <div class="card p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-6">Subject Performance</h3>
        <div class="chart-container">
            <canvas id="subjectChart"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script>
new Chart(document.getElementById('gpaChart'), {
    type: 'doughnut',
    data: {
        labels: ['A', 'B', 'C', 'D', 'E'],
        datasets: [{
            data: [],
            backgroundColor: ['#22c55e', '#3b82f6', '#f59e0b', '#f97316', '#ef4444']
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});

new Chart(document.getElementById('subjectChart'), {
    type: 'bar',
    data: {
        labels: [],
        datasets: [{
            label: 'Average Score',
            data: [],
            backgroundColor: '#3b82f6',
            borderRadius: 8
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, scales: { y: { min: 0, max: 100 } } }
});
</script>
@endpush
@endsection
