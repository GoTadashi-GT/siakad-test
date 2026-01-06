@extends('layouts.dashboard')

@section('role', 'Admin Portal')
@section('user-initials', 'AD')
@section('user-name', 'Administrator')
@section('user-role', 'System Admin')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'System overview and management')

@section('sidebar-menu')
<a href="/admin/dashboard" class="sidebar-item active">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
    </svg>
    Dashboard
</a>
<a href="/admin/users" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
    </svg>
    User Management
</a>
<a href="/admin/master-data" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
    </svg>
    Master Data
</a>
<a href="/admin/curriculum" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
    </svg>
    Curriculum
</a>
<a href="/admin/system" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
    </svg>
    System Settings
</a>
<a href="/admin/announcements" class="sidebar-item">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
    </svg>
    Announcements
</a>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="card p-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-blue flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Total Users</p>
                <h3 class="text-2xl font-bold text-slate-800">1,458</h3>
            </div>
        </div>
    </div>
    <div class="card p-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-green flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Active Users</p>
                <h3 class="text-2xl font-bold text-slate-800">1,420</h3>
            </div>
        </div>
    </div>
    <div class="card p-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-amber flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Classes</p>
                <h3 class="text-2xl font-bold text-slate-800">42</h3>
            </div>
        </div>
    </div>
    <div class="card p-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-purple flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Subjects</p>
                <h3 class="text-2xl font-bold text-slate-800">18</h3>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card p-6 mb-8">
    <h3 class="text-lg font-bold text-slate-800 mb-4">Quick Actions</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="/admin/users/create" class="p-4 rounded-xl bg-blue-50 hover:bg-blue-100 transition-colors text-center group">
            <div class="w-12 h-12 rounded-xl bg-blue-500 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
            </div>
            <span class="font-medium text-slate-700 text-sm">Add User</span>
        </a>
        <a href="/admin/master-data" class="p-4 rounded-xl bg-green-50 hover:bg-green-100 transition-colors text-center group">
            <div class="w-12 h-12 rounded-xl bg-green-500 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
            </div>
            <span class="font-medium text-slate-700 text-sm">Add Class</span>
        </a>
        <a href="/admin/announcements/create" class="p-4 rounded-xl bg-amber-50 hover:bg-amber-100 transition-colors text-center group">
            <div class="w-12 h-12 rounded-xl bg-amber-500 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                </svg>
            </div>
            <span class="font-medium text-slate-700 text-sm">Announcement</span>
        </a>
        <a href="/admin/system" class="p-4 rounded-xl bg-purple-50 hover:bg-purple-100 transition-colors text-center group">
            <div class="w-12 h-12 rounded-xl bg-purple-500 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                </svg>
            </div>
            <span class="font-medium text-slate-700 text-sm">Backup</span>
        </a>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-8">
    <!-- Users by Role -->
    <div class="card p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-6">Users by Role</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-4 h-4 rounded-full bg-blue-500"></div>
                    <span class="text-slate-700">Students</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-32 h-2 bg-slate-100 rounded-full">
                        <div class="h-full bg-blue-500 rounded-full" style="width: 85%"></div>
                    </div>
                    <span class="font-semibold text-slate-800 w-12 text-right">1,245</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-4 h-4 rounded-full bg-purple-500"></div>
                    <span class="text-slate-700">Parents</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-32 h-2 bg-slate-100 rounded-full">
                        <div class="h-full bg-purple-500 rounded-full" style="width: 10%"></div>
                    </div>
                    <span class="font-semibold text-slate-800 w-12 text-right">120</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-4 h-4 rounded-full bg-green-500"></div>
                    <span class="text-slate-700">Teachers</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-32 h-2 bg-slate-100 rounded-full">
                        <div class="h-full bg-green-500 rounded-full" style="width: 5%"></div>
                    </div>
                    <span class="font-semibold text-slate-800 w-12 text-right">68</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-4 h-4 rounded-full bg-amber-500"></div>
                    <span class="text-slate-700">Principals</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-32 h-2 bg-slate-100 rounded-full">
                        <div class="h-full bg-amber-500 rounded-full" style="width: 1%"></div>
                    </div>
                    <span class="font-semibold text-slate-800 w-12 text-right">3</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-4 h-4 rounded-full bg-rose-500"></div>
                    <span class="text-slate-700">Admins</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-32 h-2 bg-slate-100 rounded-full">
                        <div class="h-full bg-rose-500 rounded-full" style="width: 1%"></div>
                    </div>
                    <span class="font-semibold text-slate-800 w-12 text-right">2</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="card p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-6">System Activity Log</h3>
        <div class="space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm text-slate-800">New student <strong>Budi Santoso</strong> registered</p>
                    <p class="text-xs text-slate-500">2 minutes ago</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm text-slate-800">Curriculum settings updated</p>
                    <p class="text-xs text-slate-500">15 minutes ago</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm text-slate-800">Announcement posted: <strong>Mid-term Exam Schedule</strong></p>
                    <p class="text-xs text-slate-500">1 hour ago</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm text-slate-800">System backup completed</p>
                    <p class="text-xs text-slate-500">3 hours ago</p>
                </div>
            </div>
        </div>
        <a href="/admin/system" class="block text-center text-primary-600 text-sm font-medium mt-4">View All Logs</a>
    </div>
</div>

<!-- Recent Users -->
<div class="card p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-slate-800">Recent Users</h3>
        <a href="/admin/users" class="text-primary-600 hover:text-primary-700 text-sm font-medium">View All</a>
    </div>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-semibold text-sm">AS</div>
                        Ahmad Santoso
                    </td>
                    <td>ahmad@student.siakad.id</td>
                    <td><span class="badge badge-info">Student</span></td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td>
                        <button class="btn btn-ghost text-sm py-1 px-2">Edit</button>
                        <button class="btn btn-ghost text-sm py-1 px-2 text-red-600">Disable</button>
                    </td>
                </tr>
                <tr>
                    <td class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-semibold text-sm">SA</div>
                        Siti Aminah
                    </td>
                    <td>siti@teacher.siakad.id</td>
                    <td><span class="badge" style="background:#d1fae5;color:#065f46;">Teacher</span></td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td>
                        <button class="btn btn-ghost text-sm py-1 px-2">Edit</button>
                        <button class="btn btn-ghost text-sm py-1 px-2 text-red-600">Disable</button>
                    </td>
                </tr>
                <tr>
                    <td class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 font-semibold text-sm">SJ</div>
                        Sutrisno Jaya
                    </td>
                    <td>sutrisno@parent.siakad.id</td>
                    <td><span class="badge" style="background:#ede9fe;color:#5b21b6;">Parent</span></td>
                    <td><span class="badge badge-success">Active</span></td>
                    <td>
                        <button class="btn btn-ghost text-sm py-1 px-2">Edit</button>
                        <button class="btn btn-ghost text-sm py-1 px-2 text-red-600">Disable</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
