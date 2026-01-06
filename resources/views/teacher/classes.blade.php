@extends('layouts.dashboard')

@section('role', 'Teacher Portal')
@section('user-initials', 'T')
@section('user-name', 'Teacher Name')
@section('user-role', 'Teacher')

@section('page-title', 'My Classes')
@section('page-subtitle', 'Manage your assigned classes')

@section('sidebar-menu')
@include('teacher.partials.sidebar')
@endsection

@section('content')
<!-- Class Filter -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <select class="input w-48">
            <option>All Grades</option>
            <option>Grade X</option>
            <option>Grade XI</option>
            <option>Grade XII</option>
        </select>
        <select class="input w-48">
            <option>Academic Year 2025/2026</option>
        </select>
        <div class="flex-1"></div>
        <div class="relative">
            <input type="text" class="input w-64 pl-10" placeholder="Search class...">
            <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
    </div>
</div>

<!-- Classes Grid -->
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Empty State -->
    <div class="md:col-span-2 lg:col-span-3 card p-12 text-center">
        <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
        <h3 class="text-lg font-medium text-slate-800 mb-2">No Classes Assigned</h3>
        <p class="text-slate-500">You don't have any classes assigned yet.</p>
    </div>
</div>
@endsection
