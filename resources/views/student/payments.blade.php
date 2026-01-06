@extends('layouts.dashboard')

@section('role', 'Student Portal')
@section('user-initials', 'U')
@section('user-name', 'Student Name')
@section('user-role', 'Student')

@section('page-title', 'Payments')
@section('page-subtitle', 'View payment status and invoices')

@section('sidebar-menu')
@include('student.partials.sidebar')
@endsection

@section('content')
<!-- Payment Summary -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="card p-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-green flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Total Paid</p>
                <h3 class="text-2xl font-bold text-green-600">Rp -</h3>
            </div>
        </div>
    </div>
    <div class="card p-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-amber flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Pending</p>
                <h3 class="text-2xl font-bold text-amber-600">Rp -</h3>
            </div>
        </div>
    </div>
    <div class="card p-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl stat-card-rose flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <div>
                <p class="text-slate-500 text-sm">Overdue</p>
                <h3 class="text-2xl font-bold text-rose-600">Rp -</h3>
            </div>
        </div>
    </div>
</div>

<!-- Payment Filter -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <select class="input w-48">
            <option>Academic Year 2025/2026</option>
            <option>Academic Year 2024/2025</option>
        </select>
        <select class="input w-40">
            <option>All Status</option>
            <option>Paid</option>
            <option>Pending</option>
            <option>Overdue</option>
        </select>
    </div>
</div>

<!-- Payment History -->
<div class="card p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Payment History</h3>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Invoice No.</th>
                    <th>Description</th>
                    <th>Due Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="6" class="text-center py-8 text-slate-500">
                        <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        No payment records found
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
