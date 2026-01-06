import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge, Table, Button } from '../../components/ui/index.tsx';
import { DashboardIcon, AcademicIcon, ReportsIcon, ApprovalsIcon, TeachersIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/principal/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/principal/academic', label: 'Academic', icon: <AcademicIcon /> },
  { path: '/principal/reports', label: 'Reports', icon: <ReportsIcon /> },
  { path: '/principal/approvals', label: 'Approvals', icon: <ApprovalsIcon /> },
  { path: '/principal/teachers', label: 'Teachers', icon: <TeachersIcon /> },
];

export default function PrincipalTeachers() {
  const teachers = [
    { name: 'Siti Aminah, S.Pd', subject: 'Mathematics', classes: 6, students: 186, rating: 4.8 },
    { name: 'Budi Hartono, M.Pd', subject: 'Physics', classes: 5, students: 150, rating: 4.6 },
    { name: 'Dewi Lestari, S.Si', subject: 'Chemistry', classes: 5, students: 150, rating: 4.7 },
    { name: 'Agus Wijaya, S.Pd', subject: 'Biology', classes: 4, students: 120, rating: 4.5 },
    { name: 'Sarah Johnson, M.A', subject: 'English', classes: 6, students: 186, rating: 4.9 },
  ];

  return (
    <DashboardLayout role="principal" roleLabel="Principal Portal" userInitials="DW" userName="Dr. Widodo" userRole="School Principal" pageTitle="Teachers" pageSubtitle="Teacher management and evaluation" sidebarItems={sidebarItems}>
      <div className="grid md:grid-cols-4 gap-6 mb-8">
        <Card><p className="text-sm text-slate-500">Total Teachers</p><p className="text-3xl font-bold text-primary-600">68</p></Card>
        <Card><p className="text-sm text-slate-500">Active</p><p className="text-3xl font-bold text-green-600">65</p></Card>
        <Card><p className="text-sm text-slate-500">On Leave</p><p className="text-3xl font-bold text-amber-600">3</p></Card>
        <Card><p className="text-sm text-slate-500">Avg Rating</p><p className="text-3xl font-bold text-purple-600">4.7</p></Card>
      </div>
      <Card>
        <div className="flex items-center justify-between mb-6">
          <h3 className="text-lg font-bold text-slate-800">All Teachers</h3>
          <input type="text" className="input w-64 py-2" placeholder="Search teachers..." />
        </div>
        <Table headers={['Teacher', 'Subject', 'Classes', 'Students', 'Rating', 'Action']}>
          {teachers.map((t, i) => (
            <tr key={i}>
              <td className="font-medium">{t.name}</td><td>{t.subject}</td><td>{t.classes}</td><td>{t.students}</td>
              <td><Badge variant="success">⭐ {t.rating}</Badge></td>
              <td><Button variant="ghost" className="py-1 px-3 text-sm">View Profile</Button></td>
            </tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
