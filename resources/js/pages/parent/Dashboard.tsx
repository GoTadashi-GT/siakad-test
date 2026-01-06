import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Badge, StatCard, Card } from '../../components/ui/index.tsx';
import { DashboardIcon, GradesIcon, AttendanceIcon, MessagesIcon, PaymentsIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/parent/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/parent/grades', label: 'Grades', icon: <GradesIcon /> },
  { path: '/parent/attendance', label: 'Attendance', icon: <AttendanceIcon /> },
  { path: '/parent/messages', label: 'Messages', icon: <MessagesIcon /> },
  { path: '/parent/payments', label: 'Payments', icon: <PaymentsIcon /> },
];

export default function ParentDashboard() {
  return (
    <DashboardLayout role="parent" roleLabel="Parent Portal" userInitials="BS" userName="Budi Santoso" userRole="Parent of Ahmad Santoso" pageTitle="Dashboard" pageSubtitle="Monitor your child's academic progress" sidebarItems={sidebarItems}>
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <StatCard title="Child's GPA" value="3.75" icon={<GradesIcon />} color="blue" badge={<Badge variant="success">Excellent</Badge>} />
        <StatCard title="Attendance" value="95%" icon={<AttendanceIcon />} color="green" />
        <StatCard title="Class Rank" value="#3" icon={<DashboardIcon />} color="amber" />
        <StatCard title="Pending Fees" value="Rp 5M" icon={<PaymentsIcon />} color="rose" />
      </div>
      <div className="grid lg:grid-cols-2 gap-6">
        <Card><h3 className="text-lg font-bold text-slate-800 mb-4">Child Information</h3>
          <div className="flex items-center gap-4 mb-4"><div className="w-16 h-16 rounded-full bg-primary-100 flex items-center justify-center"><span className="text-2xl font-bold text-primary-600">AS</span></div><div><h4 className="font-bold text-slate-800">Ahmad Santoso</h4><p className="text-slate-500">Class XII IPA 1</p><p className="text-sm text-slate-400">Student ID: 2024001234</p></div></div>
          <div className="grid grid-cols-2 gap-4 text-sm"><div><span className="text-slate-500">Homeroom Teacher:</span><p className="font-medium">Mrs. Rina Susanti</p></div><div><span className="text-slate-500">Academic Year:</span><p className="font-medium">2025/2026</p></div></div>
        </Card>
        <Card><h3 className="text-lg font-bold text-slate-800 mb-4">Recent Activity</h3>
          <div className="space-y-3">
            {[
              { text: 'Mathematics grade updated: 92 (A)', time: '2h ago', type: 'success' },
              { text: 'Attendance marked: Present', time: '1d ago', type: 'info' },
              { text: 'Assignment submitted: Chapter 5 Exercises', time: '2d ago', type: 'success' },
            ].map((item, i) => (
              <div key={i} className="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                <span className="text-sm text-slate-700">{item.text}</span>
                <span className="text-xs text-slate-400">{item.time}</span>
              </div>
            ))}
          </div>
        </Card>
      </div>
    </DashboardLayout>
  );
}
