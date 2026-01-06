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

export default function AdminUsers() {
  const users = [
    { id: 1, name: 'Ahmad Santoso', email: 'ahmad@student.siakad.id', role: 'Student', status: 'active' },
    { id: 2, name: 'Siti Aminah, S.Pd', email: 'siti@siakad.id', role: 'Teacher', status: 'active' },
    { id: 3, name: 'Budi Santoso', email: 'budi@parent.siakad.id', role: 'Parent', status: 'active' },
    { id: 4, name: 'Dr. Widodo', email: 'widodo@siakad.id', role: 'Principal', status: 'active' },
  ];

  return (
    <DashboardLayout role="admin" roleLabel="Admin Portal" userInitials="AD" userName="Administrator" userRole="System Administrator" pageTitle="Users" pageSubtitle="Manage system users" sidebarItems={sidebarItems}>
      <div className="flex justify-between items-center mb-6">
        <div className="flex gap-4">
          <input type="text" className="input w-64 py-2" placeholder="Search users..." />
          <select className="input w-40 py-2"><option>All Roles</option><option>Student</option><option>Teacher</option><option>Parent</option><option>Principal</option><option>Admin</option></select>
        </div>
        <Button variant="primary">+ Add User</Button>
      </div>
      <Card>
        <Table headers={['ID', 'Name', 'Email', 'Role', 'Status', 'Actions']}>
          {users.map((user) => (
            <tr key={user.id}>
              <td>#{user.id}</td>
              <td className="font-medium">{user.name}</td>
              <td className="text-slate-500">{user.email}</td>
              <td><Badge variant={user.role === 'Student' ? 'info' : user.role === 'Teacher' ? 'success' : user.role === 'Parent' ? 'warning' : 'danger'}>{user.role}</Badge></td>
              <td><Badge variant="success">{user.status}</Badge></td>
              <td className="flex gap-2"><Button variant="ghost" className="py-1 px-3 text-sm">Edit</Button><Button variant="ghost" className="py-1 px-3 text-sm text-red-600">Delete</Button></td>
            </tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
