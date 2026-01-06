import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge, Table, Button } from '../../components/ui/index.tsx';
import { DashboardIcon, UsersIcon, DatabaseIcon, AcademicIcon, SettingsIcon, AnnouncementIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/admin/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/admin/users', label: 'Users', icon: <UsersIcon /> },
  { path: '/admin/master-data', label: 'Master Data', icon: <DatabaseIcon /> },
  { path: '/admin/curriculum', label: 'Curriculum', icon: <AcademicIcon /> },
  { path: '/admin/system', label: 'System', icon: <SettingsIcon /> },
  { path: '/admin/announcements', label: 'Announcements', icon: <AnnouncementIcon /> },
];

export default function AdminCurriculum() {
  const subjects = [
    { name: 'Mathematics', classes: 18, kkm: 75, credits: 4 },
    { name: 'Physics', classes: 12, kkm: 75, credits: 3 },
    { name: 'Chemistry', classes: 12, kkm: 75, credits: 3 },
    { name: 'Biology', classes: 12, kkm: 75, credits: 3 },
    { name: 'English', classes: 18, kkm: 75, credits: 4 },
    { name: 'Indonesian', classes: 18, kkm: 75, credits: 4 },
  ];

  return (
    <DashboardLayout role="admin" roleLabel="Admin Portal" userInitials="AD" userName="Administrator" userRole="System Administrator" pageTitle="Curriculum" pageSubtitle="Manage curriculum and subjects" sidebarItems={sidebarItems}>
      <div className="grid md:grid-cols-3 gap-6 mb-8">
        <Card><p className="text-sm text-slate-500">Total Subjects</p><p className="text-3xl font-bold text-primary-600">28</p></Card>
        <Card><p className="text-sm text-slate-500">Default KKM</p><p className="text-3xl font-bold text-green-600">75</p></Card>
        <Card><p className="text-sm text-slate-500">Total Credits</p><p className="text-3xl font-bold text-amber-600">156</p></Card>
      </div>
      <Card>
        <div className="flex items-center justify-between mb-6">
          <h3 className="text-lg font-bold text-slate-800">All Subjects</h3>
          <Button variant="primary">+ Add Subject</Button>
        </div>
        <Table headers={['Subject', 'Classes', 'KKM', 'Credits', 'Status', 'Actions']}>
          {subjects.map((s, i) => (
            <tr key={i}><td className="font-medium">{s.name}</td><td>{s.classes}</td><td>{s.kkm}</td><td>{s.credits}</td><td><Badge variant="success">Active</Badge></td><td className="flex gap-2"><Button variant="ghost" className="py-1 px-3 text-sm">Edit</Button><Button variant="ghost" className="py-1 px-3 text-sm">Assign</Button></td></tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
