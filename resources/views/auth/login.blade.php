@extends('layouts.guest')

@section('title', 'Login - SIAKAD')

@section('content')
<div class="min-h-screen gradient-hero flex items-center justify-center p-4 relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute inset-0 gradient-mesh opacity-30"></div>
    <div class="absolute top-10 right-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-10 left-20 w-80 h-80 bg-blue-400/20 rounded-full blur-3xl"></div>
    
    <div class="relative w-full max-w-md animate-slide-up">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-3">
                <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center shadow-lg animate-pulse-glow">
                    <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <span class="text-3xl font-bold text-white">SIAKAD</span>
            </a>
            <p class="text-blue-200 mt-2">School Academic Information System</p>
        </div>
        
        <!-- Login Card -->
        <div class="glass rounded-3xl p-8 shadow-2xl">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-slate-800 mb-2">Welcome Back!</h1>
                <p class="text-slate-500">Sign in to your account to continue</p>
            </div>
            
            <form action="#" method="POST" class="space-y-5">
                @csrf
                
                <!-- Role Selector -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Login as</label>
                    <div class="grid grid-cols-5 gap-2" id="role-selector">
                        <button type="button" data-role="student" data-url="/student/dashboard" class="role-btn active flex flex-col items-center p-3 rounded-xl border-2 border-transparent bg-slate-50 hover:border-blue-500 transition-all group">
                            <div class="w-10 h-10 rounded-lg role-student flex items-center justify-center mb-1 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <span class="text-xs font-medium text-slate-600">Student</span>
                        </button>
                        <button type="button" data-role="parent" data-url="/parent/dashboard" class="role-btn flex flex-col items-center p-3 rounded-xl border-2 border-transparent bg-slate-50 hover:border-purple-500 transition-all group">
                            <div class="w-10 h-10 rounded-lg role-parent flex items-center justify-center mb-1 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <span class="text-xs font-medium text-slate-600">Parent</span>
                        </button>
                        <button type="button" data-role="teacher" data-url="/teacher/dashboard" class="role-btn flex flex-col items-center p-3 rounded-xl border-2 border-transparent bg-slate-50 hover:border-green-500 transition-all group">
                            <div class="w-10 h-10 rounded-lg role-teacher flex items-center justify-center mb-1 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                </svg>
                            </div>
                            <span class="text-xs font-medium text-slate-600">Teacher</span>
                        </button>
                        <button type="button" data-role="principal" data-url="/principal/dashboard" class="role-btn flex flex-col items-center p-3 rounded-xl border-2 border-transparent bg-slate-50 hover:border-amber-500 transition-all group">
                            <div class="w-10 h-10 rounded-lg role-principal flex items-center justify-center mb-1 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <span class="text-xs font-medium text-slate-600">Principal</span>
                        </button>
                        <button type="button" data-role="admin" data-url="/admin/dashboard" class="role-btn flex flex-col items-center p-3 rounded-xl border-2 border-transparent bg-slate-50 hover:border-rose-500 transition-all group">
                            <div class="w-10 h-10 rounded-lg role-admin flex items-center justify-center mb-1 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <span class="text-xs font-medium text-slate-600">Admin</span>
                        </button>
                    </div>
                    <input type="hidden" name="role" id="role-input" value="student">
                </div>
                
                <!-- Email -->
                <div class="input-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Email or Username</label>
                    <div class="relative">
                        <svg class="input-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                        </svg>
                        <input type="text" name="email" class="input input-with-icon" placeholder="Enter your email or username" required>
                    </div>
                </div>
                
                <!-- Password -->
                <div class="input-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                    <div class="relative">
                        <svg class="input-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <input type="password" name="password" id="password" class="input input-with-icon pr-12" placeholder="Enter your password" required>
                        <button type="button" id="toggle-password" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <svg id="eye-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <svg id="eye-closed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                        <span class="text-sm text-slate-600">Remember me</span>
                    </label>
                    <a href="#" class="text-sm text-primary-600 hover:text-primary-700 font-medium">Forgot password?</a>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" id="login-btn" class="btn btn-primary w-full py-4 text-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                    </svg>
                    Sign In
                </button>
            </form>
            
            <!-- Security Badge -->
            <div class="mt-6 flex items-center justify-center gap-2 text-sm text-slate-500">
                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                Secured with token-based authentication
            </div>
        </div>
        
        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="/" class="text-white/80 hover:text-white transition-colors inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Home
            </a>
        </div>
    </div>
</div>

<script>
    // Role selector functionality
    let selectedUrl = '/student/dashboard';
    
    document.querySelectorAll('.role-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active state from all buttons
            document.querySelectorAll('.role-btn').forEach(b => {
                b.classList.remove('active', 'border-blue-500', 'border-purple-500', 'border-green-500', 'border-amber-500', 'border-rose-500');
                b.classList.add('border-transparent');
            });
            
            // Add active state to clicked button
            const role = this.dataset.role;
            selectedUrl = this.dataset.url;
            const colorMap = {
                'student': 'border-blue-500',
                'parent': 'border-purple-500',
                'teacher': 'border-green-500',
                'principal': 'border-amber-500',
                'admin': 'border-rose-500'
            };
            this.classList.add('active', colorMap[role]);
            this.classList.remove('border-transparent');
            
            // Update hidden input
            document.getElementById('role-input').value = role;
        });
    });
    
    // Set initial active state
    document.querySelector('.role-btn[data-role="student"]')?.classList.add('border-blue-500');
    
    // Password toggle
    document.getElementById('toggle-password')?.addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const eyeOpen = document.getElementById('eye-open');
        const eyeClosed = document.getElementById('eye-closed');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        } else {
            passwordInput.type = 'password';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        }
    });
    
    // Demo login - redirect to selected role dashboard
    document.querySelector('form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        window.location.href = selectedUrl;
    });
</script>

<style>
    .role-btn.active {
        background: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection
