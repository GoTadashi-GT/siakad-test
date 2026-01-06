@extends('layouts.dashboard')

@section('role', 'Admin Portal')
@section('user-initials', 'A')
@section('user-name', 'Administrator')
@section('user-role', 'System Admin')

@section('page-title', 'Announcements')
@section('page-subtitle', 'Create and manage school announcements')

@section('sidebar-menu')
@include('admin.partials.sidebar')
@endsection

@section('content')
<!-- Actions -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <select class="input w-40">
            <option>All Status</option>
            <option>Published</option>
            <option>Draft</option>
            <option>Scheduled</option>
        </select>
        <select class="input w-48">
            <option>All Audiences</option>
            <option>Students</option>
            <option>Teachers</option>
            <option>Parents</option>
        </select>
        <div class="flex-1"></div>
        <button class="btn btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            New Announcement
        </button>
    </div>
</div>

<!-- Announcements List -->
<div class="card p-6">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Audience</th>
                    <th>Published</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="5" class="text-center py-8 text-slate-500">
                        <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                        </svg>
                        No announcements yet
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
