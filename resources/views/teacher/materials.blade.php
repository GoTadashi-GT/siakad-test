@extends('layouts.dashboard')

@section('role', 'Teacher Portal')
@section('user-initials', 'T')
@section('user-name', 'Teacher Name')
@section('user-role', 'Teacher')

@section('page-title', 'Learning Materials')
@section('page-subtitle', 'Upload and manage learning materials')

@section('sidebar-menu')
@include('teacher.partials.sidebar')
@endsection

@section('content')
<!-- Action Bar -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <select class="input w-48">
            <option>All Classes</option>
        </select>
        <select class="input w-40">
            <option>All Types</option>
            <option>Document</option>
            <option>Video</option>
            <option>Presentation</option>
        </select>
        <div class="flex-1"></div>
        <button class="btn btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
            </svg>
            Upload Material
        </button>
    </div>
</div>

<!-- Materials Grid -->
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Empty State -->
    <div class="md:col-span-2 lg:col-span-3 card p-12 text-center">
        <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
        </svg>
        <h3 class="text-lg font-medium text-slate-800 mb-2">No Materials Uploaded</h3>
        <p class="text-slate-500 mb-4">Start uploading learning materials for your students</p>
        <button class="btn btn-primary">Upload First Material</button>
    </div>
</div>
@endsection
