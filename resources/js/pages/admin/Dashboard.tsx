import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Badge, StatCard, Card, Table, Button } from '../../components/ui/index.tsx';
import { DashboardIcon, UsersIcon, DatabaseIcon, AcademicIcon, SettingsIcon, AnnouncementIcon, UserPlusIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/admin/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/admin/users', label: 'Users', icon: <UsersIcon /> },
  { path: '/admin/master-data', label: 'Master Data', icon: <DatabaseIcon /> },
  { path: '/admin/curriculum', label: 'Curriculum', icon: <AcademicIcon /> },
  { path: '/admin/system', label: 'System', icon: <SettingsIcon /> },
  { path: '/admin/announcements', label: 'Announcements', icon: <AnnouncementIcon /> },
];

export default function AdminDashboard() {
  return (
    <DashboardLayout role="admin" roleLabel="Admin Portal" userInitials="AD" userName="Administrator" userRole="System Administrator" pageTitle="Dashboard" pageSubtitle="System overview and management" sidebarItems={sidebarItems}>
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <StatCard title="Total Users" value="1,458" icon={<UsersIcon />} color="blue" badge={<Badge variant="success">+25</Badge>} />
        <StatCard title="Active Users" value="1,312" icon={<DashboardIcon />} color="green" />
        <StatCard title="Classes" value="42" icon={<AcademicIcon />} color="amber" />
        <StatCard title="Subjects" value="28" icon={<DatabaseIcon />} color="purple" />
      </div>
      <div className="grid lg:grid-cols-2 gap-6 mb-8">
        <Card>
          <h3 className="text-lg font-bold text-slate-800 mb-4">Quick Actions</h3>
          <div className="grid grid-cols-2 gap-4">
            {[
              { label: 'Add User', icon: '👤', color: 'blue', path: '/admin/users/create' },
              { label: 'Add Class', icon: '🏫', color: 'green', path: '/admin/master-data/classes' },
              { label: 'Announcement', icon: '📢', color: 'amber', path: '/admin/announcements/create' },
              { label: 'Backup', icon: '💾', color: 'purple', path: '/admin/system' },
            ].map((action, i) => (
              <a key={i} href={action.path} className={`p-4 rounded-xl stat-card-${action.color} text-white flex items-center gap-3 hover:opacity-90 transition-opacity`}>
                <span className="text-2xl">{action.icon}</span>
                <span className="font-semibold">{action.label}</span>
              </a>
            ))}
          </div>
        </Card>
        <Card>
          <h3 className="text-lg font-bold text-slate-800 mb-4">Users by Role</h3>
          <div className="space-y-4">
            {[
              { role: 'Students', count: 1245, total: 1458, color: 'blue' },
              { role: 'Parents', count: 98, total: 1458, color: 'purple' },
              { role: 'Teachers', count: 68, total: 1458, color: 'green' },
              { role: 'Principals', count: 2, total: 1458, color: 'amber' },
              { role: 'Admins', count: 5, total: 1458, color: 'rose' },
            ].map((item, i) => (
              <div key={i}>
                <div className="flex justify-between text-sm mb-1"><span className="text-slate-600">{item.role}</span><span className="font-medium">{item.count}</span></div>
                <div className="h-2 bg-slate-100 rounded-full"><div className={`h-full stat-card-${item.color} rounded-full`} style={{width: `${(item.count/item.total)*100}%`}} /></div>
              </div>
            ))}
          </div>
        </Card>
      </div>
      <Card>
        <div className="flex items-center justify-between mb-6">
          <h3 className="text-lg font-bold text-slate-800">System Activity</h3>
          <span className="text-sm text-slate-500">Last 24 hours</span>
        </div>
        <Table headers={['Time', 'User', 'Action', 'Details', 'Status']}>
          {[
            { time: '10:45', user: 'Admin', action: 'User Created', detail: 'Added new teacher: John Doe', status: 'success' },
            { time: '09:30', user: 'System', action: 'Backup Completed', detail: 'Daily automated backup', status: 'success' },
            { time: '08:15', user: 'Admin', action: 'Announcement', detail: 'New announcement published', status: 'success' },
          ].map((log, i) => (
            <tr key={i}><td className="text-sm text-slate-500">{log.time}</td><td className="font-medium">{log.user}</td><td>{log.action}</td><td className="text-sm text-slate-500">{log.detail}</td><td><Badge variant="success">{log.status}</Badge></td></tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
