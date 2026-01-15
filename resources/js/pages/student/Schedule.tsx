import React from "react";
import DashboardLayout from "../../components/layouts/DashboardLayout.tsx";
import { Card, Badge } from "../../components/ui/index.tsx";
import {
    DashboardIcon,
    ProfileIcon,
    ScheduleIcon,
    GradesIcon,
    AttendanceIcon,
    AssignmentsIcon,
    PaymentsIcon,
} from "../../components/icons/index.tsx";

const sidebarItems = [
    { path: "/student/dashboard", label: "Dashboard", icon: <DashboardIcon /> },
    { path: "/student/profile", label: "Profile", icon: <ProfileIcon /> },
    { path: "/student/schedule", label: "Schedule", icon: <ScheduleIcon /> },
    { path: "/student/grades", label: "Grades", icon: <GradesIcon /> },
    {
        path: "/student/attendance",
        label: "Attendance",
        icon: <AttendanceIcon />,
    },
    {
        path: "/student/assignments",
        label: "Assignments",
        icon: <AssignmentsIcon />,
    },
    { path: "/student/payments", label: "Payments", icon: <PaymentsIcon /> },
];

const days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"];

const scheduleData = [
    {
        day: "Monday",
        slots: [
            {
                time: "07:30 - 08:30",
                subject: "Mathematics",
                teacher: "Mrs. Siti Amanah",
                room: "301",
            },
            {
                time: "08:45 - 09:45",
                subject: "Physics",
                teacher: "Mr. Budi Hartono",
                room: "Lab 2",
            },
            {
                time: "10:00 - 11:00",
                subject: "Chemistry",
                teacher: "Mrs. Dewi Lestari",
                room: "Lab 1",
            },
            {
                time: "11:15 - 12:15",
                subject: "English",
                teacher: "Mrs. Sarah Johnson",
                room: "205",
            },
        ],
    },
    {
        day: "Tuesday",
        slots: [
            {
                time: "07:30 - 08:30",
                subject: "Biology",
                teacher: "Mr. Agus Wijaya",
                room: "Lab 3",
            },
            {
                time: "08:45 - 09:45",
                subject: "Indonesian",
                teacher: "Mrs. Rina Susanti",
                room: "301",
            },
            {
                time: "10:00 - 11:00",
                subject: "History",
                teacher: "Mr. Joko Widodo",
                room: "202",
            },
            {
                time: "11:15 - 12:15",
                subject: "PE",
                teacher: "Mr. Andi Prasetyo",
                room: "Field",
            },
        ],
    },
];

export default function StudentSchedule() {
    return (
        <DashboardLayout
            role="student"
            roleLabel="Student Portal"
            userInitials="AS"
            userName="Ahmad Santoso"
            userRole="Student - Class XII IPA 1"
            pageTitle="Class Schedule"
            pageSubtitle="Your weekly class schedule"
            sidebarItems={sidebarItems}
        >
            <Card>
                <div className="flex items-center justify-between mb-6">
                    <h3 className="text-lg font-bold text-slate-800">
                        Weekly Schedule
                    </h3>
                    <Badge variant="info">Semester 2 - 2025/2026</Badge>
                </div>

                <div className="overflow-x-auto">
                    <table className="table w-full">
                        <thead>
                            <tr>
                                <th className="w-32">Time</th>
                                {days.map((day) => (
                                    <th key={day}>{day}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody>
                            {[
                                "07:30 - 08:30",
                                "08:45 - 09:45",
                                "10:00 - 11:00",
                                "11:15 - 12:15",
                                "13:00 - 14:00",
                                "14:15 - 15:15",
                            ].map((time, idx) => (
                                <tr key={time}>
                                    <td className="font-medium text-slate-600">
                                        {time}
                                    </td>
                                    {days.map((day) => {
                                        const dayData = scheduleData.find(
                                            (d) => d.day === day,
                                        );
                                        const slot = dayData?.slots.find(
                                            (s) => s.time === time,
                                        );
                                        return (
                                            <td key={day}>
                                                {slot ? (
                                                    <div className="p-2 bg-primary-50 rounded-lg">
                                                        <p className="font-semibold text-primary-700">
                                                            {slot.subject}
                                                        </p>
                                                        <p className="text-xs text-slate-500">
                                                            {slot.teacher}
                                                        </p>
                                                        <p className="text-xs text-slate-400">
                                                            Room {slot.room}
                                                        </p>
                                                    </div>
                                                ) : (
                                                    <div className="p-2 bg-slate-50 rounded-lg text-center text-slate-400">
                                                        -
                                                    </div>
                                                )}
                                            </td>
                                        );
                                    })}
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </Card>
        </DashboardLayout>
    );
}
