@extends('layouts.dashboard')

@section('role', 'Student Portal')
@section('user-initials', 'U')
@section('user-name', 'Student Name')
@section('user-role', 'Student')

@section('page-title', 'Assignments & Materials')
@section('page-subtitle', 'View assignments and download learning materials')

@section('sidebar-menu')
@include('student.partials.sidebar')
@endsection

@section('content')
<!-- Tabs -->
<div class="card mb-6">
    <div class="flex border-b">
        <button class="px-6 py-4 text-sm font-medium text-primary-600 border-b-2 border-primary-600">Assignments</button>
        <button class="px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-700">Materials</button>
    </div>
</div>

<!-- Filter -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <select class="input w-48">
            <option>All Subjects</option>
        </select>
        <select class="input w-40">
            <option>All Status</option>
            <option>Pending</option>
            <option>Submitted</option>
            <option>Graded</option>
            <option>Late</option>
        </select>
        <div class="flex-1"></div>
        <div class="relative">
            <input type="text" class="input w-64 pl-10" placeholder="Search assignments...">
            <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
    </div>
</div>

<!-- Assignments List -->
<div class="space-y-4">
    <!-- Empty State -->
    <div class="card p-12 text-center">
        <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <h3 class="text-lg font-medium text-slate-800 mb-2">No Assignments Yet</h3>
        <p class="text-slate-500">When teachers assign work, it will appear here.</p>
    </div>
</div>

<!-- Upload Modal Template (Hidden) -->
<div id="uploadModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-2xl p-6 w-full max-w-lg mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-800">Submit Assignment</h3>
            <button class="p-2 rounded-lg hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="border-2 border-dashed border-slate-300 rounded-xl p-8 text-center mb-6">
            <svg class="w-12 h-12 mx-auto mb-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
            </svg>
            <p class="text-slate-600 mb-2">Drag and drop your file here, or</p>
            <button class="btn btn-secondary">Browse Files</button>
            <p class="text-xs text-slate-500 mt-2">Max file size: 10MB. Allowed: PDF, DOC, DOCX, JPG, PNG</p>
        </div>
        <div class="flex gap-3">
            <button class="btn btn-secondary flex-1">Cancel</button>
            <button class="btn btn-primary flex-1">Submit</button>
        </div>
    </div>
</div>
@endsection
