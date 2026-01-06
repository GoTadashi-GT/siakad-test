@extends('layouts.dashboard')

@section('role', 'Student Portal')
@section('user-initials', 'U')
@section('user-name', 'Student Name')
@section('user-role', 'Student')

@section('page-title', 'My Profile')
@section('page-subtitle', 'View and manage your personal information')

@section('sidebar-menu')
@include('student.partials.sidebar')
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <!-- Profile Card -->
    <div class="card p-6">
        <div class="text-center mb-6">
            <div class="w-24 h-24 rounded-full bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center mx-auto mb-4">
                <span class="text-white text-3xl font-bold">U</span>
            </div>
            <h2 class="text-xl font-bold text-slate-800">Student Name</h2>
            <p class="text-slate-500">NIS: 2024001234</p>
            <span class="badge badge-info mt-2">Class XII IPA 1</span>
        </div>
        <div class="border-t pt-4">
            <button class="btn btn-secondary w-full">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Change Photo
            </button>
        </div>
    </div>
    
    <!-- Personal Information -->
    <div class="lg:col-span-2 space-y-6">
        <div class="card p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-6">Personal Information</h3>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Full Name</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">NISN</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Date of Birth</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Gender</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Religion</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Blood Type</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-600 mb-1">Address</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
            </div>
        </div>
        
        <!-- Contact Information -->
        <div class="card p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-slate-800">Contact Information</h3>
                <button class="btn btn-secondary text-sm py-2">Edit</button>
            </div>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Phone Number</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Email</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
            </div>
        </div>
        
        <!-- Parent/Guardian Information -->
        <div class="card p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-6">Parent/Guardian Information</h3>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Father's Name</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Father's Occupation</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Mother's Name</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Mother's Occupation</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Guardian Phone</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Guardian Email</label>
                    <p class="text-slate-800 font-medium">-</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
