import React, { useState, useEffect } from "react";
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
    const [userInfo, setUserInfo] = useState({
        name: "Student",
        initials: "S",
        studentId: "-",
    });

    useEffect(() => {
        const fetchData = async () => {
            setLoading(true);
            const token = localStorage.getItem("auth_token");
            const headers = {
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
            };

            try {
                // 1. Fetch Profile
                const profileRes = await fetch(
                    "http://127.0.0.1:8000/api/student/profile",
                    { headers },
                );
                const profileData = await profileRes.json();

                if (profileData.status === "success" || profileData.data) {
                    const data = profileData.data || profileData;
                    const name = data.full_name || "Student";

                    setUserInfo({
                        name: name,
                        initials: name
                            .split(" ")
                            .filter(Boolean)
                            .map((n: string) => n[0])
                            .join("")
                            .toUpperCase()
                            .slice(0, 2),
                        studentId: data.student_id || data.id || "-",
                    });
                }

                // 2. Fetch Schedule
                const scheduleRes = await fetch(
                    "http://127.0.0.1:8000/api/student/schedule",
                    { headers },
                );
                const scheduleData = await scheduleRes.json();

                if (scheduleData.status === "success") {
                    setSchedules(scheduleData.data);
                }
            } catch (err) {
                console.error("Fetch error:", err);
            } finally {
                setLoading(false);
            }
        };

        fetchData();
    }, []);

    const getSlotData = (day: string, timeRange: string) => {
        const startTimeLabel = timeRange.split(" - ")[0]; // Contoh: "07:30"

        return schedules.find((item) => {
            // Bandingkan hari (case-insensitive)
            const matchDay = item.day.toLowerCase() === day.toLowerCase();

            // Bandingkan jam: Ambil 5 karakter pertama saja (07:30:00 -> 07:30)
            // Ini krusial agar 07:30:00 di DB cocok dengan 07:30 di UI
            const dbStartTime = item.start_time
                ? item.start_time.substring(0, 5)
                : "";
            const matchTime = dbStartTime === startTimeLabel;

            return matchDay && matchTime;
        });
    };

    return (
        <DashboardLayout
            role="student"
            roleLabel="Student Portal"
            userName={userInfo.name}
            userInitials={userInfo.initials}
            userRole={`Student ID: ${userInfo.studentId}`}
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
                        <div className="py-10 text-center text-slate-500 font-medium italic">
                            Loading your schedules...
                        </div>
                    ) : (
                        <table className="table w-full border-collapse">
                            <thead>
                                <tr className="bg-slate-50">
                                    <th className="w-32 p-4 text-left text-slate-600 font-semibold border-b">
                                        Time
                                    </th>
                                    {days.map((day) => (
                                        <th
                                            key={day}
                                            className="p-4 text-left text-slate-600 font-semibold border-b"
                                        >
                                            {day}
                                        </th>
                                    ))}
                                </tr>
                            </thead>
                            <tbody>
                                {timeSlots.map((time) => (
                                    <tr
                                        key={time}
                                        className="hover:bg-slate-50/50 transition-colors"
                                    >
                                        <td className="p-4 font-medium text-slate-600 border-b">
                                            {time}
                                        </td>
                                        {days.map((day) => {
                                            const slot = getSlotData(day, time);
                                            return (
                                                <td
                                                    key={day}
                                                    className="p-2 border-b"
                                                >
                                                    {slot ? (
                                                        <div className="p-3 bg-blue-50 rounded-lg border border-blue-100 shadow-sm min-h-[100px] flex flex-col justify-between">
                                                            <div>
                                                                <p className="font-bold text-blue-700 text-sm leading-tight">
                                                                    {slot
                                                                        .subject
                                                                        ?.name ||
                                                                        "Subject"}
                                                                </p>
                                                                <p className="text-[11px] text-slate-500 mt-1 line-clamp-1">
                                                                    {slot
                                                                        .teacher
                                                                        ?.full_name ||
                                                                        "Teacher"}
                                                                </p>
                                                            </div>
                                                            <div className="mt-2">
                                                                <span className="text-[10px] px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full font-bold">
                                                                    Room{" "}
                                                                    {slot
                                                                        .class_detail
                                                                        ?.room_name ||
                                                                        "N/A"}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    ) : (
                                                        <div className="p-2 text-center text-slate-200">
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
