@extends('layouts.dashboard')

@section('role', 'Parent Portal')
@section('user-initials', 'P')
@section('user-name', 'Parent Name')
@section('user-role', 'Parent')

@section('page-title', 'Messages')
@section('page-subtitle', 'Communicate with teachers')

@section('sidebar-menu')
@include('parent.partials.sidebar')
@endsection

@section('content')
<div class="grid lg:grid-cols-3 gap-6 h-[calc(100vh-200px)]">
    <!-- Conversation List -->
    <div class="card overflow-hidden flex flex-col">
        <div class="p-4 border-b">
            <div class="relative">
                <input type="text" class="input w-full pl-10" placeholder="Search conversations...">
                <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
        <div class="flex-1 overflow-y-auto">
            <!-- Empty State -->
            <div class="p-8 text-center text-slate-500">
                <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                </svg>
                <p class="text-sm">No conversations yet</p>
            </div>
        </div>
        <div class="p-4 border-t">
            <button class="btn btn-primary w-full">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Message
            </button>
        </div>
    </div>
    
    <!-- Chat Area -->
    <div class="lg:col-span-2 card flex flex-col">
        <div class="flex-1 flex items-center justify-center text-slate-500">
            <div class="text-center">
                <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <h3 class="text-lg font-medium text-slate-800 mb-2">Select a Conversation</h3>
                <p class="text-sm">Choose a teacher to start messaging</p>
            </div>
        </div>
    </div>
</div>
@endsection
