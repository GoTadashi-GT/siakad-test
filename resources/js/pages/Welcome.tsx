import React, { useState } from 'react';
// import { Link } from 'react-router-dom';
import { Link } from "@inertiajs/react";
import GuestLayout from '../components/layouts/GuestLayout.tsx';

export default function Welcome() {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  return (
    <GuestLayout title="SIAKAD - School Academic Information System">
      {/* Navigation */}
      <nav className="fixed top-0 left-0 right-0 z-50 glass">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex items-center justify-between h-16">
            {/* Logo */}
            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center animate-pulse-glow">
                <svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
              </div>
              <span className="text-xl font-bold text-slate-800">SIAKAD</span>
            </div>

            {/* Desktop Menu */}
            <div className="hidden md:flex items-center gap-8">
              <a href="#features" className="text-slate-600 hover:text-primary-600 font-medium transition-colors">Features</a>
              <a href="#roles" className="text-slate-600 hover:text-primary-600 font-medium transition-colors">User Roles</a>
              <a href="#about" className="text-slate-600 hover:text-primary-600 font-medium transition-colors">About</a>
              <Link href="/login" className="btn btn-primary">Login</Link>
            </div>

            {/* Mobile Menu Button */}
            <button
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
              className="md:hidden p-2 rounded-lg hover:bg-slate-100"
            >
              <svg className="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </button>
          </div>
        </div>

        {/* Mobile Menu */}
        {mobileMenuOpen && (
          <div className="md:hidden bg-white border-t">
            <div className="px-4 py-4 space-y-3">
              <a href="#features" className="block text-slate-600 hover:text-primary-600 font-medium">Features</a>
              <a href="#roles" className="block text-slate-600 hover:text-primary-600 font-medium">User Roles</a>
              <a href="#about" className="block text-slate-600 hover:text-primary-600 font-medium">About</a>
              <Link href="/login" className="btn btn-primary w-full">Login</Link>
            </div>
          </div>
        )}
      </nav>

      {/* Hero Section */}
      <section className="relative min-h-screen gradient-hero overflow-hidden">
        <div className="absolute inset-0 gradient-mesh opacity-50" />
        <div className="absolute top-20 right-10 w-72 h-72 bg-white/10 rounded-full blur-3xl" />
        <div className="absolute bottom-20 left-10 w-96 h-96 bg-blue-400/20 rounded-full blur-3xl" />

        <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-20">
          <div className="grid lg:grid-cols-2 gap-12 items-center">
            {/* Hero Content */}
            <div className="text-white animate-slide-up">
              <div className="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
                <span className="w-2 h-2 bg-green-400 rounded-full animate-pulse" />
                <span className="text-sm font-medium">Modern Academic Management</span>
              </div>
              <h1 className="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                School Academic <br />
                <span className="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 to-cyan-200">
                  Information System
                </span>
              </h1>
              <p className="text-lg text-blue-100 mb-8 max-w-lg">
                A comprehensive platform for managing academic data, student progress, attendance, and seamless communication between students, parents, teachers, and administrators.
              </p>
              <div className="flex flex-wrap gap-4">
                <Link href="/login" className="btn bg-white text-primary-700 hover:bg-blue-50 shadow-lg hover:shadow-xl transition-all">
                  <svg className="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                  </svg>
                  Get Started
                </Link>
                <a href="#features" className="btn bg-white/10 text-white border border-white/30 hover:bg-white/20">
                  Learn More
                </a>
              </div>

              {/* Stats */}
              <div className="grid grid-cols-3 gap-6 mt-12 pt-8 border-t border-white/20">
                <div>
                  <div className="text-3xl font-bold">5</div>
                  <div className="text-sm text-blue-200">User Roles</div>
                </div>
                <div>
                  <div className="text-3xl font-bold">15+</div>
                  <div className="text-sm text-blue-200">Modules</div>
                </div>
                <div>
                  <div className="text-3xl font-bold">100%</div>
                  <div className="text-sm text-blue-200">Responsive</div>
                </div>
              </div>
            </div>

            {/* Hero Illustration */}
            <div className="hidden lg:block animate-slide-up delay-200">
              <div className="relative">
                <div className="glass rounded-2xl p-6 shadow-2xl transform rotate-2 hover:rotate-0 transition-transform duration-500">
                  <div className="flex items-center gap-3 mb-4">
                    <div className="w-3 h-3 rounded-full bg-red-400" />
                    <div className="w-3 h-3 rounded-full bg-yellow-400" />
                    <div className="w-3 h-3 rounded-full bg-green-400" />
                  </div>
                  <div className="space-y-3">
                    <div className="h-8 bg-slate-200/50 rounded-lg w-3/4" />
                    <div className="grid grid-cols-3 gap-3">
                      <div className="h-20 rounded-lg stat-card-blue" />
                      <div className="h-20 rounded-lg stat-card-green" />
                      <div className="h-20 rounded-lg stat-card-amber" />
                    </div>
                    <div className="h-32 bg-slate-200/50 rounded-lg" />
                  </div>
                </div>

                {/* Floating Elements */}
                <div className="absolute -top-4 -right-4 glass rounded-xl p-4 shadow-lg animate-float">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-full bg-green-500 flex items-center justify-center">
                      <svg className="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M5 13l4 4L19 7" />
                      </svg>
                    </div>
                    <div>
                      <div className="font-semibold text-slate-800">Grade Posted</div>
                      <div className="text-sm text-slate-500">Mathematics - A+</div>
                    </div>
                  </div>
                </div>

                <div className="absolute -bottom-4 -left-4 glass rounded-xl p-4 shadow-lg animate-float delay-300">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center">
                      <svg className="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                    </div>
                    <div>
                      <div className="font-semibold text-slate-800">95% Attendance</div>
                      <div className="text-sm text-slate-500">This Month</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        {/* Wave Divider */}
        <div className="absolute bottom-0 left-0 right-0">
          <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#f8fafc" />
          </svg>
        </div>
      </section>

      {/* Features Section */}
      <section id="features" className="py-20 bg-slate-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-16">
            <span className="inline-block px-4 py-1 bg-primary-100 text-primary-700 rounded-full text-sm font-medium mb-4">
              Features
            </span>
            <h2 className="text-3xl md:text-4xl font-bold text-slate-800 mb-4">
              Comprehensive Academic Management
            </h2>
            <p className="text-slate-600 max-w-2xl mx-auto">
              Everything you need to manage academic activities, from attendance tracking to grade management, all in one place.
            </p>
          </div>

          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            {[
              { icon: 'grades', title: 'Grade Management', desc: 'Complete grade input system with KKM validation, weighted scoring, and automatic calculations.', color: 'blue' },
              { icon: 'attendance', title: 'Attendance Tracking', desc: 'Real-time attendance recording with automatic reports and parent notifications.', color: 'green' },
              { icon: 'schedule', title: 'Schedule Management', desc: 'Dynamic class scheduling with teacher assignments and room management.', color: 'amber' },
              { icon: 'messages', title: 'Communication Hub', desc: 'Direct messaging between parents, teachers, and administrators with notification system.', color: 'purple' },
              { icon: 'reports', title: 'Analytics & Reports', desc: 'Comprehensive dashboards with visual analytics and exportable reports.', color: 'rose' },
              { icon: 'payments', title: 'Payment System', desc: 'Integrated billing and payment tracking with receipt generation.', color: 'indigo' },
            ].map((feature, index) => (
              <div key={index} className="card p-6 group">
                <div className={`w-14 h-14 rounded-xl stat-card-${feature.color} flex items-center justify-center mb-4 group-hover:scale-110 transition-transform`}>
                  <svg className="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                  </svg>
                </div>
                <h3 className="text-xl font-bold text-slate-800 mb-2">{feature.title}</h3>
                <p className="text-slate-600">{feature.desc}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* User Roles Section */}
      <section id="roles" className="py-20 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-16">
            <span className="inline-block px-4 py-1 bg-secondary-100 text-secondary-700 rounded-full text-sm font-medium mb-4">
              User Roles
            </span>
            <h2 className="text-3xl md:text-4xl font-bold text-slate-800 mb-4">
              Tailored for Every User
            </h2>
            <p className="text-slate-600 max-w-2xl mx-auto">
              Five distinct user roles with customized dashboards and features designed for specific needs.
            </p>
          </div>

          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            {[
              { role: 'student', title: 'Student', subtitle: 'View grades & schedules', path: '/student/dashboard', features: ['View academic grades & GPA', 'Check class schedules', 'Submit assignments', 'Track attendance'] },
              { role: 'parent', title: 'Parent', subtitle: 'Monitor child progress', path: '/parent/dashboard', features: ['Monitor academic progress', 'View attendance records', 'Communicate with teachers', 'Manage payments'] },
              { role: 'teacher', title: 'Teacher', subtitle: 'Manage classes & grades', path: '/teacher/dashboard', features: ['Input & manage grades', 'Record attendance', 'Create assignments', 'Upload learning materials'] },
              { role: 'principal', title: 'Principal', subtitle: 'Oversee school performance', path: '/principal/dashboard', features: ['School-wide analytics', 'Academic monitoring', 'Generate reports', 'Approve requests'] },
              { role: 'admin', title: 'Admin', subtitle: 'System administration', path: '/admin/dashboard', features: ['Manage all users', 'Configure master data', 'Set curriculum & KKM', 'System monitoring'] },
            ].map((item) => (
              <Link
                key={item.role}
                href={item.path}
                className="card p-6 border-2 border-transparent hover:border-primary-500 transition-all"
              >
                <div className="flex items-center gap-4 mb-4">
                  <div className={`w-16 h-16 rounded-2xl role-${item.role} flex items-center justify-center`}>
                    <svg className="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                  </div>
                  <div>
                    <h3 className="text-xl font-bold text-slate-800">{item.title}</h3>
                    <p className="text-slate-500 text-sm">{item.subtitle}</p>
                  </div>
                </div>
                <ul className="space-y-2 text-sm text-slate-600">
                  {item.features.map((feature, i) => (
                    <li key={i} className="flex items-center gap-2">
                      <svg className="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fillRule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clipRule="evenodd" />
                      </svg>
                      {feature}
                    </li>
                  ))}
                </ul>
              </Link>
            ))}
          </div>
        </div>
      </section>

      {/* About Section */}
      <section id="about" className="py-20 bg-slate-900 text-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid lg:grid-cols-2 gap-12 items-center">
            <div>
              <span className="inline-block px-4 py-1 bg-primary-500/20 text-primary-300 rounded-full text-sm font-medium mb-4">
                About SIAKAD
              </span>
              <h2 className="text-3xl md:text-4xl font-bold mb-6">
                Modern Solution for Academic Management
              </h2>
              <p className="text-slate-300 mb-6 leading-relaxed">
                SIAKAD (Sistem Informasi Akademik) is designed specifically for Indonesian elementary, junior high, and senior high schools. Our system streamlines academic processes, improves communication, and provides valuable insights for better education outcomes.
              </p>
              <div className="space-y-4">
                {[
                  { title: 'Role-Based Access Control', desc: 'Secure authentication with customized permissions for each user role.' },
                  { title: 'Real-Time Updates', desc: 'Instant notifications for grades, attendance, and announcements.' },
                  { title: 'Mobile Responsive', desc: 'Access from any device - desktop, tablet, or mobile phone.' },
                ].map((item, i) => (
                  <div key={i} className="flex items-start gap-4">
                    <div className="w-10 h-10 rounded-lg bg-primary-500/20 flex items-center justify-center flex-shrink-0">
                      <svg className="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M5 13l4 4L19 7" />
                      </svg>
                    </div>
                    <div>
                      <h4 className="font-semibold mb-1">{item.title}</h4>
                      <p className="text-slate-400 text-sm">{item.desc}</p>
                    </div>
                  </div>
                ))}
              </div>
            </div>
            <div className="hidden lg:block">
              <div className="grid grid-cols-2 gap-4">
                <div className="space-y-4">
                  <div className="card-gradient rounded-2xl p-6 text-slate-800">
                    <div className="text-4xl font-bold text-primary-600 mb-2">98%</div>
                    <div className="text-sm text-slate-600">User Satisfaction</div>
                  </div>
                  <div className="bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl p-6">
                    <div className="text-4xl font-bold mb-2">50+</div>
                    <div className="text-sm text-blue-200">Schools Served</div>
                  </div>
                </div>
                <div className="space-y-4 mt-8">
                  <div className="bg-gradient-to-br from-secondary-500 to-secondary-700 rounded-2xl p-6">
                    <div className="text-4xl font-bold mb-2">10K+</div>
                    <div className="text-sm text-emerald-200">Active Users</div>
                  </div>
                  <div className="card-gradient rounded-2xl p-6 text-slate-800">
                    <div className="text-4xl font-bold text-secondary-600 mb-2">24/7</div>
                    <div className="text-sm text-slate-600">System Uptime</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="bg-slate-950 text-white py-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid md:grid-cols-4 gap-8 mb-8">
            <div>
              <div className="flex items-center gap-3 mb-4">
                <div className="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center">
                  <svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                  </svg>
                </div>
                <span className="text-xl font-bold">SIAKAD</span>
              </div>
              <p className="text-slate-400 text-sm">
                Modern School Academic Information System for better education management.
              </p>
            </div>
            <div>
              <h4 className="font-semibold mb-4">Quick Links</h4>
              <ul className="space-y-2 text-sm text-slate-400">
                <li><a href="#features" className="hover:text-white transition-colors">Features</a></li>
                <li><a href="#roles" className="hover:text-white transition-colors">User Roles</a></li>
                <li><a href="#about" className="hover:text-white transition-colors">About Us</a></li>
                <li><Link href="/login" className="hover:text-white transition-colors">Login</Link></li>
              </ul>
            </div>
            <div>
              <h4 className="font-semibold mb-4">User Portals</h4>
              <ul className="space-y-2 text-sm text-slate-400">
                <li><Link href="/student/dashboard" className="hover:text-white transition-colors">Student Portal</Link></li>
                <li><Link href="/parent/dashboard" className="hover:text-white transition-colors">Parent Portal</Link></li>
                <li><Link href="/teacher/dashboard" className="hover:text-white transition-colors">Teacher Portal</Link></li>
                <li><Link href="/admin/dashboard" className="hover:text-white transition-colors">Admin Portal</Link></li>
              </ul>
            </div>
            <div>
              <h4 className="font-semibold mb-4">Contact</h4>
              <ul className="space-y-2 text-sm text-slate-400">
                <li className="flex items-center gap-2">
                  <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                  </svg>
                  support@siakad.id
                </li>
                <li className="flex items-center gap-2">
                  <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                  </svg>
                  +62 21 1234 5678
                </li>
              </ul>
            </div>
          </div>
          <div className="border-t border-slate-800 pt-8 text-center text-sm text-slate-500">
            <p>&copy; 2026 SIAKAD. All rights reserved.</p>
          </div>
        </div>
      </footer>
    </GuestLayout>
  );
}
