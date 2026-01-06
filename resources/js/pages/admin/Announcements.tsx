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

export default function AdminAnnouncements() {
  const announcements = [
    { id: 1, title: 'Mid-term Exam Schedule', target: 'All', date: 'Jan 5, 2026', status: 'published' },
    { id: 2, title: 'Science Fair Registration', target: 'Students', date: 'Jan 3, 2026', status: 'published' },
    { id: 3, title: 'Teacher Meeting - January', target: 'Teachers', date: 'Jan 2, 2026', status: 'published' },
    { id: 4, title: 'School Holiday Notice', target: 'All', date: 'Dec 20, 2025', status: 'archived' },
  ];

  return (
    <DashboardLayout role="admin" roleLabel="Admin Portal" userInitials="AD" userName="Administrator" userRole="System Administrator" pageTitle="Announcements" pageSubtitle="Manage system announcements" sidebarItems={sidebarItems}>
      <div className="flex justify-end mb-6">
        <Button variant="primary">+ Create Announcement</Button>
      </div>
      <Card>
        <Table headers={['ID', 'Title', 'Target', 'Date', 'Status', 'Actions']}>
          {announcements.map((item) => (
            <tr key={item.id}>
              <td>#{item.id}</td>
              <td className="font-medium">{item.title}</td>
              <td><Badge variant="info">{item.target}</Badge></td>
              <td className="text-slate-500">{item.date}</td>
              <td><Badge variant={item.status === 'published' ? 'success' : 'warning'}>{item.status}</Badge></td>
              <td className="flex gap-2"><Button variant="ghost" className="py-1 px-3 text-sm">Edit</Button><Button variant="ghost" className="py-1 px-3 text-sm text-red-600">Delete</Button></td>
            </tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
