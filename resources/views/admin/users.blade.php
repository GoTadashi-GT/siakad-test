@extends('layouts.dashboard')

@section('role', 'Admin Portal')
@section('user-initials', 'A')
@section('user-name', 'Administrator')
@section('user-role', 'System Admin')

@section('page-title', 'User Management')
@section('page-subtitle', 'Manage system users and roles')

@section('sidebar-menu')
@include('admin.partials.sidebar')
@endsection

@section('content')
<!-- Stats -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-6 mb-8">
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-primary-600">-</h3>
        <p class="text-slate-500 text-sm">Total Users</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-blue-600">-</h3>
        <p class="text-slate-500 text-sm">Students</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-green-600">-</h3>
        <p class="text-slate-500 text-sm">Teachers</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-purple-600">-</h3>
        <p class="text-slate-500 text-sm">Parents</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-amber-600">-</h3>
        <p class="text-slate-500 text-sm">Admins</p>
    </div>
</div>

<!-- Actions -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <select class="input w-40">
            <option>All Roles</option>
            <option>Student</option>
            <option>Teacher</option>
            <option>Parent</option>
            <option>Principal</option>
            <option>Admin</option>
        </select>
        <select class="input w-40">
            <option>All Status</option>
            <option>Active</option>
            <option>Inactive</option>
        </select>
        <div class="flex-1"></div>
        <div class="relative">
            <input type="text" class="input w-64 pl-10" placeholder="Search user...">
            <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
        <button class="btn btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
            </svg>
            Add User
        </button>
    </div>
</div>

<!-- Users Table -->
<div class="card p-6">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="6" class="text-center py-8 text-slate-500">
                        No users found
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
