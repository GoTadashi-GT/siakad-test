@extends('layouts.dashboard')

@section('role', 'Principal Portal')
@section('user-initials', 'P')
@section('user-name', 'Principal Name')
@section('user-role', 'Principal')

@section('page-title', 'Reports')
@section('page-subtitle', 'Generate and download reports')

@section('sidebar-menu')
@include('principal.partials.sidebar')
@endsection

@section('content')
<!-- Report Types -->
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="card p-6 hover:shadow-lg transition-shadow cursor-pointer group">
        <div class="w-12 h-12 rounded-xl stat-card-blue flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
        </div>
        <h3 class="font-bold text-slate-800 mb-2">Academic Report</h3>
        <p class="text-sm text-slate-500 mb-4">Overall academic performance by class and subject</p>
        <button class="btn btn-primary w-full">Generate PDF</button>
    </div>
    
    <div class="card p-6 hover:shadow-lg transition-shadow cursor-pointer group">
        <div class="w-12 h-12 rounded-xl stat-card-green flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h3 class="font-bold text-slate-800 mb-2">Attendance Report</h3>
        <p class="text-sm text-slate-500 mb-4">Student attendance statistics and trends</p>
        <button class="btn btn-primary w-full">Generate Excel</button>
    </div>
    
    <div class="card p-6 hover:shadow-lg transition-shadow cursor-pointer group">
        <div class="w-12 h-12 rounded-xl stat-card-amber flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
        </div>
        <h3 class="font-bold text-slate-800 mb-2">Teacher Report</h3>
        <p class="text-sm text-slate-500 mb-4">Teacher workload and performance summary</p>
        <button class="btn btn-primary w-full">Generate PDF</button>
    </div>
    
    <div class="card p-6 hover:shadow-lg transition-shadow cursor-pointer group">
        <div class="w-12 h-12 rounded-xl stat-card-purple flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h3 class="font-bold text-slate-800 mb-2">Financial Report</h3>
        <p class="text-sm text-slate-500 mb-4">Payment collection and outstanding balances</p>
        <button class="btn btn-primary w-full">Generate Excel</button>
    </div>
    
    <div class="card p-6 hover:shadow-lg transition-shadow cursor-pointer group">
        <div class="w-12 h-12 rounded-xl stat-card-rose flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
        </div>
        <h3 class="font-bold text-slate-800 mb-2">Student Report</h3>
        <p class="text-sm text-slate-500 mb-4">Student enrollment and demographics</p>
        <button class="btn btn-primary w-full">Generate PDF</button>
    </div>
    
    <div class="card p-6 border-2 border-dashed border-slate-200 flex items-center justify-center">
        <div class="text-center">
            <svg class="w-12 h-12 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            <p class="text-slate-500 text-sm">Custom Report</p>
        </div>
    </div>
</div>

<!-- Generated Reports -->
<div class="card p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Recent Reports</h3>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Report Name</th>
                    <th>Type</th>
                    <th>Generated</th>
                    <th>Size</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="5" class="text-center py-8 text-slate-500">
                        No reports generated yet
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
