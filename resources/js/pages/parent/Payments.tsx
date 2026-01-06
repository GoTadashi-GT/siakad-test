import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge, Button, Table } from '../../components/ui/index.tsx';
import { DashboardIcon, GradesIcon, AttendanceIcon, MessagesIcon, PaymentsIcon } from '../../components/icons/index.tsx';

const sidebarItems = [
  { path: '/parent/dashboard', label: 'Dashboard', icon: <DashboardIcon /> },
  { path: '/parent/grades', label: 'Grades', icon: <GradesIcon /> },
  { path: '/parent/attendance', label: 'Attendance', icon: <AttendanceIcon /> },
  { path: '/parent/messages', label: 'Messages', icon: <MessagesIcon /> },
  { path: '/parent/payments', label: 'Payments', icon: <PaymentsIcon /> },
];

export default function ParentPayments() {
  return (
    <DashboardLayout role="parent" roleLabel="Parent Portal" userInitials="BS" userName="Budi Santoso" userRole="Parent of Ahmad Santoso" pageTitle="Payments" pageSubtitle="Manage tuition and fee payments" sidebarItems={sidebarItems}>
      <div className="grid md:grid-cols-3 gap-6 mb-8">
        <Card><p className="text-sm text-slate-500">Total Due</p><p className="text-2xl font-bold text-red-600">Rp 5,000,000</p></Card>
        <Card><p className="text-sm text-slate-500">Total Paid (This Year)</p><p className="text-2xl font-bold text-green-600">Rp 5,500,000</p></Card>
        <Card><p className="text-sm text-slate-500">Next Payment Due</p><p className="text-2xl font-bold text-amber-600">Jan 15, 2026</p></Card>
      </div>
      <Card>
        <h3 className="text-lg font-bold text-slate-800 mb-6">Payment History</h3>
        <Table headers={['Invoice', 'Description', 'Amount', 'Due Date', 'Status', 'Action']}>
          {[
            { id: 'INV-2026-001', desc: 'Tuition Fee - Semester 2', amount: 'Rp 5,000,000', due: 'Jan 15, 2026', status: 'unpaid' },
            { id: 'INV-2025-012', desc: 'Lab Fee', amount: 'Rp 500,000', due: 'Dec 20, 2025', status: 'paid' },
            { id: 'INV-2025-011', desc: 'Tuition Fee - Semester 1', amount: 'Rp 5,000,000', due: 'Aug 15, 2025', status: 'paid' },
          ].map((item, i) => (
            <tr key={i}>
              <td className="font-medium">{item.id}</td><td>{item.desc}</td><td className="font-semibold">{item.amount}</td><td>{item.due}</td>
              <td><Badge variant={item.status === 'paid' ? 'success' : 'danger'}>{item.status === 'paid' ? 'Paid' : 'Unpaid'}</Badge></td>
              <td>{item.status === 'unpaid' ? <Button variant="primary" className="py-1 px-3 text-sm">Pay Now</Button> : <Button variant="ghost" className="py-1 px-3 text-sm">Receipt</Button>}</td>
            </tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
