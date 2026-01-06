import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge, Button } from '../../components/ui/index.tsx';
import { DashboardIcon, ClassesIcon, GradesIcon, AttendanceIcon, AssignmentsIcon, MaterialsIcon, MessagesIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/teacher/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/teacher/classes', label: 'My Classes', icon: <ClassesIcon /> },
  { path: '/teacher/grades', label: 'Grade Input', icon: <GradesIcon /> },
  { path: '/teacher/attendance', label: 'Attendance', icon: <AttendanceIcon /> },
  { path: '/teacher/assignments', label: 'Assignments', icon: <AssignmentsIcon /> },
  { path: '/teacher/materials', label: 'Materials', icon: <MaterialsIcon /> },
  { path: '/teacher/messages', label: 'Messages', icon: <MessagesIcon /> },
];

export default function TeacherAssignments() {
  const assignments = [
    { title: 'Chapter 5 Exercises', class: 'XII IPA 1', due: 'Jan 8, 2026', submissions: 28, total: 32 },
    { title: 'Quadratic Equations Quiz', class: 'XI IPA 1', due: 'Jan 10, 2026', submissions: 15, total: 34 },
    { title: 'Algebra Practice', class: 'X IPA 1', due: 'Jan 12, 2026', submissions: 10, total: 32 },
  ];

  return (
    <DashboardLayout role="teacher" roleLabel="Teacher Portal" userInitials="SA" userName="Siti Aminah, S.Pd" userRole="Mathematics Teacher" pageTitle="Assignments" pageSubtitle="Create and manage assignments" sidebarItems={sidebarItems}>
      <div className="flex justify-end mb-6">
        <Button variant="primary">+ Create Assignment</Button>
      </div>
      <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        {assignments.map((item, i) => (
          <Card key={i}>
            <h3 className="text-lg font-bold text-slate-800 mb-2">{item.title}</h3>
            <p className="text-sm text-slate-500 mb-4">{item.class}</p>
            <div className="space-y-2 text-sm mb-4">
              <div className="flex justify-between"><span className="text-slate-500">Due:</span><span className="font-medium">{item.due}</span></div>
              <div className="flex justify-between"><span className="text-slate-500">Submissions:</span><span className="font-medium">{item.submissions}/{item.total}</span></div>
            </div>
            <div className="h-2 bg-slate-100 rounded-full mb-4">
              <div className="h-full bg-primary-500 rounded-full" style={{width: `${(item.submissions/item.total)*100}%`}} />
            </div>
            <div className="flex gap-2">
              <Button variant="primary" className="flex-1 py-2 text-sm">View Submissions</Button>
              <Button variant="secondary" className="py-2 text-sm">Edit</Button>
            </div>
          </Card>
        ))}
      </div>
    </DashboardLayout>
  );
}
