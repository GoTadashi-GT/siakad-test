@extends('layouts.dashboard')

@section('role', 'Student Portal')
@section('user-initials', 'AS')
@section('user-name', 'Ahmad Santoso')
@section('user-role', 'Student - Class XII IPA 1')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome back, Ahmad! Here\'s your academic overview.')

@section('sidebar-menu')
<a href="/student/dashboard" class="sidebar-item active">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
    </svg>
    Dashboard
</a>
<a href="/student/profile" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
    </svg>
    Profile
</a>
<a href="/student/schedule" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
    </svg>
    Schedule
</a>
<a href="/student/grades" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
    </svg>
    Grades
</a>
<a href="/student/attendance" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    Attendance
</a>
<a href="/student/assignments" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
    </svg>
    Assignments
</a>
<a href="/student/payments" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
    </svg>
    Payments
</a>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- GPA Card -->
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-blue rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl stat-card-blue flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                </svg>
            </div>
            <span class="badge badge-success">+0.2</span>
        </div>
        <h3 class="text-3xl font-bold text-slate-800 mb-1">3.75</h3>
        <p class="text-slate-500 text-sm">Current GPA</p>
        <div class="mt-4 h-2 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full stat-card-blue rounded-full" style="width: 93.75%"></div>
        </div>
    </div>
    
    <!-- Attendance Card -->
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-green rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl stat-card-green flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <span class="badge badge-success">Excellent</span>
        </div>
        <h3 class="text-3xl font-bold text-slate-800 mb-1">95%</h3>
        <p class="text-slate-500 text-sm">Attendance Rate</p>
        <div class="mt-4 h-2 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full stat-card-green rounded-full" style="width: 95%"></div>
        </div>
    </div>
    
    <!-- Assignments Card -->
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-amber rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl stat-card-amber flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <span class="badge badge-warning">3 pending</span>
        </div>
        <h3 class="text-3xl font-bold text-slate-800 mb-1">12/15</h3>
        <p class="text-slate-500 text-sm">Assignments Completed</p>
        <div class="mt-4 h-2 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full stat-card-amber rounded-full" style="width: 80%"></div>
        </div>
    </div>
    
    <!-- Classes Card -->
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-purple rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-xl stat-card-purple flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <span class="badge badge-info">Today: 4</span>
        </div>
        <h3 class="text-3xl font-bold text-slate-800 mb-1">8</h3>
        <p class="text-slate-500 text-sm">Enrolled Subjects</p>
        <div class="mt-4 h-2 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full stat-card-purple rounded-full" style="width: 100%"></div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-8">
    <!-- Today's Schedule -->
    <div class="lg:col-span-2 card p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-800">Today's Schedule</h3>
            <a href="/student/schedule" class="text-primary-600 hover:text-primary-700 text-sm font-medium">View All</a>
        </div>
        <div class="space-y-4">
            <!-- Schedule Item 1 -->
            <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50 hover:bg-slate-100 transition-colors">
                <div class="w-16 text-center">
                    <div class="text-sm font-bold text-primary-600">07:30</div>
                    <div class="text-xs text-slate-400">08:30</div>
                </div>
                <div class="w-1 h-12 rounded-full stat-card-blue"></div>
                <div class="flex-1">
                    <h4 class="font-semibold text-slate-800">Mathematics</h4>
                    <p class="text-sm text-slate-500">Mrs. Siti Aminah • Room 301</p>
                </div>
                <span class="badge badge-success">Ongoing</span>
            </div>
            
            <!-- Schedule Item 2 -->
            <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50 hover:bg-slate-100 transition-colors">
                <div class="w-16 text-center">
                    <div class="text-sm font-bold text-slate-600">08:45</div>
                    <div class="text-xs text-slate-400">09:45</div>
                </div>
                <div class="w-1 h-12 rounded-full stat-card-green"></div>
                <div class="flex-1">
                    <h4 class="font-semibold text-slate-800">Physics</h4>
                    <p class="text-sm text-slate-500">Mr. Budi Hartono • Lab 2</p>
                </div>
                <span class="badge badge-info">Next</span>
            </div>
            
            <!-- Schedule Item 3 -->
            <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50 hover:bg-slate-100 transition-colors">
                <div class="w-16 text-center">
                    <div class="text-sm font-bold text-slate-600">10:00</div>
                    <div class="text-xs text-slate-400">11:00</div>
                </div>
                <div class="w-1 h-12 rounded-full stat-card-amber"></div>
                <div class="flex-1">
                    <h4 class="font-semibold text-slate-800">Chemistry</h4>
                    <p class="text-sm text-slate-500">Mrs. Dewi Lestari • Lab 1</p>
                </div>
                <span class="px-3 py-1 text-xs font-medium text-slate-500 bg-slate-200 rounded-full">Upcoming</span>
            </div>
            
            <!-- Schedule Item 4 -->
            <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50 hover:bg-slate-100 transition-colors">
                <div class="w-16 text-center">
                    <div class="text-sm font-bold text-slate-600">11:15</div>
                    <div class="text-xs text-slate-400">12:15</div>
                </div>
                <div class="w-1 h-12 rounded-full stat-card-purple"></div>
                <div class="flex-1">
                    <h4 class="font-semibold text-slate-800">English</h4>
                    <p class="text-sm text-slate-500">Mrs. Sarah Johnson • Room 205</p>
                </div>
                <span class="px-3 py-1 text-xs font-medium text-slate-500 bg-slate-200 rounded-full">Upcoming</span>
            </div>
        </div>
    </div>
    
    <!-- GPA Progress Ring -->
    <div class="card p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-6">Academic Progress</h3>
        <div class="flex flex-col items-center">
            <!-- Progress Ring -->
            <div class="relative w-48 h-48 mb-6">
                <svg class="progress-ring w-full h-full" viewBox="0 0 120 120">
                    <circle class="text-slate-100" stroke="currentColor" stroke-width="10" fill="transparent" r="52" cx="60" cy="60"/>
                    <circle class="progress-ring-circle text-primary-500" stroke="currentColor" stroke-width="10" fill="transparent" r="52" cx="60" cy="60" 
                        stroke-dasharray="326.73" stroke-dashoffset="20" stroke-linecap="round"/>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-4xl font-bold text-slate-800">3.75</span>
                    <span class="text-sm text-slate-500">GPA</span>
                </div>
            </div>
            
            <div class="w-full space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-600">Target GPA</span>
                    <span class="font-semibold text-slate-800">4.00</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-600">Last Semester</span>
                    <span class="font-semibold text-slate-800">3.55</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-600">Improvement</span>
                    <span class="font-semibold text-green-600">+0.20</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <!-- Recent Grades -->
    <div class="card p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-800">Recent Grades</h3>
            <a href="/student/grades" class="text-primary-600 hover:text-primary-700 text-sm font-medium">View All</a>
        </div>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-lg stat-card-blue flex items-center justify-center">
                        <span class="text-white font-bold text-sm">M</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800">Mathematics</h4>
                        <p class="text-xs text-slate-500">Mid-term Exam</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-xl font-bold text-green-600">92</span>
                    <p class="text-xs text-slate-500">A</p>
                </div>
            </div>
            
            <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-lg stat-card-green flex items-center justify-center">
                        <span class="text-white font-bold text-sm">P</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800">Physics</h4>
                        <p class="text-xs text-slate-500">Lab Report</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-xl font-bold text-green-600">88</span>
                    <p class="text-xs text-slate-500">A-</p>
                </div>
            </div>
            
            <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-lg stat-card-amber flex items-center justify-center">
                        <span class="text-white font-bold text-sm">C</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800">Chemistry</h4>
                        <p class="text-xs text-slate-500">Quiz 3</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-xl font-bold text-blue-600">85</span>
                    <p class="text-xs text-slate-500">B+</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Announcements -->
    <div class="card p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-800">Announcements</h3>
            <span class="badge badge-danger">3 New</span>
        </div>
        <div class="space-y-4">
            <div class="p-4 rounded-xl border-l-4 border-primary-500 bg-primary-50">
                <div class="flex items-start justify-between mb-2">
                    <h4 class="font-semibold text-slate-800">Mid-term Exam Schedule</h4>
                    <span class="text-xs text-slate-500">2h ago</span>
                </div>
                <p class="text-sm text-slate-600 mb-2">The mid-term examination will be held from January 15-20, 2026. Please prepare accordingly.</p>
                <span class="text-xs text-primary-600 font-medium">Academic Office</span>
            </div>
            
            <div class="p-4 rounded-xl border-l-4 border-amber-500 bg-amber-50">
                <div class="flex items-start justify-between mb-2">
                    <h4 class="font-semibold text-slate-800">Science Fair Registration</h4>
                    <span class="text-xs text-slate-500">1d ago</span>
                </div>
                <p class="text-sm text-slate-600 mb-2">Registration for the Annual Science Fair is now open. Deadline: January 10, 2026.</p>
                <span class="text-xs text-primary-600 font-medium">Science Department</span>
            </div>
            
            <div class="p-4 rounded-xl border-l-4 border-green-500 bg-green-50">
                <div class="flex items-start justify-between mb-2">
                    <h4 class="font-semibold text-slate-800">Library Hours Extended</h4>
                    <span class="text-xs text-slate-500">2d ago</span>
                </div>
                <p class="text-sm text-slate-600 mb-2">Library will be open until 8 PM during exam period for student convenience.</p>
                <span class="text-xs text-primary-600 font-medium">Library</span>
            </div>
        </div>
    </div>
</div>

<!-- Grade Chart -->
<div class="card p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-slate-800">Grade Progress</h3>
        <div class="flex gap-2">
            <button class="px-4 py-2 text-sm font-medium bg-primary-100 text-primary-700 rounded-lg">This Semester</button>
            <button class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg">Last Semester</button>
        </div>
    </div>
    <div class="chart-container">
        <canvas id="gradeChart"></canvas>
    </div>
</div>

@push('scripts')
<script>
    // Grade Progress Chart
    const ctx = document.getElementById('gradeChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
            datasets: [{
                label: 'GPA',
                data: [3.2, 3.4, 3.5, 3.6, 3.65, 3.75],
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#3b82f6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    min: 0,
                    max: 4,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
