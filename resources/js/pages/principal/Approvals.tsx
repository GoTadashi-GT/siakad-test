import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge, Button } from '../../components/ui/index.tsx';
import { DashboardIcon, AcademicIcon, ReportsIcon, ApprovalsIcon, TeachersIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/principal/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/principal/academic', label: 'Academic', icon: <AcademicIcon /> },
  { path: '/principal/reports', label: 'Reports', icon: <ReportsIcon /> },
  { path: '/principal/approvals', label: 'Approvals', icon: <ApprovalsIcon /> },
  { path: '/principal/teachers', label: 'Teachers', icon: <TeachersIcon /> },
];

export default function PrincipalApprovals() {
  const approvals = [
    { id: 1, title: 'Leave Request - Mrs. Siti Aminah', type: 'Teacher Leave', submitted: 'Jan 5, 2026', status: 'pending', priority: 'high' },
    { id: 2, title: 'New Subject Proposal: Data Science', type: 'Curriculum', submitted: 'Jan 3, 2026', status: 'pending', priority: 'medium' },
    { id: 3, title: 'Budget Request - Science Lab Equipment', type: 'Finance', submitted: 'Jan 2, 2026', status: 'pending', priority: 'high' },
    { id: 4, title: 'Field Trip Permission - Grade XI', type: 'Activity', submitted: 'Dec 30, 2025', status: 'approved', priority: 'low' },
  ];

  return (
    <DashboardLayout role="principal" roleLabel="Principal Portal" userInitials="DW" userName="Dr. Widodo" userRole="School Principal" pageTitle="Approvals" pageSubtitle="Review and approve requests" sidebarItems={sidebarItems}>
      <div className="grid md:grid-cols-3 gap-6 mb-8">
        <Card><p className="text-sm text-slate-500">Pending</p><p className="text-3xl font-bold text-amber-600">3</p></Card>
        <Card><p className="text-sm text-slate-500">Approved (This Month)</p><p className="text-3xl font-bold text-green-600">12</p></Card>
        <Card><p className="text-sm text-slate-500">Rejected</p><p className="text-3xl font-bold text-red-600">2</p></Card>
      </div>
      <Card>
        <h3 className="text-lg font-bold text-slate-800 mb-6">All Requests</h3>
        <div className="space-y-4">
          {approvals.map((item) => (
            <div key={item.id} className="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
              <div className="flex items-center gap-4">
                <div className={`w-2 h-12 rounded-full ${item.priority === 'high' ? 'bg-red-500' : item.priority === 'medium' ? 'bg-amber-500' : 'bg-green-500'}`} />
                <div>
                  <h4 className="font-semibold text-slate-800">{item.title}</h4>
                  <p className="text-sm text-slate-500">{item.type} • Submitted: {item.submitted}</p>
                </div>
              </div>
              <div className="flex items-center gap-4">
                <Badge variant={item.status === 'pending' ? 'warning' : 'success'}>{item.status === 'pending' ? 'Pending' : 'Approved'}</Badge>
                {item.status === 'pending' && (
                  <div className="flex gap-2">
                    <Button variant="primary" className="py-1 px-3 text-sm">Approve</Button>
                    <Button variant="ghost" className="py-1 px-3 text-sm text-red-600">Reject</Button>
                  </div>
                )}
              </div>
            </div>
          ))}
        </div>
      </Card>
    </DashboardLayout>
  );
}
