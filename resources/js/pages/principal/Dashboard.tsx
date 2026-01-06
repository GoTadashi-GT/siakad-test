import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Badge, StatCard, Card, Table } from '../../components/ui/index.tsx';
import { DashboardIcon, AcademicIcon, ReportsIcon, ApprovalsIcon, TeachersIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/principal/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/principal/academic', label: 'Academic', icon: <AcademicIcon /> },
  { path: '/principal/reports', label: 'Reports', icon: <ReportsIcon /> },
  { path: '/principal/approvals', label: 'Approvals', icon: <ApprovalsIcon /> },
  { path: '/principal/teachers', label: 'Teachers', icon: <TeachersIcon /> },
];

export default function PrincipalDashboard() {
  return (
    <DashboardLayout role="principal" roleLabel="Principal Portal" userInitials="DW" userName="Dr. Widodo" userRole="School Principal" pageTitle="Dashboard" pageSubtitle="School performance overview" sidebarItems={sidebarItems}>
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <StatCard title="Total Students" value="1,245" icon={<DashboardIcon />} color="blue" />
        <StatCard title="Total Teachers" value="68" icon={<TeachersIcon />} color="green" />
        <StatCard title="Average Attendance" value="94.5%" icon={<DashboardIcon />} color="amber" />
        <StatCard title="Pending Approvals" value="5" icon={<ApprovalsIcon />} color="purple" badge={<Badge variant="warning">Action</Badge>} />
      </div>
      <div className="grid lg:grid-cols-2 gap-6 mb-8">
        <Card>
          <h3 className="text-lg font-bold text-slate-800 mb-4">Academic Performance Overview</h3>
          <div className="space-y-4">
            {[
              { level: 'Grade XII', students: 380, avgGPA: 3.45, attendance: 95 },
              { level: 'Grade XI', students: 420, avgGPA: 3.32, attendance: 94 },
              { level: 'Grade X', students: 445, avgGPA: 3.28, attendance: 93 },
            ].map((item, i) => (
              <div key={i} className="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                <div><h4 className="font-semibold text-slate-800">{item.level}</h4><p className="text-sm text-slate-500">{item.students} students</p></div>
                <div className="flex gap-6 text-sm"><span>GPA: <strong>{item.avgGPA}</strong></span><span>Attendance: <strong>{item.attendance}%</strong></span></div>
              </div>
            ))}
          </div>
        </Card>
        <Card>
          <h3 className="text-lg font-bold text-slate-800 mb-4">Pending Approvals</h3>
          <div className="space-y-3">
            {[
              { title: 'Leave Request - Mrs. Aminah', type: 'Teacher Leave', submitted: '2h ago' },
              { title: 'New Subject Proposal', type: 'Curriculum', submitted: '1d ago' },
              { title: 'Budget Request - Science Lab', type: 'Finance', submitted: '2d ago' },
            ].map((item, i) => (
              <div key={i} className="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                <div><p className="font-medium text-slate-800">{item.title}</p><p className="text-xs text-slate-500">{item.type} • {item.submitted}</p></div>
                <div className="flex gap-2"><button className="btn btn-primary py-1 px-3 text-sm">Approve</button><button className="btn btn-ghost py-1 px-3 text-sm">View</button></div>
              </div>
            ))}
          </div>
        </Card>
      </div>
      <Card>
        <h3 className="text-lg font-bold text-slate-800 mb-4">Top Performing Students</h3>
        <Table headers={['Rank', 'Student', 'Class', 'GPA', 'Attendance']}>
          {[
            { rank: 1, name: 'Dewi Wulandari', class: 'XII IPA 1', gpa: 3.95, attendance: 98 },
            { rank: 2, name: 'Rina Handayani', class: 'XII IPA 2', gpa: 3.90, attendance: 97 },
            { rank: 3, name: 'Ahmad Santoso', class: 'XII IPA 1', gpa: 3.75, attendance: 95 },
          ].map((s) => (
            <tr key={s.rank}><td><Badge variant="info">#{s.rank}</Badge></td><td className="font-medium">{s.name}</td><td>{s.class}</td><td>{s.gpa}</td><td>{s.attendance}%</td></tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
