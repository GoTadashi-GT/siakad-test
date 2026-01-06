@extends('layouts.dashboard')

@section('role', 'Admin Portal')
@section('user-initials', 'A')
@section('user-name', 'Administrator')
@section('user-role', 'System Admin')

@section('page-title', 'Curriculum Settings')
@section('page-subtitle', 'Manage curriculum and grading settings')

@section('sidebar-menu')
@include('admin.partials.sidebar')
@endsection

@section('content')
<!-- Tabs -->
<div class="card mb-6">
    <div class="flex border-b overflow-x-auto">
        <button class="px-6 py-4 text-sm font-medium text-primary-600 border-b-2 border-primary-600 whitespace-nowrap">KKM Settings</button>
        <button class="px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-700 whitespace-nowrap">Grading Scale</button>
        <button class="px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-700 whitespace-nowrap">Assessment Weights</button>
    </div>
</div>

<!-- KKM Settings -->
<div class="card p-6 mb-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-slate-800">Minimum Competency Criteria (KKM)</h3>
        <button class="btn btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Save Changes
        </button>
    </div>
    
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th class="text-center">Grade X</th>
                    <th class="text-center">Grade XI</th>
                    <th class="text-center">Grade XII</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="4" class="text-center py-8 text-slate-500">
                        No subjects configured
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Grading Scale Reference -->
<div class="card p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-6">Grading Scale</h3>
    <div class="grid md:grid-cols-5 gap-4">
        <div class="text-center p-4 bg-green-50 rounded-xl border border-green-200">
            <span class="text-2xl font-bold text-green-600">A</span>
            <p class="text-sm text-slate-600">90 - 100</p>
        </div>
        <div class="text-center p-4 bg-blue-50 rounded-xl border border-blue-200">
            <span class="text-2xl font-bold text-blue-600">B</span>
            <p class="text-sm text-slate-600">80 - 89</p>
        </div>
        <div class="text-center p-4 bg-amber-50 rounded-xl border border-amber-200">
            <span class="text-2xl font-bold text-amber-600">C</span>
            <p class="text-sm text-slate-600">70 - 79</p>
        </div>
        <div class="text-center p-4 bg-orange-50 rounded-xl border border-orange-200">
            <span class="text-2xl font-bold text-orange-600">D</span>
            <p class="text-sm text-slate-600">60 - 69</p>
        </div>
        <div class="text-center p-4 bg-red-50 rounded-xl border border-red-200">
            <span class="text-2xl font-bold text-red-600">E</span>
            <p class="text-sm text-slate-600">0 - 59</p>
        </div>
    </div>
</div>
@endsection
