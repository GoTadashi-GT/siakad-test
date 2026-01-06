import React from 'react';
import DashboardLayout from '../../components/layouts/DashboardLayout.tsx';
import { Card, Badge, Button, Table } from '../../components/ui/index.tsx';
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

const paymentsData = [
  { id: 'INV-2026-001', description: 'Tuition Fee - Semester 2', amount: 5000000, due: 'Jan 15, 2026', status: 'unpaid' },
  { id: 'INV-2025-012', description: 'Lab Fee', amount: 500000, due: 'Dec 20, 2025', status: 'paid', paidDate: 'Dec 15, 2025' },
  { id: 'INV-2025-011', description: 'Tuition Fee - Semester 1', amount: 5000000, due: 'Aug 15, 2025', status: 'paid', paidDate: 'Aug 10, 2025' },
];

const formatCurrency = (amount: number) => {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(amount);
};

export default function StudentPayments() {
  return (
    <DashboardLayout
      role="student"
      roleLabel="Student Portal"
      userInitials="AS"
      userName="Ahmad Santoso"
      userRole="Student - Class XII IPA 1"
      pageTitle="Payments"
      pageSubtitle="Manage your tuition and fee payments"
      sidebarItems={sidebarItems}
    >
      {/* Summary Cards */}
      <div className="grid md:grid-cols-3 gap-6 mb-8">
        <Card>
          <p className="text-sm text-slate-500 mb-1">Total Due</p>
          <p className="text-2xl font-bold text-red-600">{formatCurrency(5000000)}</p>
        </Card>
        <Card>
          <p className="text-sm text-slate-500 mb-1">Total Paid (This Year)</p>
          <p className="text-2xl font-bold text-green-600">{formatCurrency(5500000)}</p>
        </Card>
        <Card>
          <p className="text-sm text-slate-500 mb-1">Next Payment Due</p>
          <p className="text-2xl font-bold text-amber-600">Jan 15, 2026</p>
        </Card>
      </div>

      {/* Payments Table */}
      <Card>
        <h3 className="text-lg font-bold text-slate-800 mb-6">Payment History</h3>
        <Table headers={['Invoice', 'Description', 'Amount', 'Due Date', 'Status', 'Action']}>
          {paymentsData.map((item, index) => (
            <tr key={index}>
              <td className="font-medium">{item.id}</td>
              <td>{item.description}</td>
              <td className="font-semibold">{formatCurrency(item.amount)}</td>
              <td>{item.due}</td>
              <td>
                <Badge variant={item.status === 'paid' ? 'success' : 'danger'}>
                  {item.status === 'paid' ? 'Paid' : 'Unpaid'}
                </Badge>
              </td>
              <td>
                {item.status === 'unpaid' ? (
                  <Button variant="primary" className="py-1 px-3 text-sm">Pay Now</Button>
                ) : (
                  <Button variant="ghost" className="py-1 px-3 text-sm">Receipt</Button>
                )}
              </td>
            </tr>
          ))}
        </Table>
      </Card>
    </DashboardLayout>
  );
}
