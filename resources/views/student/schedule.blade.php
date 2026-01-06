@extends('layouts.dashboard')

@section('role', 'Student Portal')
@section('user-initials', 'U')
@section('user-name', 'Student Name')
@section('user-role', 'Student')

@section('page-title', 'Class Schedule')
@section('page-subtitle', 'View your weekly class schedule')

@section('sidebar-menu')
@include('student.partials.sidebar')
@endsection

@section('content')
<!-- Schedule Controls -->
<div class="card p-4 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <button class="btn btn-primary">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Weekly View
            </button>
            <button class="btn btn-secondary">Daily View</button>
        </div>
        <div class="flex items-center gap-2">
            <button class="p-2 rounded-lg hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <span class="font-medium text-slate-800">January 2026</span>
            <button class="p-2 rounded-lg hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
        </div>
        <button class="btn btn-secondary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
            </svg>
            Export PDF
        </button>
    </div>
</div>

<!-- Weekly Schedule Table -->
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-slate-50">
                    <th class="p-4 text-left text-sm font-semibold text-slate-600 w-24">Time</th>
                    <th class="p-4 text-center text-sm font-semibold text-slate-600">Monday</th>
                    <th class="p-4 text-center text-sm font-semibold text-slate-600">Tuesday</th>
                    <th class="p-4 text-center text-sm font-semibold text-slate-600">Wednesday</th>
                    <th class="p-4 text-center text-sm font-semibold text-slate-600">Thursday</th>
                    <th class="p-4 text-center text-sm font-semibold text-slate-600">Friday</th>
                </tr>
            </thead>
            <tbody>
                <!-- Time Slot 1 -->
                <tr class="border-t">
                    <td class="p-4 text-sm text-slate-600 font-medium">07:30 - 08:30</td>
                    <td class="p-2">
                        <div class="p-3 rounded-lg bg-blue-50 border-l-4 border-blue-500 text-center">
                            <p class="font-semibold text-slate-800 text-sm">-</p>
                            <p class="text-xs text-slate-500">-</p>
                        </div>
                    </td>
                    <td class="p-2">
                        <div class="p-3 rounded-lg bg-green-50 border-l-4 border-green-500 text-center">
                            <p class="font-semibold text-slate-800 text-sm">-</p>
                            <p class="text-xs text-slate-500">-</p>
                        </div>
                    </td>
                    <td class="p-2">
                        <div class="p-3 rounded-lg bg-amber-50 border-l-4 border-amber-500 text-center">
                            <p class="font-semibold text-slate-800 text-sm">-</p>
                            <p class="text-xs text-slate-500">-</p>
                        </div>
                    </td>
                    <td class="p-2">
                        <div class="p-3 rounded-lg bg-purple-50 border-l-4 border-purple-500 text-center">
                            <p class="font-semibold text-slate-800 text-sm">-</p>
                            <p class="text-xs text-slate-500">-</p>
                        </div>
                    </td>
                    <td class="p-2">
                        <div class="p-3 rounded-lg bg-rose-50 border-l-4 border-rose-500 text-center">
                            <p class="font-semibold text-slate-800 text-sm">-</p>
                            <p class="text-xs text-slate-500">-</p>
                        </div>
                    </td>
                </tr>
                <!-- Time Slot 2 -->
                <tr class="border-t">
                    <td class="p-4 text-sm text-slate-600 font-medium">08:45 - 09:45</td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                </tr>
                <!-- Time Slot 3 -->
                <tr class="border-t">
                    <td class="p-4 text-sm text-slate-600 font-medium">10:00 - 11:00</td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                </tr>
                <!-- Break -->
                <tr class="border-t bg-slate-100">
                    <td class="p-4 text-sm text-slate-600 font-medium">11:00 - 11:15</td>
                    <td colspan="5" class="p-4 text-center text-slate-500 text-sm">Break</td>
                </tr>
                <!-- Time Slot 4 -->
                <tr class="border-t">
                    <td class="p-4 text-sm text-slate-600 font-medium">11:15 - 12:15</td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                </tr>
                <!-- Lunch -->
                <tr class="border-t bg-slate-100">
                    <td class="p-4 text-sm text-slate-600 font-medium">12:15 - 13:00</td>
                    <td colspan="5" class="p-4 text-center text-slate-500 text-sm">Lunch Break</td>
                </tr>
                <!-- Time Slot 5 -->
                <tr class="border-t">
                    <td class="p-4 text-sm text-slate-600 font-medium">13:00 - 14:00</td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                    <td class="p-2"><div class="p-3 rounded-lg bg-slate-50 text-center text-slate-400 text-sm">-</div></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Legend -->
<div class="card p-4 mt-6">
    <h4 class="font-medium text-slate-800 mb-3">Subject Colors</h4>
    <div class="flex flex-wrap gap-4">
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded bg-blue-500"></div>
            <span class="text-sm text-slate-600">Mathematics</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded bg-green-500"></div>
            <span class="text-sm text-slate-600">Science</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded bg-amber-500"></div>
            <span class="text-sm text-slate-600">Languages</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded bg-purple-500"></div>
            <span class="text-sm text-slate-600">Social Studies</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-4 h-4 rounded bg-rose-500"></div>
            <span class="text-sm text-slate-600">Arts & PE</span>
        </div>
    </div>
</div>
@endsection
