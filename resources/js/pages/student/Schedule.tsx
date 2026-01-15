import React, { useState, useEffect } from "react";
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
const timeSlots = [
    "07:30 - 08:30",
    "08:45 - 09:45",
    "10:00 - 11:00",
    "11:15 - 12:15",
    "13:00 - 14:00",
    "14:15 - 15:15",
];

export default function StudentSchedule() {
    const [schedules, setSchedules] = useState<any[]>([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        // Fetch data dari API Laravel
        fetch("http://127.0.0.1:8000/api/student/schedule")
            .then((res) => res.json())
            .then((res) => {
                if (res.status === "success") {
                    setSchedules(res.data);
                }
                setLoading(false);
            })
            .catch((err) => {
                console.error("Gagal mengambil jadwal:", err);
                setLoading(false);
            });
    }, []);

    // Fungsi helper untuk mencocokkan data API dengan Grid Tabel
    const getSlotData = (day: string, timeRange: string) => {
        const startTimeLabel = timeRange.split(" - ")[0];

        return schedules.find((item) => {
            // Cocokkan hari (case-insensitive)
            const matchDay = item.day.toLowerCase() === day.toLowerCase();
            // Cocokkan jam mulai
            const matchTime = item.start_time.startsWith(startTimeLabel);

            return matchDay && matchTime;
        });
    };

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
                    {loading ? (
                        <div className="py-10 text-center text-slate-500">
                            Loading schedules...
                        </div>
                    ) : (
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
                                {timeSlots.map((time) => (
                                    <tr key={time}>
                                        <td className="font-medium text-slate-600">
                                            {time}
                                        </td>
                                        {days.map((day) => {
                                            const slot = getSlotData(day, time);
                                            return (
                                                <td key={day}>
                                                    {slot ? (
                                                        <div className="p-2 bg-primary-50 rounded-lg border border-primary-100">
                                                            <p className="font-semibold text-primary-700">
                                                                {slot.subject
                                                                    ?.name ||
                                                                    "Subject"}
                                                            </p>
                                                            <p className="text-xs text-slate-500">
                                                                {slot.teacher
                                                                    ?.full_name ||
                                                                    "Teacher"}
                                                            </p>
                                                            <p className="text-[10px] text-primary-400 mt-1">
                                                                {/* Mengambil room_name dari class_detail */}
                                                                Room{" "}
                                                                {slot
                                                                    .class_detail
                                                                    ?.room_name ||
                                                                    "N/A"}
                                                            </p>
                                                        </div>
                                                    ) : (
                                                        <div className="p-2 text-center text-slate-300">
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
                    )}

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
    const [schedules, setSchedules] = useState<any[]>([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        // Fetch data dari API Laravel
        fetch("http://127.0.0.1:8000/api/student/schedule")
            .then((res) => res.json())
            .then((res) => {
                if (res.status === "success") {
                    setSchedules(res.data);
                }
                setLoading(false);
            })
            .catch((err) => {
                console.error("Gagal mengambil jadwal:", err);
                setLoading(false);
            });
    }, []);

    // Fungsi helper untuk mencocokkan data API dengan Grid Tabel
    const getSlotData = (day: string, timeRange: string) => {
        const startTimeLabel = timeRange.split(" - ")[0]; // Ambil "07:30"

        return schedules.find((item) => {
            // Cocokkan hari (case-insensitive)
            const matchDay = item.day.toLowerCase() === day.toLowerCase();
            // Cocokkan jam mulai
            const matchTime = item.start_time.startsWith(startTimeLabel);

            return matchDay && matchTime;
        });
    };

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
                    {loading ? (
                        <div className="py-10 text-center text-slate-500">
                            Loading schedules...
                        </div>
                    ) : (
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
                                {timeSlots.map((time) => (
                                    <tr key={time}>
                                        <td className="font-medium text-slate-600">
                                            {time}
                                        </td>
                                        {days.map((day) => {
                                            const slot = getSlotData(day, time);
                                            return (
                                                <td key={day}>
                                                    {slot ? (
                                                        <div className="p-2 bg-primary-50 rounded-lg border border-primary-100">
                                                            <p className="font-semibold text-primary-700">
                                                                {slot.subject
                                                                    ?.name ||
                                                                    "Subject"}
                                                            </p>
                                                            <p className="text-xs text-slate-500">
                                                                {slot.teacher
                                                                    ?.full_name ||
                                                                    "Teacher"}
                                                            </p>
                                                            <p className="text-[10px] text-primary-400 mt-1">
                                                                {/* Mengambil room_name dari class_detail */}
                                                                Room{" "}
                                                                {slot
                                                                    .class_detail
                                                                    ?.room_name ||
                                                                    "N/A"}
                                                            </p>
                                                        </div>
                                                    ) : (
                                                        <div className="p-2 text-center text-slate-300">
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
                    )}
                </div>
            </Card>
        </DashboardLayout>
    );
}
