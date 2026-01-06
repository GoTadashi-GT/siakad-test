import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge, Button, Table } from '../../components/ui/index.tsx';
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

export default function TeacherGrades() {
  return (
    <DashboardLayout role="teacher" roleLabel="Teacher Portal" userInitials="SA" userName="Siti Aminah, S.Pd" userRole="Mathematics Teacher" pageTitle="Grade Input" pageSubtitle="Enter and manage student grades" sidebarItems={sidebarItems}>
      <Card>
        <div className="flex items-center justify-between mb-6">
          <h3 className="text-lg font-bold text-slate-800">Grade Entry</h3>
          <div className="flex gap-4">
            <select className="input w-48 py-2"><option>XII IPA 1</option><option>XII IPA 2</option><option>XI IPA 1</option></select>
            <select className="input w-48 py-2"><option>Midterm Exam</option><option>Final Exam</option><option>Assignment 1</option></select>
            <Button variant="primary">Save Grades</Button>
          </div>
        </div>
        <Table headers={['No', 'Student Name', 'Student ID', 'Score', 'Status']}>
          {[
            { no: 1, name: 'Ahmad Santoso', id: '2024001234', score: 92, status: 'entered' },
            { no: 2, name: 'Dewi Wulandari', id: '2024001235', score: 88, status: 'entered' },
            { no: 3, name: 'Budi Prasetyo', id: '2024001236', score: null, status: 'pending' },
            { no: 4, name: 'Rina Handayani', id: '2024001237', score: 85, status: 'entered' },
          ].map((item) => (
            <tr key={item.no}>
              <td>{item.no}</td>
              <td className="font-medium">{item.name}</td>
              <td>{item.id}</td>
              <td><input type="number" className="input w-24 py-1 text-center" defaultValue={item.score || ''} placeholder="0-100" /></td>
              <td><Badge variant={item.status === 'entered' ? 'success' : 'warning'}>{item.status === 'entered' ? 'Entered' : 'Pending'}</Badge></td>
            </tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
