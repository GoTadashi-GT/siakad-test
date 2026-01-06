@extends('layouts.dashboard')

@section('role', 'Parent Portal')
@section('user-initials', 'P')
@section('user-name', 'Parent Name')
@section('user-role', 'Parent')

@section('page-title', 'Grade Monitoring')
@section('page-subtitle', "Monitor your child's academic performance")

@section('sidebar-menu')
@include('parent.partials.sidebar')
@endsection

@section('content')
<!-- Child Selector -->
<div class="card p-4 mb-6">
    <div class="flex items-center gap-4 flex-wrap">
        <span class="text-sm font-medium text-slate-600">Select Child:</span>
        <select class="input w-64">
            <option>-- Select Child --</option>
        </select>
    </div>
</div>

<!-- Grade Summary -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-primary-600">-</h3>
        <p class="text-slate-500 text-sm">Current GPA</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-green-600">-</h3>
        <p class="text-slate-500 text-sm">Highest Score</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-amber-600">-</h3>
        <p class="text-slate-500 text-sm">Class Rank</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-slate-800">-</h3>
        <p class="text-slate-500 text-sm">Total Subjects</p>
    </div>
</div>

<!-- Grade Table -->
<div class="card p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-slate-800">Subject Grades</h3>
        <button class="btn btn-secondary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
            </svg>
            Download Report
        </button>
    </div>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Teacher</th>
                    <th class="text-center">Average</th>
                    <th class="text-center">Grade</th>
                    <th class="text-center">KKM</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="6" class="text-center py-8 text-slate-500">
                        Please select a child to view grades
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Performance Chart -->
<div class="card p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Performance Trend</h3>
    <div class="chart-container">
        <canvas id="performanceChart"></canvas>
    </div>
</div>

@push('scripts')
<script>
new Chart(document.getElementById('performanceChart'), {
    type: 'line',
    data: {
        labels: [],
        datasets: [{
            label: 'GPA',
            data: [],
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});
</script>
@endpush
@endsection
