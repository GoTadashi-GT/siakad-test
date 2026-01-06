import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge, Button } from '../../components/ui/index.tsx';
import { DashboardIcon, UsersIcon, DatabaseIcon, AcademicIcon, SettingsIcon, AnnouncementIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/admin/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/admin/users', label: 'Users', icon: <UsersIcon /> },
  { path: '/admin/master-data', label: 'Master Data', icon: <DatabaseIcon /> },
  { path: '/admin/curriculum', label: 'Curriculum', icon: <AcademicIcon /> },
  { path: '/admin/system', label: 'System', icon: <SettingsIcon /> },
  { path: '/admin/announcements', label: 'Announcements', icon: <AnnouncementIcon /> },
];

export default function AdminMasterData() {
  const categories = [
    { name: 'Classes', count: 42, icon: '🏫' },
    { name: 'Subjects', count: 28, icon: '📚' },
    { name: 'Rooms', count: 35, icon: '🚪' },
    { name: 'Academic Years', count: 5, icon: '📅' },
    { name: 'Semesters', count: 2, icon: '📆' },
    { name: 'Grade Levels', count: 3, icon: '📊' },
  ];

  return (
    <DashboardLayout role="admin" roleLabel="Admin Portal" userInitials="AD" userName="Administrator" userRole="System Administrator" pageTitle="Master Data" pageSubtitle="Manage system master data" sidebarItems={sidebarItems}>
      <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        {categories.map((cat, i) => (
          <Card key={i}>
            <div className="flex items-center justify-between mb-4">
              <div className="flex items-center gap-3">
                <span className="text-3xl">{cat.icon}</span>
                <div>
                  <h3 className="font-bold text-slate-800">{cat.name}</h3>
                  <p className="text-sm text-slate-500">{cat.count} items</p>
                </div>
              </div>
              <Badge variant="info">Active</Badge>
            </div>
            <div className="flex gap-2">
              <Button variant="primary" className="flex-1 py-2 text-sm">Manage</Button>
              <Button variant="secondary" className="py-2 text-sm">+ Add</Button>
            </div>
          </Card>
        ))}
      </div>
    </DashboardLayout>
  );
}
