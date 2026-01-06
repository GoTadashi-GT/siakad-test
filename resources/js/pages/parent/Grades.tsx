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

export default function ParentGrades() {
  return (
    <DashboardLayout role="parent" roleLabel="Parent Portal" userInitials="BS" userName="Budi Santoso" userRole="Parent of Ahmad Santoso" pageTitle="Grades" pageSubtitle="View your child's academic performance" sidebarItems={sidebarItems}>
      <div className="grid md:grid-cols-3 gap-6 mb-8">
        <Card><p className="text-sm text-slate-500">Current GPA</p><p className="text-3xl font-bold text-primary-600">3.75</p></Card>
        <Card><p className="text-sm text-slate-500">Class Rank</p><p className="text-3xl font-bold text-green-600">#3 of 32</p></Card>
        <Card><p className="text-sm text-slate-500">Total Credits</p><p className="text-3xl font-bold text-amber-600">42</p></Card>
      </div>
      <Card>
        <h3 className="text-lg font-bold text-slate-800 mb-6">Semester Grades - Ahmad Santoso</h3>
        <Table headers={['Subject', 'Midterm', 'Final', 'Assignment', 'Average', 'Grade']}>
          {[
            { subject: 'Mathematics', mid: 92, final: 88, assign: 90, avg: 90, grade: 'A' },
            { subject: 'Physics', mid: 85, final: 88, assign: 86, avg: 86.3, grade: 'A-' },
            { subject: 'Chemistry', mid: 82, final: 85, assign: 88, avg: 85, grade: 'B+' },
            { subject: 'Biology', mid: 88, final: 90, assign: 85, avg: 87.7, grade: 'A-' },
          ].map((item, i) => (
            <tr key={i}><td className="font-medium">{item.subject}</td><td>{item.mid}</td><td>{item.final}</td><td>{item.assign}</td><td className="font-semibold">{item.avg}</td><td><Badge variant={item.grade.startsWith('A') ? 'success' : 'info'}>{item.grade}</Badge></td></tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
