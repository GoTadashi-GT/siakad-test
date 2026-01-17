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
        name: "Loading...",
        initials: "??",
        className: "Loading Class...",
    });

    useEffect(() => {
        const fetchData = async () => {
            // 1. Ambil Nama dari LocalStorage
            // PENTING: Pastikan saat login kamu set localStorage.setItem("user_name", ...)
            const nameFromStorage =
                localStorage.getItem("user_name") || "Alexa Johnson";
            const initials = nameFromStorage
                .split(" ")
                .map((n) => n[0])
                .join("")
                .toUpperCase();

            setUserInfo((prev) => ({
                ...prev,
                name: nameFromStorage,
                initials,
            }));

            try {
                const token = localStorage.getItem("auth_token");
                const response = await fetch(
                    "http://127.0.0.1:8000/api/student/schedule",
                    {
                        headers: {
                            Authorization: `Bearer ${token}`,
                            Accept: "application/json",
                        },
                    },
                );
                const res = await response.json();

                if (res.status === "success") {
                    setSchedules(res.data);

                    // 2. Ambil Nama Kelas dari data jadwal pertama
                    if (res.data.length > 0) {
                        const firstSchedule = res.data[0];
                        setUserInfo((prev) => ({
                            ...prev,
                            className:
                                firstSchedule.class_detail?.name ||
                                "Class Detail Not Set",
                        }));
                    }
                }
            } catch (err) {
                console.error("Gagal mengambil jadwal:", err);
            } finally {
                setLoading(false);
            }
        };

        fetchData();
    }, []);

    const getSlotData = (day: string, timeRange: string) => {
        const startTimeLabel = timeRange.split(" - ")[0];
        return schedules.find((item) => {
            const matchDay = item.day.toLowerCase() === day.toLowerCase();
            const matchTime = item.start_time.startsWith(startTimeLabel);
            return matchDay && matchTime;
        });
    };

    return (
        <DashboardLayout
            role="student"
            roleLabel="Student Portal"
            userName={userInfo.name}
            userInitials={userInfo.initials}
            userRole={`Student - ${userInfo.className}`}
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
                                                        <div className="p-3 bg-blue-50 rounded-lg border border-blue-100 shadow-sm">
                                                            <p className="font-bold text-blue-700 text-sm">
                                                                {slot.subject
                                                                    ?.name ||
                                                                    "Subject"}
                                                            </p>
                                                            <p className="text-xs text-slate-500 mt-1">
                                                                {slot.teacher
                                                                    ?.full_name ||
                                                                    "Teacher"}
                                                            </p>
                                                            <div className="mt-2 flex items-center gap-1">
                                                                <span className="text-[10px] px-2 py-0.5 bg-blue-200/50 text-blue-700 rounded-full font-medium">
                                                                    Room{" "}
                                                                    {slot
                                                                        .class_detail
                                                                        ?.room_name ||
                                                                        "N/A"}
                                                                </span>
                                                            </div>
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
