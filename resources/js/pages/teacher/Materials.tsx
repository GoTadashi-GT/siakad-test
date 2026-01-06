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

export default function TeacherMaterials() {
  const materials = [
    { title: 'Chapter 5: Calculus Introduction', type: 'PDF', class: 'XII IPA 1', uploaded: 'Jan 3, 2026', downloads: 28 },
    { title: 'Video: Derivative Basics', type: 'Video', class: 'XII IPA 1', uploaded: 'Jan 2, 2026', downloads: 30 },
    { title: 'Practice Problems Set', type: 'PDF', class: 'XI IPA 1', uploaded: 'Dec 28, 2025', downloads: 32 },
  ];

  return (
    <DashboardLayout role="teacher" roleLabel="Teacher Portal" userInitials="SA" userName="Siti Aminah, S.Pd" userRole="Mathematics Teacher" pageTitle="Materials" pageSubtitle="Upload and manage learning materials" sidebarItems={sidebarItems}>
      <div className="flex justify-end mb-6">
        <Button variant="primary">+ Upload Material</Button>
      </div>
      <div className="space-y-4">
        {materials.map((item, i) => (
          <Card key={i} className="flex items-center justify-between">
            <div className="flex items-center gap-4">
              <div className={`w-12 h-12 rounded-lg flex items-center justify-center ${item.type === 'PDF' ? 'bg-red-100 text-red-600' : 'bg-purple-100 text-purple-600'}`}>
                {item.type === 'PDF' ? '📄' : '🎥'}
              </div>
              <div>
                <h3 className="font-bold text-slate-800">{item.title}</h3>
                <p className="text-sm text-slate-500">{item.class} • Uploaded: {item.uploaded}</p>
              </div>
            </div>
            <div className="flex items-center gap-4">
              <Badge variant="info">{item.downloads} downloads</Badge>
              <Button variant="ghost" className="py-2 text-sm">Edit</Button>
              <Button variant="ghost" className="py-2 text-sm text-red-600">Delete</Button>
            </div>
          </Card>
        ))}
      </div>
    </DashboardLayout>
  );
}
