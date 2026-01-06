@extends('layouts.dashboard')

@section('role', 'Parent Portal')
@section('user-initials', 'P')
@section('user-name', 'Parent Name')
@section('user-role', 'Parent')

@section('page-title', 'Attendance Monitoring')
@section('page-subtitle', "Monitor your child's attendance record")

@section('sidebar-menu')
@include('parent.partials.sidebar')
@endsection

@section('content')
<!-- Child Selector -->
<div class="card p-4 mb-6">
    <div class="flex items-center gap-4 flex-wrap">
        <span class="text-sm font-medium text-slate-600">Select Child:</span>
        <select class="input w-64">
            <option>-- Select Child --</option>
        </select>
        <select class="input w-40">
            <option>January 2026</option>
        </select>
    </div>
</div>

<!-- Attendance Summary -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-6 mb-8">
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-slate-800">--%</h3>
        <p class="text-slate-500 text-sm">Attendance Rate</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-green-600">-</h3>
        <p class="text-slate-500 text-sm">Present</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-amber-600">-</h3>
        <p class="text-slate-500 text-sm">Sick</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-blue-600">-</h3>
        <p class="text-slate-500 text-sm">Permission</p>
    </div>
    <div class="card p-6 text-center">
        <h3 class="text-3xl font-bold text-red-600">-</h3>
        <p class="text-slate-500 text-sm">Absent</p>
    </div>
</div>

<!-- Attendance History -->
<div class="card p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Attendance History</h3>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Day</th>
                    <th>Status</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="4" class="text-center py-8 text-slate-500">
                        Please select a child to view attendance
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
