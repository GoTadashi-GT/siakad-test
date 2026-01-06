import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge, Table } from '../../components/ui/index.tsx';
import { DashboardIcon, GradesIcon, AttendanceIcon, MessagesIcon, PaymentsIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/parent/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/parent/grades', label: 'Grades', icon: <GradesIcon /> },
  { path: '/parent/attendance', label: 'Attendance', icon: <AttendanceIcon /> },
  { path: '/parent/messages', label: 'Messages', icon: <MessagesIcon /> },
  { path: '/parent/payments', label: 'Payments', icon: <PaymentsIcon /> },
];

export default function ParentAttendance() {
  return (
    <DashboardLayout role="parent" roleLabel="Parent Portal" userInitials="BS" userName="Budi Santoso" userRole="Parent of Ahmad Santoso" pageTitle="Attendance" pageSubtitle="View your child's attendance records" sidebarItems={sidebarItems}>
      <div className="grid md:grid-cols-4 gap-6 mb-8">
        <Card><p className="text-sm text-slate-500">Present</p><p className="text-3xl font-bold text-green-600">95</p></Card>
        <Card><p className="text-sm text-slate-500">Absent</p><p className="text-3xl font-bold text-red-600">2</p></Card>
        <Card><p className="text-sm text-slate-500">Sick Leave</p><p className="text-3xl font-bold text-amber-600">3</p></Card>
        <Card><p className="text-sm text-slate-500">Attendance Rate</p><p className="text-3xl font-bold text-primary-600">95%</p></Card>
      </div>
      <Card>
        <h3 className="text-lg font-bold text-slate-800 mb-6">Attendance History - Ahmad Santoso</h3>
        <Table headers={['Date', 'Day', 'Status', 'Check In', 'Check Out']}>
          {[
            { date: 'Jan 6, 2026', day: 'Monday', status: 'Present', checkIn: '07:15', checkOut: '15:30' },
            { date: 'Jan 3, 2026', day: 'Friday', status: 'Present', checkIn: '07:20', checkOut: '15:25' },
            { date: 'Dec 30, 2025', day: 'Monday', status: 'Sick', checkIn: '-', checkOut: '-' },
          ].map((item, i) => (
            <tr key={i}><td className="font-medium">{item.date}</td><td>{item.day}</td><td><Badge variant={item.status === 'Present' ? 'success' : 'warning'}>{item.status}</Badge></td><td>{item.checkIn}</td><td>{item.checkOut}</td></tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
