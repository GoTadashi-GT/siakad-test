import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Button } from '../../components/ui/index.tsx';
import { DashboardIcon, GradesIcon, AttendanceIcon, MessagesIcon, PaymentsIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/parent/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/parent/grades', label: 'Grades', icon: <GradesIcon /> },
  { path: '/parent/attendance', label: 'Attendance', icon: <AttendanceIcon /> },
  { path: '/parent/messages', label: 'Messages', icon: <MessagesIcon /> },
  { path: '/parent/payments', label: 'Payments', icon: <PaymentsIcon /> },
];

export default function ParentMessages() {
  return (
    <DashboardLayout role="parent" roleLabel="Parent Portal" userInitials="BS" userName="Budi Santoso" userRole="Parent of Ahmad Santoso" pageTitle="Messages" pageSubtitle="Communicate with teachers" sidebarItems={sidebarItems}>
      <div className="grid lg:grid-cols-3 gap-6">
        <Card className="lg:col-span-1">
          <h3 className="font-bold text-slate-800 mb-4">Conversations</h3>
          <div className="space-y-2">
            {[
              { name: 'Mrs. Siti Aminah', subject: 'Mathematics', time: '2h ago' },
              { name: 'Mr. Budi Hartono', subject: 'Physics', time: '1d ago' },
              { name: 'Admin Office', subject: 'General', time: '3d ago' },
            ].map((conv, i) => (
              <div key={i} className="p-3 rounded-lg cursor-pointer hover:bg-slate-100 bg-slate-50">
                <p className="font-medium text-slate-800">{conv.name}</p>
                <p className="text-xs text-slate-500">{conv.subject} • {conv.time}</p>
              </div>
            ))}
          </div>
        </Card>
        <Card className="lg:col-span-2">
          <div className="flex items-center gap-3 mb-6 pb-4 border-b">
            <div className="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center font-semibold text-green-600">SA</div>
            <div><p className="font-bold text-slate-800">Mrs. Siti Aminah</p><p className="text-xs text-slate-500">Mathematics Teacher</p></div>
          </div>
          <div className="h-64 bg-slate-50 rounded-lg mb-4 p-4 flex items-center justify-center text-slate-400">
            Select a conversation to view messages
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
