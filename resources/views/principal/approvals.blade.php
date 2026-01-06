@extends('layouts.dashboard')

@section('role', 'Principal Portal')
@section('user-initials', 'P')
@section('user-name', 'Principal Name')
@section('user-role', 'Principal')

@section('page-title', 'Approvals')
@section('page-subtitle', 'Review and approve pending requests')

@section('sidebar-menu')
@include('principal.partials.sidebar')
@endsection

@section('content')
<!-- Tabs -->
<div class="card mb-6">
    <div class="flex border-b overflow-x-auto">
        <button class="px-6 py-4 text-sm font-medium text-primary-600 border-b-2 border-primary-600 whitespace-nowrap">All Pending</button>
        <button class="px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-700 whitespace-nowrap">Teacher Requests</button>
        <button class="px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-700 whitespace-nowrap">Curriculum</button>
        <button class="px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-700 whitespace-nowrap">Events</button>
    </div>
</div>

<!-- Pending Approvals -->
<div class="space-y-4">
    <!-- Empty State -->
    <div class="card p-12 text-center">
        <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 class="text-lg font-medium text-slate-800 mb-2">All Caught Up!</h3>
        <p class="text-slate-500">No pending approvals at the moment.</p>
    </div>
</div>

<!-- Approval History -->
<div class="card p-6 mt-6">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Recent Approval History</h3>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Request</th>
                    <th>Type</th>
                    <th>Requested By</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="5" class="text-center py-8 text-slate-500">
                        No approval history
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
