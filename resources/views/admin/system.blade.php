@extends('layouts.dashboard')

@section('role', 'Admin Portal')
@section('user-initials', 'A')
@section('user-name', 'Administrator')
@section('user-role', 'System Admin')

@section('page-title', 'System Settings')
@section('page-subtitle', 'Configure system preferences and maintenance')

@section('sidebar-menu')
@include('admin.partials.sidebar')
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <!-- Settings Menu -->
    <div class="space-y-4">
        <div class="card p-4 hover:shadow-lg transition-shadow cursor-pointer bg-primary-50 border-2 border-primary-500">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-lg bg-primary-500 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="font-semibold text-slate-800">School Info</h4>
                    <p class="text-xs text-slate-500">Basic school information</p>
                </div>
            </div>
        </div>
        
        <div class="card p-4 hover:shadow-lg transition-shadow cursor-pointer">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-lg bg-slate-200 flex items-center justify-center">
                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="font-semibold text-slate-800">Backup & Restore</h4>
                    <p class="text-xs text-slate-500">Database backup management</p>
                </div>
            </div>
        </div>
        
        <div class="card p-4 hover:shadow-lg transition-shadow cursor-pointer">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-lg bg-slate-200 flex items-center justify-center">
                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="font-semibold text-slate-800">Activity Logs</h4>
                    <p class="text-xs text-slate-500">System activity history</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Settings Content -->
    <div class="lg:col-span-2 card p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-6">School Information</h3>
        <form class="space-y-6">
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">School Name</label>
                    <input type="text" class="input w-full" placeholder="Enter school name">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">NPSN</label>
                    <input type="text" class="input w-full" placeholder="Enter NPSN">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Address</label>
                    <textarea class="input w-full" rows="3" placeholder="Enter school address"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Phone</label>
                    <input type="text" class="input w-full" placeholder="Enter phone number">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                    <input type="email" class="input w-full" placeholder="Enter email">
                </div>
            </div>
            <div class="flex justify-end gap-4">
                <button type="button" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
