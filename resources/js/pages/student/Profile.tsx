import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card } from '../../components/ui/index.tsx';
import {
  DashboardIcon,
  ProfileIcon,
  ScheduleIcon,
  GradesIcon,
  AttendanceIcon,
  AssignmentsIcon,
  PaymentsIcon,
} from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/student/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/student/profile', label: 'Profile', icon: <ProfileIcon /> },
  { path: '/student/schedule', label: 'Schedule', icon: <ScheduleIcon /> },
  { path: '/student/grades', label: 'Grades', icon: <GradesIcon /> },
  { path: '/student/attendance', label: 'Attendance', icon: <AttendanceIcon /> },
  { path: '/student/assignments', label: 'Assignments', icon: <AssignmentsIcon /> },
  { path: '/student/payments', label: 'Payments', icon: <PaymentsIcon /> },
];

export default function StudentProfile() {
  return (
    <DashboardLayout
      role="student"
      roleLabel="Student Portal"
      userInitials="AS"
      userName="Ahmad Santoso"
      userRole="Student - Class XII IPA 1"
      pageTitle="Profile"
      pageSubtitle="View and manage your profile information"
      sidebarItems={sidebarItems}
    >
      <div className="grid lg:grid-cols-3 gap-6">
        {/* Profile Card */}
        <Card className="lg:col-span-1">
          <div className="flex flex-col items-center text-center">
            <div className="w-32 h-32 rounded-full bg-primary-100 flex items-center justify-center mb-4">
              <span className="text-4xl font-bold text-primary-600">AS</span>
            </div>
            <h2 className="text-xl font-bold text-slate-800">Ahmad Santoso</h2>
            <p className="text-slate-500">Student ID: 2024001234</p>
            <p className="text-slate-500">Class XII IPA 1</p>
            <button className="btn btn-primary mt-4">Edit Profile</button>
          </div>
        </Card>

        {/* Personal Information */}
        <Card className="lg:col-span-2">
          <h3 className="text-lg font-bold text-slate-800 mb-4">Personal Information</h3>
          <div className="grid md:grid-cols-2 gap-4">
            <div>
              <label className="text-sm text-slate-500">Full Name</label>
              <p className="font-medium text-slate-800">Ahmad Santoso</p>
            </div>
            <div>
              <label className="text-sm text-slate-500">Email</label>
              <p className="font-medium text-slate-800">ahmad@student.siakad.id</p>
            </div>
            <div>
              <label className="text-sm text-slate-500">Phone</label>
              <p className="font-medium text-slate-800">+62 812 3456 7890</p>
            </div>
            <div>
              <label className="text-sm text-slate-500">Date of Birth</label>
              <p className="font-medium text-slate-800">January 15, 2008</p>
            </div>
            <div>
              <label className="text-sm text-slate-500">Address</label>
              <p className="font-medium text-slate-800">Jl. Sudirman No. 123, Jakarta</p>
            </div>
            <div>
              <label className="text-sm text-slate-500">Parent/Guardian</label>
              <p className="font-medium text-slate-800">Budi Santoso</p>
            </div>
          </div>
        </Card>

        {/* Academic Information */}
        <Card className="lg:col-span-3">
          <h3 className="text-lg font-bold text-slate-800 mb-4">Academic Information</h3>
          <div className="grid md:grid-cols-4 gap-4">
            <div className="p-4 bg-slate-50 rounded-lg">
              <p className="text-sm text-slate-500">Current GPA</p>
              <p className="text-2xl font-bold text-primary-600">3.75</p>
            </div>
            <div className="p-4 bg-slate-50 rounded-lg">
              <p className="text-sm text-slate-500">Attendance</p>
              <p className="text-2xl font-bold text-green-600">95%</p>
            </div>
            <div className="p-4 bg-slate-50 rounded-lg">
              <p className="text-sm text-slate-500">Class Rank</p>
              <p className="text-2xl font-bold text-amber-600">#3</p>
            </div>
            <div className="p-4 bg-slate-50 rounded-lg">
              <p className="text-sm text-slate-500">Enrolled Since</p>
              <p className="text-2xl font-bold text-purple-600">2022</p>
            </div>
          </div>
        </Card>
      </div>
    </DashboardLayout>
  );
}
