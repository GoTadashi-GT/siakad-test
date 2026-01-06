import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge, Button } from '../../components/ui/index.tsx';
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

const assignmentsData = [
  { title: 'Chapter 5 Exercises', subject: 'Mathematics', due: 'Jan 8, 2026', status: 'pending', color: 'blue' },
  { title: 'Lab Report: Chemical Reactions', subject: 'Chemistry', due: 'Jan 10, 2026', status: 'pending', color: 'amber' },
  { title: 'Essay: Environmental Issues', subject: 'English', due: 'Jan 12, 2026', status: 'pending', color: 'purple' },
  { title: 'Physics Problem Set', subject: 'Physics', due: 'Jan 5, 2026', status: 'submitted', color: 'green' },
  { title: 'Biology Research Paper', subject: 'Biology', due: 'Jan 3, 2026', status: 'graded', grade: 88, color: 'green' },
];

export default function StudentAssignments() {
  return (
    <DashboardLayout
      role="student"
      roleLabel="Student Portal"
      userInitials="AS"
      userName="Ahmad Santoso"
      userRole="Student - Class XII IPA 1"
      pageTitle="Assignments"
      pageSubtitle="View and submit your assignments"
      sidebarItems={sidebarItems}
    >
      {/* Summary Cards */}
      <div className="grid md:grid-cols-4 gap-6 mb-8">
        <Card>
          <p className="text-sm text-slate-500 mb-1">Pending</p>
          <p className="text-3xl font-bold text-amber-600">3</p>
        </Card>
        <Card>
          <p className="text-sm text-slate-500 mb-1">Submitted</p>
          <p className="text-3xl font-bold text-blue-600">5</p>
        </Card>
        <Card>
          <p className="text-sm text-slate-500 mb-1">Graded</p>
          <p className="text-3xl font-bold text-green-600">7</p>
        </Card>
        <Card>
          <p className="text-sm text-slate-500 mb-1">Late</p>
          <p className="text-3xl font-bold text-red-600">0</p>
        </Card>
      </div>

      {/* Assignments List */}
      <Card>
        <h3 className="text-lg font-bold text-slate-800 mb-6">All Assignments</h3>
        <div className="space-y-4">
          {assignmentsData.map((item, index) => (
            <div key={index} className={`p-4 rounded-xl border-l-4 border-${item.color}-500 bg-slate-50 flex items-center justify-between`}>
              <div className="flex items-center gap-4">
                <div className={`w-12 h-12 rounded-lg stat-card-${item.color} flex items-center justify-center`}>
                  <span className="text-white font-bold">{item.subject[0]}</span>
                </div>
                <div>
                  <h4 className="font-semibold text-slate-800">{item.title}</h4>
                  <p className="text-sm text-slate-500">{item.subject} • Due: {item.due}</p>
                </div>
              </div>
              <div className="flex items-center gap-4">
                {item.status === 'pending' && (
                  <>
                    <Badge variant="warning">Pending</Badge>
                    <Button variant="primary" className="py-2 px-4">Submit</Button>
                  </>
                )}
                {item.status === 'submitted' && <Badge variant="info">Submitted</Badge>}
                {item.status === 'graded' && (
                  <>
                    <Badge variant="success">Graded: {item.grade}</Badge>
                    <Button variant="ghost" className="py-2 px-4">View</Button>
                  </>
                )}
              </div>
            </div>
          ))}
        </div>
      </Card>
    </DashboardLayout>
  );
}
