import { useState, useEffect } from "react";
import DashboardLayout from "../../components/layouts/DashboardLayout.tsx";
import { Card, Badge, Table } from "../../components/ui/index.tsx";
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

// const attendanceData = [
//     {
//         date: "Jan 6, 2026",
//         day: "Monday",
//         status: "Present",
//         checkIn: "07:15",
//         checkOut: "15:30",
//     },
//     {
//         date: "Jan 3, 2026",
//         day: "Friday",
//         status: "Present",
//         checkIn: "07:20",
//         checkOut: "15:25",
//     },
//     {
//         date: "Jan 2, 2026",
//         day: "Thursday",
//         status: "Present",
//         checkIn: "07:10",
//         checkOut: "15:30",
//     },
//     {
//         date: "Jan 1, 2026",
//         day: "Wednesday",
//         status: "Holiday",
//         checkIn: "-",
//         checkOut: "-",
//     },
//     {
//         date: "Dec 31, 2025",
//         day: "Tuesday",
//         status: "Present",
//         checkIn: "07:25",
//         checkOut: "15:20",
//     },
//     {
//         date: "Dec 30, 2025",
//         day: "Monday",
//         status: "Sick",
//         checkIn: "-",
//         checkOut: "-",
//     },
// ];

type AttendanceRecord = {
    date: string;
    day: string;
    subject: string;
    status: "Present" | "Absent" | "Sick" | "Late" | "Excused";
    timestamp: string;
};

type AttendanceCount = {
    present: number;
    absent: number;
    sick: number;
    late: number;
    excused: number;
};

export default function StudentAttendance() {
    const [attendanceRate, setAttendanceRate] = useState<number>(0);
    const [attendanceCount, setAttendanceCount] = useState<AttendanceCount>();
    const [attendanceData, setAttendanceData] = useState<AttendanceRecord[]>(
        [],
    );
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const token = localStorage.getItem("auth_token");

        fetch("/api/student/attendance", {
            method: "GET",
            headers: {
                Authorization: `Bearer ${token}`,
                Accept: "application/json",
            },
        })
            .then(async (res) => {
                if (!res.ok) {
                    throw new Error(res.statusText);
                }
                return res.json();
            })
            .then((data) => {
                console.log("API Data:", data);
                setAttendanceRate(data.attendance_rate);
                setAttendanceCount(data.attendance_count);
                setAttendanceData(data.attendance);
            })
            .catch((err) => {
                console.error(err);
            })
            .finally(() => setLoading(false));
    }, []);

    if (loading) {
        return <div className="p-6">Loading grades...</div>;
    }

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
            <div className="grid md:grid-cols-5 gap-6 mb-8">
                <Card>
                    <p className="text-sm text-slate-500 mb-1">Present</p>
                    <p className="text-3xl font-bold text-green-600">
                        {attendanceCount?.present ?? 0}
                    </p>
                </Card>
                <Card>
                    <p className="text-sm text-slate-500 mb-1">Absent</p>
                    <p className="text-3xl font-bold text-red-600">
                        {attendanceCount?.absent ?? 0}
                    </p>
                </Card>
                <Card>
                    <p className="text-sm text-slate-500 mb-1">Sick Leave</p>
                    <p className="text-3xl font-bold text-amber-600">
                        {attendanceCount?.sick ?? 0}
                    </p>
                </Card>
                <Card>
                    <p className="text-sm text-slate-500 mb-1">Excused</p>
                    <p className="text-3xl font-bold text-amber-600">
                        {attendanceCount?.excused ?? 0}
                    </p>
                </Card>
                <Card>
                    <p className="text-sm text-slate-500 mb-1">Attend. Rate</p>
                    <p className="text-3xl font-bold text-primary-600">
                        {attendanceRate ?? 0}%
                    </p>
                </Card>
            </div>

            {/* Attendance Table */}
            <Card>
                <div className="flex items-center justify-between mb-6">
                    <h3 className="text-lg font-bold text-slate-800">
                        Attendance History
                    </h3>
                    <select className="input w-48 py-2">
                        <option>January 2026</option>
                        <option>December 2025</option>
                        <option>November 2025</option>
                    </select>
                </div>

                <Table
                    headers={["Date", "Day", "Subject", "Status", "TimeStamp"]}
                >
                    {attendanceData.map((item, index) => (
                        <tr key={index}>
                            <td className="font-medium">{item.date}</td>
                            <td>{item.day}</td>
                            <td>{item.subject}</td>
                            <td>
                                <Badge
                                    variant={
                                        item.status === "Present"
                                            ? "success"
                                            : item.status === "Sick"
                                              ? "warning"
                                              : item.status === "Late" ||
                                                  item.status === "Excused"
                                                ? "info"
                                                : "danger"
                                    }
                                >
                                    {item.status}
                                </Badge>
                            </td>
                            <td>{item.timestamp}</td>
                        </tr>
                    ))}
                </Table>
            </Card>
        </DashboardLayout>
    );
}
