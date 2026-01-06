@extends('layouts.dashboard')

@section('role', 'Principal Portal')
@section('user-initials', 'P')
@section('user-name', 'Principal Name')
@section('user-role', 'Principal')

@section('page-title', 'Teachers Overview')
@section('page-subtitle', 'View teacher information and performance')

@section('sidebar-menu')
@include('principal.partials.sidebar')
@endsection

@section('content')
<!-- Stats -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-primary-600">-</h3>
        <p class="text-slate-500 text-sm">Total Teachers</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-green-600">-</h3>
        <p class="text-slate-500 text-sm">Active</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-amber-600">-</h3>
        <p class="text-slate-500 text-sm">On Leave</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-purple-600">-</h3>
        <p class="text-slate-500 text-sm">Homeroom</p>
    </div>
</div>

<!-- Filters -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <select class="input w-48">
            <option>All Subjects</option>
        </select>
        <select class="input w-40">
            <option>All Status</option>
            <option>Active</option>
            <option>On Leave</option>
        </select>
        <div class="flex-1"></div>
        <div class="relative">
            <input type="text" class="input w-64 pl-10" placeholder="Search teacher...">
            <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
    </div>
</div>

<!-- Teachers Table -->
<div class="card p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Teacher List</h3>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Teacher</th>
                    <th>Subject</th>
                    <th>Classes</th>
                    <th class="text-center">Students</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="6" class="text-center py-8 text-slate-500">
                        No teachers found
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
