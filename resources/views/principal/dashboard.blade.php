@extends('layouts.dashboard')

@section('role', 'Principal Portal')
@section('user-initials', 'DR')
@section('user-name', 'Dr. Rahmat Hidayat')
@section('user-role', 'School Principal')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'School-wide performance analytics')

@section('sidebar-menu')
<a href="/principal/dashboard" class="sidebar-item active">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
    </svg>
    Dashboard
</a>
<a href="/principal/academic" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
    </svg>
    Academic Monitoring
</a>
<a href="/principal/reports" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
    </svg>
    Reports
</a>
<a href="/principal/approvals" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    Approvals
</a>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-blue rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-blue flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Total Students</p>
                <h3 class="text-2xl font-bold text-slate-800">1,245</h3>
            </div>
        </div>
    </div>
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-green rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-green flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Total Teachers</p>
                <h3 class="text-2xl font-bold text-slate-800">68</h3>
            </div>
        </div>
    </div>
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-amber rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-amber flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.570-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.570-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">School GPA</p>
                <h3 class="text-2xl font-bold text-slate-800">3.42</h3>
            </div>
        </div>
    </div>
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-purple rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-purple flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Attendance Rate</p>
                <h3 class="text-2xl font-bold text-slate-800">94.5%</h3>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <div class="card p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-6">Performance by Grade</h3>
        <div class="chart-container"><canvas id="gradeChart"></canvas></div>
    </div>
    <div class="card p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-6">Attendance Trend</h3>
        <div class="chart-container"><canvas id="attendanceChart"></canvas></div>
    </div>
</div>

<!-- Approvals & Top Classes -->
<div class="grid lg:grid-cols-2 gap-6">
    <div class="card p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-800">Pending Approvals</h3>
            <span class="badge badge-warning">5</span>
        </div>
        <div class="space-y-3">
            <div class="p-4 rounded-xl bg-slate-50">
                <h4 class="font-semibold text-slate-800 text-sm">New Teacher Registration</h4>
                <p class="text-xs text-slate-500 mb-2">Request to hire Physics teacher</p>
                <div class="flex gap-2">
                    <button class="btn btn-primary text-xs py-1 px-3">Approve</button>
                    <button class="btn btn-secondary text-xs py-1 px-3">Review</button>
                </div>
            </div>
            <div class="p-4 rounded-xl bg-slate-50">
                <h4 class="font-semibold text-slate-800 text-sm">Curriculum Change</h4>
                <p class="text-xs text-slate-500 mb-2">Update KKM for Math XII</p>
                <div class="flex gap-2">
                    <button class="btn btn-primary text-xs py-1 px-3">Approve</button>
                    <button class="btn btn-secondary text-xs py-1 px-3">Review</button>
                </div>
            </div>
        </div>
    </div>
    <div class="card p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-6">Top Classes</h3>
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded bg-amber-100 flex items-center justify-center text-amber-600 font-bold">1</span>
                    <span class="font-medium">XII IPA 1</span>
                </div>
                <span class="text-green-600 font-bold">3.85</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded bg-slate-200 flex items-center justify-center text-slate-600 font-bold">2</span>
                    <span class="font-medium">XI IPA 2</span>
                </div>
                <span class="text-green-600 font-bold">3.72</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded bg-amber-700 flex items-center justify-center text-white font-bold">3</span>
                    <span class="font-medium">XII IPA 2</span>
                </div>
                <span class="text-green-600 font-bold">3.68</span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
new Chart(document.getElementById('gradeChart'), {
    type: 'bar',
    data: {
        labels: ['X IPA', 'X IPS', 'XI IPA', 'XI IPS', 'XII IPA', 'XII IPS'],
        datasets: [{
            data: [3.2, 3.1, 3.4, 3.2, 3.7, 3.3],
            backgroundColor: ['#3b82f6','#60a5fa','#10b981','#34d399','#f59e0b','#fbbf24'],
            borderRadius: 8
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { min: 0, max: 4 } } }
});
new Chart(document.getElementById('attendanceChart'), {
    type: 'line',
    data: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        datasets: [{ data: [96, 94, 95, 94.5], borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.1)', fill: true, tension: 0.4 }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { min: 80, max: 100 } } }
});
</script>
@endpush
@endsection
