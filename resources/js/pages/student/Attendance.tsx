import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge, Table } from '../../components/ui/index.tsx';
import {
  DashboardIcon,
  ProfileIcon,
  ScheduleIcon,
  GradesIcon,
  AttendanceIcon,
  AssignmentsIcon,
  PaymentsIcon,
} from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/student/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/student/profile', label: 'Profile', icon: <ProfileIcon /> },
  { path: '/student/schedule', label: 'Schedule', icon: <ScheduleIcon /> },
  { path: '/student/grades', label: 'Grades', icon: <GradesIcon /> },
  { path: '/student/attendance', label: 'Attendance', icon: <AttendanceIcon /> },
  { path: '/student/assignments', label: 'Assignments', icon: <AssignmentsIcon /> },
  { path: '/student/payments', label: 'Payments', icon: <PaymentsIcon /> },
];

const attendanceData = [
  { date: 'Jan 6, 2026', day: 'Monday', status: 'Present', checkIn: '07:15', checkOut: '15:30' },
  { date: 'Jan 3, 2026', day: 'Friday', status: 'Present', checkIn: '07:20', checkOut: '15:25' },
  { date: 'Jan 2, 2026', day: 'Thursday', status: 'Present', checkIn: '07:10', checkOut: '15:30' },
  { date: 'Jan 1, 2026', day: 'Wednesday', status: 'Holiday', checkIn: '-', checkOut: '-' },
  { date: 'Dec 31, 2025', day: 'Tuesday', status: 'Present', checkIn: '07:25', checkOut: '15:20' },
  { date: 'Dec 30, 2025', day: 'Monday', status: 'Sick', checkIn: '-', checkOut: '-' },
];

export default function StudentAttendance() {
  return (
    <DashboardLayout
      role="student"
      roleLabel="Student Portal"
      userInitials="AS"
      userName="Ahmad Santoso"
      userRole="Student - Class XII IPA 1"
      pageTitle="Attendance"
      pageSubtitle="Track your attendance records"
      sidebarItems={sidebarItems}
    >
      {/* Summary Cards */}
      <div className="grid md:grid-cols-4 gap-6 mb-8">
        <Card>
          <p className="text-sm text-slate-500 mb-1">Present</p>
          <p className="text-3xl font-bold text-green-600">95</p>
        </Card>
        <Card>
          <p className="text-sm text-slate-500 mb-1">Absent</p>
          <p className="text-3xl font-bold text-red-600">2</p>
        </Card>
        <Card>
          <p className="text-sm text-slate-500 mb-1">Sick Leave</p>
          <p className="text-3xl font-bold text-amber-600">3</p>
        </Card>
        <Card>
          <p className="text-sm text-slate-500 mb-1">Attendance Rate</p>
          <p className="text-3xl font-bold text-primary-600">95%</p>
        </Card>
      </div>

      {/* Attendance Table */}
      <Card>
        <div className="flex items-center justify-between mb-6">
          <h3 className="text-lg font-bold text-slate-800">Attendance History</h3>
          <select className="input w-48 py-2">
            <option>January 2026</option>
            <option>December 2025</option>
            <option>November 2025</option>
          </select>
        </div>

        <Table headers={['Date', 'Day', 'Status', 'Check In', 'Check Out']}>
          {attendanceData.map((item, index) => (
            <tr key={index}>
              <td className="font-medium">{item.date}</td>
              <td>{item.day}</td>
              <td>
                <Badge variant={
                  item.status === 'Present' ? 'success' :
                  item.status === 'Sick' ? 'warning' :
                  item.status === 'Holiday' ? 'info' : 'danger'
                }>
                  {item.status}
                </Badge>
              </td>
              <td>{item.checkIn}</td>
              <td>{item.checkOut}</td>
            </tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
