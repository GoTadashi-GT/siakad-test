import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Button } from '../../components/ui/index.tsx';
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

export default function TeacherMessages() {
  const conversations = [
    { name: 'Budi Santoso (Parent)', avatar: 'BS', lastMessage: 'Thank you for updating me about Ahmad\'s progress.', time: '2h ago', unread: true },
    { name: 'Dewi Wulandari', avatar: 'DW', lastMessage: 'I have a question about the homework assignment.', time: '1d ago', unread: false },
    { name: 'Admin Office', avatar: 'AO', lastMessage: 'Please submit your semester grades by January 15.', time: '2d ago', unread: false },
  ];

  return (
    <DashboardLayout role="teacher" roleLabel="Teacher Portal" userInitials="SA" userName="Siti Aminah, S.Pd" userRole="Mathematics Teacher" pageTitle="Messages" pageSubtitle="Communicate with students and parents" sidebarItems={sidebarItems}>
      <div className="grid lg:grid-cols-3 gap-6">
        <Card className="lg:col-span-1">
          <div className="flex items-center justify-between mb-4">
            <h3 className="font-bold text-slate-800">Conversations</h3>
            <Button variant="primary" className="py-1 px-3 text-sm">+ New</Button>
          </div>
          <div className="space-y-2">
            {conversations.map((conv, i) => (
              <div key={i} className={`p-3 rounded-lg cursor-pointer hover:bg-slate-100 ${conv.unread ? 'bg-primary-50' : ''}`}>
                <div className="flex items-center gap-3">
                  <div className="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center font-semibold text-slate-600">{conv.avatar}</div>
                  <div className="flex-1 min-w-0">
                    <p className={`font-medium text-slate-800 truncate ${conv.unread ? 'font-bold' : ''}`}>{conv.name}</p>
                    <p className="text-xs text-slate-500 truncate">{conv.lastMessage}</p>
                  </div>
                  <span className="text-xs text-slate-400">{conv.time}</span>
                </div>
              </div>
            ))}
          </div>
        </Card>
        <Card className="lg:col-span-2">
          <div className="flex items-center gap-3 mb-6 pb-4 border-b">
            <div className="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center font-semibold text-slate-600">BS</div>
            <div>
              <p className="font-bold text-slate-800">Budi Santoso (Parent)</p>
              <p className="text-xs text-slate-500">Parent of Ahmad Santoso - XII IPA 1</p>
            </div>
          </div>
          <div className="h-64 bg-slate-50 rounded-lg mb-4 p-4 overflow-y-auto">
            <div className="space-y-4">
              <div className="flex justify-start"><div className="bg-white p-3 rounded-lg max-w-xs shadow-sm"><p className="text-sm">Hello, how is Ahmad doing in Mathematics?</p><span className="text-xs text-slate-400">2h ago</span></div></div>
              <div className="flex justify-end"><div className="bg-primary-500 text-white p-3 rounded-lg max-w-xs"><p className="text-sm">Ahmad is doing great! His midterm score was 92.</p><span className="text-xs text-blue-100">2h ago</span></div></div>
              <div className="flex justify-start"><div className="bg-white p-3 rounded-lg max-w-xs shadow-sm"><p className="text-sm">Thank you for updating me about Ahmad's progress.</p><span className="text-xs text-slate-400">2h ago</span></div></div>
            </div>
          </div>
          <div className="flex gap-2">
            <input type="text" className="input flex-1" placeholder="Type your message..." />
            <Button variant="primary">Send</Button>
          </div>
        </Card>
      </div>
    </DashboardLayout>
  );
}
