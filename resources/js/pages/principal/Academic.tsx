import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge, Table } from '../../components/ui/index.tsx';
import { DashboardIcon, AcademicIcon, ReportsIcon, ApprovalsIcon, TeachersIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/principal/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/principal/academic', label: 'Academic', icon: <AcademicIcon /> },
  { path: '/principal/reports', label: 'Reports', icon: <ReportsIcon /> },
  { path: '/principal/approvals', label: 'Approvals', icon: <ApprovalsIcon /> },
  { path: '/principal/teachers', label: 'Teachers', icon: <TeachersIcon /> },
];

export default function PrincipalAcademic() {
  return (
    <DashboardLayout role="principal" roleLabel="Principal Portal" userInitials="DW" userName="Dr. Widodo" userRole="School Principal" pageTitle="Academic" pageSubtitle="Academic performance monitoring" sidebarItems={sidebarItems}>
      <div className="grid md:grid-cols-4 gap-6 mb-8">
        <Card><p className="text-sm text-slate-500">School Average GPA</p><p className="text-3xl font-bold text-primary-600">3.35</p></Card>
        <Card><p className="text-sm text-slate-500">Passing Rate</p><p className="text-3xl font-bold text-green-600">98.5%</p></Card>
        <Card><p className="text-sm text-slate-500">Honor Students</p><p className="text-3xl font-bold text-amber-600">156</p></Card>
        <Card><p className="text-sm text-slate-500">At Risk Students</p><p className="text-3xl font-bold text-red-600">12</p></Card>
      </div>
      <Card>
        <h3 className="text-lg font-bold text-slate-800 mb-6">Performance by Subject</h3>
        <Table headers={['Subject', 'Teachers', 'Students', 'Avg Score', 'Pass Rate', 'Status']}>
          {[
            { subject: 'Mathematics', teachers: 8, students: 1245, avg: 82.5, pass: 96 },
            { subject: 'Physics', teachers: 5, students: 890, avg: 78.3, pass: 94 },
            { subject: 'Chemistry', teachers: 5, students: 890, avg: 80.1, pass: 95 },
            { subject: 'Biology', teachers: 4, students: 890, avg: 83.2, pass: 97 },
            { subject: 'English', teachers: 6, students: 1245, avg: 85.6, pass: 98 },
          ].map((item, i) => (
            <tr key={i}><td className="font-medium">{item.subject}</td><td>{item.teachers}</td><td>{item.students}</td><td>{item.avg}%</td><td>{item.pass}%</td><td><Badge variant={item.pass >= 95 ? 'success' : 'warning'}>{item.pass >= 95 ? 'Good' : 'Needs Attention'}</Badge></td></tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
