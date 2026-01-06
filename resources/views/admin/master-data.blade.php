@extends('layouts.dashboard')

@section('role', 'Admin Portal')
@section('user-initials', 'A')
@section('user-name', 'Administrator')
@section('user-role', 'System Admin')

@section('page-title', 'Master Data')
@section('page-subtitle', 'Manage school master data')

@section('sidebar-menu')
@include('admin.partials.sidebar')
@endsection

@section('content')
<!-- Data Categories -->
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Academic Year -->
    <a href="/admin/master-data/academic-years" class="card p-6 hover:shadow-lg transition-shadow group">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-blue flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-slate-800">Academic Years</h3>
                <p class="text-sm text-slate-500">- records</p>
            </div>
        </div>
    </a>
    
    <!-- Classes -->
    <a href="/admin/master-data/classes" class="card p-6 hover:shadow-lg transition-shadow group">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-green flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-slate-800">Classes</h3>
                <p class="text-sm text-slate-500">- records</p>
            </div>
        </div>
    </a>
    
    <!-- Subjects -->
    <a href="/admin/master-data/subjects" class="card p-6 hover:shadow-lg transition-shadow group">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-amber flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-slate-800">Subjects</h3>
                <p class="text-sm text-slate-500">- records</p>
            </div>
        </div>
    </a>
    
    <!-- Rooms -->
    <a href="/admin/master-data/rooms" class="card p-6 hover:shadow-lg transition-shadow group">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-purple flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-slate-800">Rooms</h3>
                <p class="text-sm text-slate-500">- records</p>
            </div>
        </div>
    </a>
    
    <!-- Time Slots -->
    <a href="/admin/master-data/time-slots" class="card p-6 hover:shadow-lg transition-shadow group">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-rose flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-slate-800">Time Slots</h3>
                <p class="text-sm text-slate-500">- records</p>
            </div>
        </div>
    </a>
    
    <!-- Payment Types -->
    <a href="/admin/master-data/payment-types" class="card p-6 hover:shadow-lg transition-shadow group">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500 to-cyan-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-slate-800">Payment Types</h3>
                <p class="text-sm text-slate-500">- records</p>
            </div>
        </div>
    </a>
</div>
@endsection
