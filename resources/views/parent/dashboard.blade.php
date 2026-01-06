@extends('layouts.dashboard')

@section('role', 'Parent Portal')
@section('user-initials', 'SJ')
@section('user-name', 'Sutrisno Jaya')
@section('user-role', 'Parent')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Monitor your children\'s academic progress')

@section('sidebar-menu')
<a href="/parent/dashboard" class="sidebar-item active">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
    </svg>
    Dashboard
</a>
<a href="/parent/grades" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
    </svg>
    Grades
</a>
<a href="/parent/attendance" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    Attendance
</a>
<a href="/parent/messages" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
    </svg>
    Messages
</a>
<a href="/parent/payments" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
    </svg>
    Payments
</a>
@endsection

@section('content')
<!-- Child Selector -->
<div class="mb-8">
    <div class="card p-4">
        <div class="flex items-center gap-4 flex-wrap">
            <span class="text-sm font-medium text-slate-600">Select Child:</span>
            <div class="flex gap-2">
                <button class="flex items-center gap-3 px-4 py-2 rounded-xl bg-primary-100 border-2 border-primary-500 text-primary-700">
                    <div class="w-8 h-8 rounded-full bg-primary-500 flex items-center justify-center text-white font-semibold text-sm">AS</div>
                    <div class="text-left">
                        <div class="font-semibold text-sm">Ahmad Santoso</div>
                        <div class="text-xs text-primary-600">XII IPA 1</div>
                    </div>
                </button>
                <button class="flex items-center gap-3 px-4 py-2 rounded-xl bg-slate-50 border-2 border-transparent hover:border-slate-300 text-slate-700">
                    <div class="w-8 h-8 rounded-full bg-slate-400 flex items-center justify-center text-white font-semibold text-sm">NS</div>
                    <div class="text-left">
                        <div class="font-semibold text-sm">Nadia Santoso</div>
                        <div class="text-xs text-slate-500">IX-2</div>
                    </div>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Alert -->
<div class="mb-8 p-4 rounded-xl bg-amber-50 border border-amber-200 flex items-start gap-4">
    <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
        </svg>
    </div>
    <div class="flex-1">
        <h4 class="font-semibold text-amber-800">Payment Reminder</h4>
        <p class="text-sm text-amber-700">Tuition fee for January 2026 is due on January 10. Amount: Rp 2,500,000</p>
    </div>
    <a href="/parent/payments" class="btn btn-primary text-sm py-2">Pay Now</a>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- GPA Card -->
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-blue rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-blue flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Current GPA</p>
                <h3 class="text-2xl font-bold text-slate-800">3.75</h3>
            </div>
        </div>
    </div>
    
    <!-- Attendance Card -->
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-green rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-green flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Attendance</p>
                <h3 class="text-2xl font-bold text-slate-800">95%</h3>
            </div>
        </div>
    </div>
    
    <!-- Rank Card -->
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-amber rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-amber flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Class Rank</p>
                <h3 class="text-2xl font-bold text-slate-800">5 / 32</h3>
            </div>
        </div>
    </div>
    
    <!-- Payment Card -->
    <div class="card p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 stat-card-rose rounded-full opacity-10 -mr-8 -mt-8"></div>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-rose flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Payment Due</p>
                <h3 class="text-2xl font-bold text-rose-600">Rp 2.5M</h3>
            </div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <!-- Grade Overview -->
    <div class="card p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-800">Grade Overview</h3>
            <a href="/parent/grades" class="text-primary-600 hover:text-primary-700 text-sm font-medium">View Details</a>
        </div>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                    <span class="text-sm text-slate-700">Mathematics</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-32 h-2 bg-slate-100 rounded-full">
                        <div class="h-full bg-blue-500 rounded-full" style="width: 92%"></div>
                    </div>
                    <span class="text-sm font-semibold text-slate-800 w-8">92</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                    <span class="text-sm text-slate-700">Physics</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-32 h-2 bg-slate-100 rounded-full">
                        <div class="h-full bg-green-500 rounded-full" style="width: 88%"></div>
                    </div>
                    <span class="text-sm font-semibold text-slate-800 w-8">88</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                    <span class="text-sm text-slate-700">Chemistry</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-32 h-2 bg-slate-100 rounded-full">
                        <div class="h-full bg-amber-500 rounded-full" style="width: 85%"></div>
                    </div>
                    <span class="text-sm font-semibold text-slate-800 w-8">85</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-purple-500"></div>
                    <span class="text-sm text-slate-700">English</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-32 h-2 bg-slate-100 rounded-full">
                        <div class="h-full bg-purple-500 rounded-full" style="width: 90%"></div>
                    </div>
                    <span class="text-sm font-semibold text-slate-800 w-8">90</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-rose-500"></div>
                    <span class="text-sm text-slate-700">Biology</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-32 h-2 bg-slate-100 rounded-full">
                        <div class="h-full bg-rose-500 rounded-full" style="width: 87%"></div>
                    </div>
                    <span class="text-sm font-semibold text-slate-800 w-8">87</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Attendance This Month -->
    <div class="card p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-800">Attendance - January 2026</h3>
            <a href="/parent/attendance" class="text-primary-600 hover:text-primary-700 text-sm font-medium">Full Record</a>
        </div>
        <div class="grid grid-cols-4 gap-4 mb-6">
            <div class="text-center p-4 rounded-xl bg-green-50">
                <div class="text-2xl font-bold text-green-600">18</div>
                <div class="text-xs text-green-700">Present</div>
            </div>
            <div class="text-center p-4 rounded-xl bg-amber-50">
                <div class="text-2xl font-bold text-amber-600">1</div>
                <div class="text-xs text-amber-700">Sick</div>
            </div>
            <div class="text-center p-4 rounded-xl bg-blue-50">
                <div class="text-2xl font-bold text-blue-600">0</div>
                <div class="text-xs text-blue-700">Permission</div>
            </div>
            <div class="text-center p-4 rounded-xl bg-red-50">
                <div class="text-2xl font-bold text-red-600">0</div>
                <div class="text-xs text-red-700">Absent</div>
            </div>
        </div>
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 rounded-lg bg-amber-50">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-slate-800 text-sm">January 3, 2026</p>
                        <p class="text-xs text-slate-500">Sick Leave - Fever</p>
                    </div>
                </div>
                <span class="badge badge-warning">Sick</span>
            </div>
        </div>
    </div>
</div>

<!-- Recent Messages -->
<div class="card p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-slate-800">Messages from Teachers</h3>
        <a href="/parent/messages" class="text-primary-600 hover:text-primary-700 text-sm font-medium">View All</a>
    </div>
    <div class="space-y-4">
        <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 hover:bg-slate-100 transition-colors cursor-pointer">
            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                <span class="text-green-600 font-semibold">SA</span>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-1">
                    <h4 class="font-semibold text-slate-800">Mrs. Siti Aminah</h4>
                    <span class="text-xs text-slate-500">2 hours ago</span>
                </div>
                <p class="text-sm text-slate-500">Mathematics Teacher</p>
                <p class="text-sm text-slate-700 mt-2 truncate">Ahmad is doing very well in class. Keep up the excellent performance!</p>
            </div>
            <span class="w-2 h-2 rounded-full bg-primary-500 flex-shrink-0 mt-2"></span>
        </div>
        
        <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 hover:bg-slate-100 transition-colors cursor-pointer">
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                <span class="text-blue-600 font-semibold">BH</span>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-1">
                    <h4 class="font-semibold text-slate-800">Mr. Budi Hartono</h4>
                    <span class="text-xs text-slate-500">Yesterday</span>
                </div>
                <p class="text-sm text-slate-500">Physics Teacher</p>
                <p class="text-sm text-slate-700 mt-2 truncate">Please remind Ahmad to submit the lab report by Friday.</p>
            </div>
        </div>
    </div>
</div>
@endsection
