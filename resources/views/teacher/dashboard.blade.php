@extends('layouts.dashboard')

@section('role', 'Teacher Portal')
@section('user-initials', 'SA')
@section('user-name', 'Siti Aminah, S.Pd')
@section('user-role', 'Mathematics Teacher')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Manage your classes and student progress')

@section('sidebar-menu')
<a href="/teacher/dashboard" class="sidebar-item active">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
    </svg>
    Dashboard
</a>
<a href="/teacher/classes" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
    </svg>
    My Classes
</a>
<a href="/teacher/grades" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
    </svg>
    Grade Input
</a>
<a href="/teacher/attendance" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    Attendance
</a>
<a href="/teacher/assignments" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
    </svg>
    Assignments
</a>
<a href="/teacher/materials" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
    </svg>
    Materials
</a>
<a href="/teacher/messages" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
    </svg>
    Messages
</a>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Classes Card -->
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-blue rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-blue flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">My Classes</p>
                <h3 class="text-2xl font-bold text-slate-800">6</h3>
            </div>
        </div>
    </div>
    
    <!-- Students Card -->
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-green rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-green flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Total Students</p>
                <h3 class="text-2xl font-bold text-slate-800">186</h3>
            </div>
        </div>
    </div>
    
    <!-- Pending Tasks Card -->
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-amber rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-amber flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Pending Tasks</p>
                <h3 class="text-2xl font-bold text-amber-600">8</h3>
            </div>
        </div>
    </div>
    
    <!-- Submissions Card -->
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-purple rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-purple flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Submissions to Review</p>
                <h3 class="text-2xl font-bold text-slate-800">24</h3>
            </div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-8">
    <!-- Today's Schedule -->
    <div class="lg:col-span-2 card p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-800">Today's Teaching Schedule</h3>
            <span class="text-sm text-slate-500">Monday, January 5, 2026</span>
        </div>
        <div class="space-y-4">
            <div class="flex items-center gap-4 p-4 rounded-xl bg-green-50 border-l-4 border-green-500">
                <div class="w-16 text-center">
                    <div class="text-sm font-bold text-green-600">07:30</div>
                    <div class="text-xs text-slate-400">08:30</div>
                </div>
                <div class="flex-1">
                    <h4 class="font-semibold text-slate-800">XII IPA 1 - Mathematics</h4>
                    <p class="text-sm text-slate-500">Room 301 • 32 Students</p>
                </div>
                <span class="badge badge-success">Ongoing</span>
                <button class="btn btn-primary text-sm py-2">Take Attendance</button>
            </div>
            
            <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50">
                <div class="w-16 text-center">
                    <div class="text-sm font-bold text-slate-600">08:45</div>
                    <div class="text-xs text-slate-400">09:45</div>
                </div>
                <div class="flex-1">
                    <h4 class="font-semibold text-slate-800">XII IPA 2 - Mathematics</h4>
                    <p class="text-sm text-slate-500">Room 302 • 30 Students</p>
                </div>
                <span class="badge badge-info">Next</span>
            </div>
            
            <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50">
                <div class="w-16 text-center">
                    <div class="text-sm font-bold text-slate-600">10:00</div>
                    <div class="text-xs text-slate-400">11:00</div>
                </div>
                <div class="flex-1">
                    <h4 class="font-semibold text-slate-800">XI IPA 1 - Mathematics</h4>
                    <p class="text-sm text-slate-500">Room 201 • 34 Students</p>
                </div>
            </div>
            
            <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-50">
                <div class="w-16 text-center">
                    <div class="text-sm font-bold text-slate-600">13:00</div>
                    <div class="text-xs text-slate-400">14:00</div>
                </div>
                <div class="flex-1">
                    <h4 class="font-semibold text-slate-800">X IPA 1 - Mathematics</h4>
                    <p class="text-sm text-slate-500">Room 101 • 32 Students</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pending Tasks -->
    <div class="card p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-800">Pending Tasks</h3>
            <span class="badge badge-warning">8 tasks</span>
        </div>
        <div class="space-y-4">
            <div class="flex items-start gap-3 p-3 rounded-lg bg-red-50 border-l-4 border-red-500">
                <input type="checkbox" class="mt-1 w-4 h-4 rounded border-slate-300">
                <div>
                    <p class="font-medium text-slate-800 text-sm">Grade XII IPA 1 Exam</p>
                    <p class="text-xs text-red-600">Due: Today</p>
                </div>
            </div>
            
            <div class="flex items-start gap-3 p-3 rounded-lg bg-amber-50 border-l-4 border-amber-500">
                <input type="checkbox" class="mt-1 w-4 h-4 rounded border-slate-300">
                <div>
                    <p class="font-medium text-slate-800 text-sm">Submit XI IPA 1 Grades</p>
                    <p class="text-xs text-amber-600">Due: Tomorrow</p>
                </div>
            </div>
            
            <div class="flex items-start gap-3 p-3 rounded-lg bg-slate-50">
                <input type="checkbox" class="mt-1 w-4 h-4 rounded border-slate-300">
                <div>
                    <p class="font-medium text-slate-800 text-sm">Review homework submissions</p>
                    <p class="text-xs text-slate-500">Due: Jan 7</p>
                </div>
            </div>
            
            <div class="flex items-start gap-3 p-3 rounded-lg bg-slate-50">
                <input type="checkbox" class="mt-1 w-4 h-4 rounded border-slate-300">
                <div>
                    <p class="font-medium text-slate-800 text-sm">Prepare exam questions</p>
                    <p class="text-xs text-slate-500">Due: Jan 10</p>
                </div>
            </div>
            
            <div class="flex items-start gap-3 p-3 rounded-lg bg-slate-50">
                <input type="checkbox" class="mt-1 w-4 h-4 rounded border-slate-300">
                <div>
                    <p class="font-medium text-slate-800 text-sm">Upload lesson materials</p>
                    <p class="text-xs text-slate-500">Due: Jan 12</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- My Classes Overview -->
<div class="card p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-slate-800">My Classes</h3>
        <a href="/teacher/classes" class="text-primary-600 hover:text-primary-700 text-sm font-medium">Manage Classes</a>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        <a href="/teacher/classes/1" class="p-4 rounded-xl border-2 border-transparent bg-slate-50 hover:border-primary-500 hover:bg-primary-50 transition-all group">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-bold text-slate-800">XII IPA 1</h4>
                <span class="badge badge-success">Active</span>
            </div>
            <div class="flex items-center gap-4 text-sm text-slate-600">
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    32
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Avg: 85
                </span>
            </div>
        </a>
        
        <a href="/teacher/classes/2" class="p-4 rounded-xl border-2 border-transparent bg-slate-50 hover:border-primary-500 hover:bg-primary-50 transition-all group">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-bold text-slate-800">XII IPA 2</h4>
                <span class="badge badge-success">Active</span>
            </div>
            <div class="flex items-center gap-4 text-sm text-slate-600">
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    30
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Avg: 82
                </span>
            </div>
        </a>
        
        <a href="/teacher/classes/3" class="p-4 rounded-xl border-2 border-transparent bg-slate-50 hover:border-primary-500 hover:bg-primary-50 transition-all group">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-bold text-slate-800">XI IPA 1</h4>
                <span class="badge badge-success">Active</span>
            </div>
            <div class="flex items-center gap-4 text-sm text-slate-600">
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    34
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Avg: 78
                </span>
            </div>
        </a>
        
        <a href="/teacher/classes/4" class="p-4 rounded-xl border-2 border-transparent bg-slate-50 hover:border-primary-500 hover:bg-primary-50 transition-all group">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-bold text-slate-800">XI IPA 2</h4>
                <span class="badge badge-success">Active</span>
            </div>
            <div class="flex items-center gap-4 text-sm text-slate-600">
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    32
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Avg: 80
                </span>
            </div>
        </a>
        
        <a href="/teacher/classes/5" class="p-4 rounded-xl border-2 border-transparent bg-slate-50 hover:border-primary-500 hover:bg-primary-50 transition-all group">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-bold text-slate-800">X IPA 1</h4>
                <span class="badge badge-success">Active</span>
            </div>
            <div class="flex items-center gap-4 text-sm text-slate-600">
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    32
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Avg: 76
                </span>
            </div>
        </a>
        
        <a href="/teacher/classes/6" class="p-4 rounded-xl border-2 border-transparent bg-slate-50 hover:border-primary-500 hover:bg-primary-50 transition-all group">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-bold text-slate-800">X IPA 2</h4>
                <span class="badge badge-success">Active</span>
            </div>
            <div class="flex items-center gap-4 text-sm text-slate-600">
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    26
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Avg: 79
                </span>
            </div>
        </a>
    </div>
</div>

<!-- Recent Submissions -->
<div class="card p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-slate-800">Recent Submissions</h3>
        <a href="/teacher/assignments" class="text-primary-600 hover:text-primary-700 text-sm font-medium">View All</a>
    </div>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Assignment</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-600 font-semibold text-sm">AS</div>
                        Ahmad Santoso
                    </td>
                    <td>XII IPA 1</td>
                    <td>Chapter 5 Exercises</td>
                    <td class="text-sm text-slate-500">2 hours ago</td>
                    <td><span class="badge badge-warning">Pending Review</span></td>
                    <td><button class="btn btn-secondary text-sm py-1 px-3">Review</button></td>
                </tr>
                <tr>
                    <td class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-semibold text-sm">DW</div>
                        Dewi Wulandari
                    </td>
                    <td>XII IPA 1</td>
                    <td>Chapter 5 Exercises</td>
                    <td class="text-sm text-slate-500">3 hours ago</td>
                    <td><span class="badge badge-warning">Pending Review</span></td>
                    <td><button class="btn btn-secondary text-sm py-1 px-3">Review</button></td>
                </tr>
                <tr>
                    <td class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 font-semibold text-sm">RH</div>
                        Rina Handayani
                    </td>
                    <td>XI IPA 1</td>
                    <td>Quadratic Equations Quiz</td>
                    <td class="text-sm text-slate-500">Yesterday</td>
                    <td><span class="badge badge-success">Graded</span></td>
                    <td><button class="btn btn-ghost text-sm py-1 px-3">View</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
