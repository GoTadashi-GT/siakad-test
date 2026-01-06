import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge } from '../../components/ui/index.tsx';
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

export default function TeacherClasses() {
  const classes = [
    { name: 'XII IPA 1', students: 32, avg: 85, schedule: 'Mon, Wed, Fri - 07:30' },
    { name: 'XII IPA 2', students: 30, avg: 82, schedule: 'Mon, Wed, Fri - 08:45' },
    { name: 'XI IPA 1', students: 34, avg: 78, schedule: 'Tue, Thu - 07:30' },
    { name: 'XI IPA 2', students: 32, avg: 80, schedule: 'Tue, Thu - 08:45' },
    { name: 'X IPA 1', students: 32, avg: 76, schedule: 'Mon, Wed - 13:00' },
    { name: 'X IPA 2', students: 26, avg: 79, schedule: 'Tue, Fri - 13:00' },
  ];

  return (
    <DashboardLayout role="teacher" roleLabel="Teacher Portal" userInitials="SA" userName="Siti Aminah, S.Pd" userRole="Mathematics Teacher" pageTitle="My Classes" pageSubtitle="Manage your assigned classes" sidebarItems={sidebarItems}>
      <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        {classes.map((cls, i) => (
          <Card key={i}>
            <div className="flex items-center justify-between mb-4">
              <h3 className="text-xl font-bold text-slate-800">{cls.name}</h3>
              <Badge variant="success">Active</Badge>
            </div>
            <p className="text-sm text-slate-500 mb-4">Mathematics</p>
            <div className="space-y-2 text-sm">
              <div className="flex justify-between"><span className="text-slate-500">Students:</span><span className="font-medium">{cls.students}</span></div>
              <div className="flex justify-between"><span className="text-slate-500">Class Average:</span><span className="font-medium">{cls.avg}%</span></div>
              <div className="flex justify-between"><span className="text-slate-500">Schedule:</span><span className="font-medium text-xs">{cls.schedule}</span></div>
            </div>
            <div className="flex gap-2 mt-4">
              <button className="btn btn-primary flex-1 py-2 text-sm">View Students</button>
              <button className="btn btn-secondary flex-1 py-2 text-sm">Take Attendance</button>
            </div>
          </Card>
        ))}
      </div>
    </DashboardLayout>
  );
}
