@extends('layouts.dashboard')

@section('role', 'Teacher Portal')
@section('user-initials', 'T')
@section('user-name', 'Teacher Name')
@section('user-role', 'Teacher')

@section('page-title', 'Assignments')
@section('page-subtitle', 'Create and manage assignments')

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
            <option>All Status</option>
            <option>Active</option>
            <option>Closed</option>
            <option>Draft</option>
        </select>
        <div class="flex-1"></div>
        <button class="btn btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Create Assignment
        </button>
    </div>
</div>

<!-- Assignments List -->
<div class="card p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Assignment List</h3>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Class</th>
                    <th>Due Date</th>
                    <th class="text-center">Submissions</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="6" class="text-center py-8 text-slate-500">
                        <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        No assignments created yet
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
