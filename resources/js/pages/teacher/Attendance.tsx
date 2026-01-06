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

export default function TeacherAttendance() {
  return (
    <DashboardLayout role="teacher" roleLabel="Teacher Portal" userInitials="SA" userName="Siti Aminah, S.Pd" userRole="Mathematics Teacher" pageTitle="Attendance" pageSubtitle="Record student attendance" sidebarItems={sidebarItems}>
      <Card>
        <div className="flex items-center justify-between mb-6">
          <h3 className="text-lg font-bold text-slate-800">Record Attendance</h3>
          <div className="flex gap-4">
            <select className="input w-48 py-2"><option>XII IPA 1</option><option>XII IPA 2</option></select>
            <input type="date" className="input w-48 py-2" defaultValue="2026-01-06" />
            <Button variant="primary">Save Attendance</Button>
          </div>
        </div>
        <Table headers={['No', 'Student Name', 'Present', 'Absent', 'Sick', 'Permission', 'Notes']}>
          {['Ahmad Santoso', 'Dewi Wulandari', 'Budi Prasetyo', 'Rina Handayani'].map((name, i) => (
            <tr key={i}>
              <td>{i + 1}</td>
              <td className="font-medium">{name}</td>
              <td><input type="radio" name={`attendance-${i}`} defaultChecked className="w-4 h-4" /></td>
              <td><input type="radio" name={`attendance-${i}`} className="w-4 h-4" /></td>
              <td><input type="radio" name={`attendance-${i}`} className="w-4 h-4" /></td>
              <td><input type="radio" name={`attendance-${i}`} className="w-4 h-4" /></td>
              <td><input type="text" className="input py-1 px-2" placeholder="Notes..." /></td>
            </tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
