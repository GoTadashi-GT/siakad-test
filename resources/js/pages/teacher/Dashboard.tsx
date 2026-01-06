import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Badge, StatCard, Button, Table } from '../../components/ui/index.tsx';
import {
  DashboardIcon,
  ClassesIcon,
  GradesIcon,
  AttendanceIcon,
  AssignmentsIcon,
  MaterialsIcon,
  MessagesIcon,
} from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/teacher/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/teacher/classes', label: 'My Classes', icon: <ClassesIcon /> },
  { path: '/teacher/grades', label: 'Grade Input', icon: <GradesIcon /> },
  { path: '/teacher/attendance', label: 'Attendance', icon: <AttendanceIcon /> },
  { path: '/teacher/assignments', label: 'Assignments', icon: <AssignmentsIcon /> },
  { path: '/teacher/materials', label: 'Materials', icon: <MaterialsIcon /> },
  { path: '/teacher/messages', label: 'Messages', icon: <MessagesIcon /> },
];

export default function TeacherDashboard() {
  return (
    <DashboardLayout
      role="teacher"
      roleLabel="Teacher Portal"
      userInitials="SA"
      userName="Siti Aminah, S.Pd"
      userRole="Mathematics Teacher"
      pageTitle="Dashboard"
      pageSubtitle="Manage your classes and student progress"
      sidebarItems={sidebarItems}
    >
      {/* Stats Cards */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <StatCard
          title="My Classes"
          value="6"
          icon={<ClassesIcon />}
          color="blue"
        />
        <StatCard
          title="Total Students"
          value="186"
          icon={<svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>}
          color="green"
        />
        <StatCard
          title="Pending Tasks"
          value="8"
          icon={<svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>}
          color="amber"
        />
        <StatCard
          title="Submissions to Review"
          value="24"
          icon={<AssignmentsIcon />}
          color="purple"
        />
      </div>

      <div className="grid lg:grid-cols-3 gap-6 mb-8">
        {/* Today's Schedule */}
        <div className="lg:col-span-2 card p-6">
          <div className="flex items-center justify-between mb-6">
            <h3 className="text-lg font-bold text-slate-800">Today's Teaching Schedule</h3>
            <span className="text-sm text-slate-500">Monday, January 5, 2026</span>
          </div>
          <div className="space-y-4">
            {[
              { time: '07:30', end: '08:30', class: 'XII IPA 1', room: '301', students: 32, status: 'ongoing' },
              { time: '08:45', end: '09:45', class: 'XII IPA 2', room: '302', students: 30, status: 'next' },
              { time: '10:00', end: '11:00', class: 'XI IPA 1', room: '201', students: 34, status: 'upcoming' },
              { time: '13:00', end: '14:00', class: 'X IPA 1', room: '101', students: 32, status: 'upcoming' },
            ].map((item, index) => (
              <div key={index} className={`flex items-center gap-4 p-4 rounded-xl ${item.status === 'ongoing' ? 'bg-green-50 border-l-4 border-green-500' : 'bg-slate-50'}`}>
                <div className="w-16 text-center">
                  <div className={`text-sm font-bold ${item.status === 'ongoing' ? 'text-green-600' : 'text-slate-600'}`}>{item.time}</div>
                  <div className="text-xs text-slate-400">{item.end}</div>
                </div>
                <div className="flex-1">
                  <h4 className="font-semibold text-slate-800">{item.class} - Mathematics</h4>
                  <p className="text-sm text-slate-500">Room {item.room} • {item.students} Students</p>
                </div>
                {item.status === 'ongoing' && (
                  <>
                    <Badge variant="success">Ongoing</Badge>
                    <Button variant="primary" className="py-2 text-sm">Take Attendance</Button>
                  </>
                )}
                {item.status === 'next' && <Badge variant="info">Next</Badge>}
              </div>
            ))}
          </div>
        </div>

        {/* Pending Tasks */}
        <div className="card p-6">
          <div className="flex items-center justify-between mb-6">
            <h3 className="text-lg font-bold text-slate-800">Pending Tasks</h3>
            <Badge variant="warning">8 tasks</Badge>
          </div>
          <div className="space-y-4">
            {[
              { task: 'Grade XII IPA 1 Exam', due: 'Today', urgent: true },
              { task: 'Submit XI IPA 1 Grades', due: 'Tomorrow', urgent: true },
              { task: 'Review homework submissions', due: 'Jan 7', urgent: false },
              { task: 'Prepare exam questions', due: 'Jan 10', urgent: false },
              { task: 'Upload lesson materials', due: 'Jan 12', urgent: false },
            ].map((item, index) => (
              <div key={index} className={`flex items-start gap-3 p-3 rounded-lg ${item.urgent ? (item.due === 'Today' ? 'bg-red-50 border-l-4 border-red-500' : 'bg-amber-50 border-l-4 border-amber-500') : 'bg-slate-50'}`}>
                <input type="checkbox" className="mt-1 w-4 h-4 rounded border-slate-300" />
                <div>
                  <p className="font-medium text-slate-800 text-sm">{item.task}</p>
                  <p className={`text-xs ${item.urgent ? (item.due === 'Today' ? 'text-red-600' : 'text-amber-600') : 'text-slate-500'}`}>Due: {item.due}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* My Classes Overview */}
      <div className="card p-6 mb-8">
        <div className="flex items-center justify-between mb-6">
          <h3 className="text-lg font-bold text-slate-800">My Classes</h3>
          <a href="/teacher/classes" className="text-primary-600 hover:text-primary-700 text-sm font-medium">Manage Classes</a>
        </div>
        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
          {['XII IPA 1', 'XII IPA 2', 'XI IPA 1', 'XI IPA 2', 'X IPA 1', 'X IPA 2'].map((cls, i) => (
            <a key={i} href={`/teacher/classes/${i+1}`} className="p-4 rounded-xl border-2 border-transparent bg-slate-50 hover:border-primary-500 hover:bg-primary-50 transition-all">
              <div className="flex items-center justify-between mb-3">
                <h4 className="font-bold text-slate-800">{cls}</h4>
                <Badge variant="success">Active</Badge>
              </div>
              <div className="flex items-center gap-4 text-sm text-slate-600">
                <span>👥 {30 + i}</span>
                <span>📊 Avg: {76 + i * 2}</span>
              </div>
            </a>
          ))}
        </div>
      </div>

      {/* Recent Submissions */}
      <div className="card p-6">
        <div className="flex items-center justify-between mb-6">
          <h3 className="text-lg font-bold text-slate-800">Recent Submissions</h3>
          <a href="/teacher/assignments" className="text-primary-600 hover:text-primary-700 text-sm font-medium">View All</a>
        </div>
        <Table headers={['Student', 'Class', 'Assignment', 'Submitted', 'Status', 'Action']}>
          {[
            { name: 'Ahmad Santoso', initials: 'AS', class: 'XII IPA 1', assignment: 'Chapter 5 Exercises', time: '2 hours ago', status: 'pending' },
            { name: 'Dewi Wulandari', initials: 'DW', class: 'XII IPA 1', assignment: 'Chapter 5 Exercises', time: '3 hours ago', status: 'pending' },
            { name: 'Rina Handayani', initials: 'RH', class: 'XI IPA 1', assignment: 'Quadratic Equations Quiz', time: 'Yesterday', status: 'graded' },
          ].map((item, index) => (
            <tr key={index}>
              <td className="flex items-center gap-3">
                <div className="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-600 font-semibold text-sm">{item.initials}</div>
                {item.name}
              </td>
              <td>{item.class}</td>
              <td>{item.assignment}</td>
              <td className="text-sm text-slate-500">{item.time}</td>
              <td><Badge variant={item.status === 'pending' ? 'warning' : 'success'}>{item.status === 'pending' ? 'Pending Review' : 'Graded'}</Badge></td>
              <td><Button variant={item.status === 'pending' ? 'secondary' : 'ghost'} className="text-sm py-1 px-3">{item.status === 'pending' ? 'Review' : 'View'}</Button></td>
            </tr>
          ))}
        </Table>
      </div>
    </DashboardLayout>
  );
}
