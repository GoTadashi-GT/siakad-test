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

export default function AdminSystem() {
  return (
    <DashboardLayout role="admin" roleLabel="Admin Portal" userInitials="AD" userName="Administrator" userRole="System Administrator" pageTitle="System" pageSubtitle="System settings and maintenance" sidebarItems={sidebarItems}>
      <div className="grid md:grid-cols-2 gap-6">
        <Card>
          <h3 className="text-lg font-bold text-slate-800 mb-4">System Status</h3>
          <div className="space-y-4">
            {[
              { name: 'Database', status: 'Healthy', uptime: '99.9%' },
              { name: 'Storage', status: '45% Used', uptime: '55GB Free' },
              { name: 'API Server', status: 'Running', uptime: '100%' },
              { name: 'Email Service', status: 'Active', uptime: '99.5%' },
            ].map((item, i) => (
              <div key={i} className="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                <span className="font-medium text-slate-800">{item.name}</span>
                <div className="flex items-center gap-4">
                  <Badge variant="success">{item.status}</Badge>
                  <span className="text-sm text-slate-500">{item.uptime}</span>
                </div>
              </div>
            ))}
          </div>
        </Card>
        <Card>
          <h3 className="text-lg font-bold text-slate-800 mb-4">Backup & Maintenance</h3>
          <div className="space-y-4">
            <div className="p-4 bg-slate-50 rounded-lg">
              <div className="flex justify-between items-center mb-2">
                <span className="font-medium">Last Backup</span>
                <Badge variant="success">Jan 6, 2026 - 03:00</Badge>
              </div>
              <Button variant="primary" className="w-full">Create Backup Now</Button>
            </div>
            <div className="p-4 bg-slate-50 rounded-lg">
              <div className="flex justify-between items-center mb-2">
                <span className="font-medium">System Update</span>
                <Badge variant="info">v2.5.1</Badge>
              </div>
              <Button variant="secondary" className="w-full">Check for Updates</Button>
            </div>
            <div className="p-4 bg-slate-50 rounded-lg">
              <div className="flex justify-between items-center mb-2">
                <span className="font-medium">Clear Cache</span>
                <span className="text-sm text-slate-500">125 MB</span>
              </div>
              <Button variant="ghost" className="w-full">Clear System Cache</Button>
            </div>
          </div>
        </Card>
      </div>
    </DashboardLayout>
  );
}
