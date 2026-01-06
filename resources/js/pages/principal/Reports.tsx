import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Button } from '../../components/ui/index.tsx';
import { DashboardIcon, AcademicIcon, ReportsIcon, ApprovalsIcon, TeachersIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/principal/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/principal/academic', label: 'Academic', icon: <AcademicIcon /> },
  { path: '/principal/reports', label: 'Reports', icon: <ReportsIcon /> },
  { path: '/principal/approvals', label: 'Approvals', icon: <ApprovalsIcon /> },
  { path: '/principal/teachers', label: 'Teachers', icon: <TeachersIcon /> },
];

export default function PrincipalReports() {
  const reports = [
    { title: 'Academic Performance Report', desc: 'Semester 1 2025/2026', type: 'Academic' },
    { title: 'Attendance Summary Report', desc: 'Monthly - December 2025', type: 'Attendance' },
    { title: 'Teacher Performance Report', desc: 'Q4 2025', type: 'HR' },
    { title: 'Financial Report', desc: 'Semester 1 2025/2026', type: 'Finance' },
  ];

  return (
    <DashboardLayout role="principal" roleLabel="Principal Portal" userInitials="DW" userName="Dr. Widodo" userRole="School Principal" pageTitle="Reports" pageSubtitle="Generate and view reports" sidebarItems={sidebarItems}>
      <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        {reports.map((report, i) => (
          <Card key={i}>
            <div className="flex items-start gap-4">
              <div className="w-12 h-12 rounded-lg bg-primary-100 flex items-center justify-center text-2xl">📊</div>
              <div className="flex-1">
                <h3 className="font-bold text-slate-800">{report.title}</h3>
                <p className="text-sm text-slate-500">{report.desc}</p>
                <p className="text-xs text-primary-600 mt-1">{report.type}</p>
              </div>
            </div>
            <div className="flex gap-2 mt-4">
              <Button variant="primary" className="flex-1 py-2 text-sm">View</Button>
              <Button variant="secondary" className="py-2 text-sm">Export</Button>
            </div>
          </Card>
        ))}
        <Card className="border-2 border-dashed border-slate-300 flex flex-col items-center justify-center text-center">
          <div className="w-12 h-12 rounded-lg bg-slate-100 flex items-center justify-center text-2xl mb-2">+</div>
          <p className="font-medium text-slate-600">Generate New Report</p>
          <p className="text-sm text-slate-400">Custom report builder</p>
        </Card>
      </div>
    </DashboardLayout>
  );
}
