import React, { useEffect, useState } from "react";
import DashboardLayout from "../../components/layouts/DashboardLayout.tsx";
import { Badge, StatCard } from "../../components/ui/index.tsx";
import {
    DashboardIcon,
    ProfileIcon,
    ScheduleIcon,
    GradesIcon,
    AttendanceIcon,
    AssignmentsIcon,
    PaymentsIcon,
    StarIcon,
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

export default function StudentDashboard() {
    const [CurrentGPA, setCurrentGPA] = useState<number>(0);
    const [AttendanceRate, setAttendanceRate] = useState<number>(0);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const token = localStorage.getItem("auth_token");

        fetch("/api/student/dashboard", {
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
                console.log(data);
                setAttendanceRate(data.attendance_rate);
                setCurrentGPA(data.average_grades);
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
            pageTitle="Dashboard"
            pageSubtitle="Welcome back, Ahmad! Here's your academic overview."
            sidebarItems={sidebarItems}
        >
            {/* Stats Cards */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <StatCard
                    title="Current GPA"
                    value={CurrentGPA}
                    icon={<StarIcon />}
                    color="blue"
                    badge={<Badge variant="success">+0.2</Badge>}
                    progress={CurrentGPA}
                />
                <StatCard
                    title="Attendance Rate"
                    value={`${AttendanceRate}%`}
                    icon={
                        <svg
                            className="w-6 h-6 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                strokeWidth="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    }
                    color="green"
                    badge={<Badge variant="success">Excellent</Badge>}
                    progress={AttendanceRate}
                />
                <StatCard
                    title="Assignments Completed"
                    value="12/15"
                    icon={
                        <svg
                            className="w-6 h-6 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                strokeWidth="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                            />
                        </svg>
                    }
                    color="amber"
                    badge={<Badge variant="warning">3 pending</Badge>}
                    progress={80}
                />
                <StatCard
                    title="Enrolled Subjects"
                    value="8"
                    icon={
                        <svg
                            className="w-6 h-6 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                strokeWidth="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                            />
                        </svg>
                    }
                    color="purple"
                    badge={<Badge variant="info">Today: 4</Badge>}
                    progress={100}
                />
            </div>

            <div className="grid lg:grid-cols-3 gap-6 mb-8">
                {/* Today's Schedule */}
                <div className="lg:col-span-2 card p-6">
                    <div className="flex items-center justify-between mb-6">
                        <h3 className="text-lg font-bold text-slate-800">
                            Today's Schedule
                        </h3>
                        <a
                            href="/student/schedule"
                            className="text-primary-600 hover:text-primary-700 text-sm font-medium"
                        >
                            View All
                        </a>
                    </div>
                    <div className="space-y-4">
                        {[
                            {
                                time: "07:30",
                                end: "08:30",
                                subject: "Mathematics",
                                teacher: "Mrs. Siti Aminah",
                                room: "Room 301",
                                color: "blue",
                                status: "Ongoing",
                            },
                            {
                                time: "08:45",
                                end: "09:45",
                                subject: "Physics",
                                teacher: "Mr. Budi Hartono",
                                room: "Lab 2",
                                color: "green",
                                status: "Next",
                            },
                            {
                                time: "10:00",
                                end: "11:00",
                                subject: "Chemistry",
                                teacher: "Mrs. Dewi Lestari",
                                room: "Lab 1",
                                color: "amber",
                                status: "Upcoming",
                            },
                            {
                                time: "11:15",
                                end: "12:15",
                                subject: "English",
                                teacher: "Mrs. Sarah Johnson",
                                room: "Room 205",
                                color: "purple",
                                status: "Upcoming",
                            },
                        ].map((item, index) => (
                            <div
                                key={index}
                                className="flex items-center gap-4 p-4 rounded-xl bg-slate-50 hover:bg-slate-100 transition-colors"
                            >
                                <div className="w-16 text-center">
                                    <div
                                        className={`text-sm font-bold ${item.status === "Ongoing" ? "text-primary-600" : "text-slate-600"}`}
                                    >
                                        {item.time}
                                    </div>
                                    <div className="text-xs text-slate-400">
                                        {item.end}
                                    </div>
                                </div>
                                <div
                                    className={`w-1 h-12 rounded-full stat-card-${item.color}`}
                                />
                                <div className="flex-1">
                                    <h4 className="font-semibold text-slate-800">
                                        {item.subject}
                                    </h4>
                                    <p className="text-sm text-slate-500">
                                        {item.teacher} • {item.room}
                                    </p>
                                </div>
                                {item.status === "Ongoing" && (
                                    <Badge variant="success">Ongoing</Badge>
                                )}
                                {item.status === "Next" && (
                                    <Badge variant="info">Next</Badge>
                                )}
                                {item.status === "Upcoming" && (
                                    <span className="px-3 py-1 text-xs font-medium text-slate-500 bg-slate-200 rounded-full">
                                        Upcoming
                                    </span>
                                )}
                            </div>
                        ))}
                    </div>
                </div>

                {/* GPA Progress Ring */}
                <div className="card p-6">
                    <h3 className="text-lg font-bold text-slate-800 mb-6">
                        Academic Progress
                    </h3>
                    <div className="flex flex-col items-center">
                        <div className="relative w-48 h-48 mb-6">
                            <svg
                                className="progress-ring w-full h-full"
                                viewBox="0 0 120 120"
                            >
                                <circle
                                    className="text-slate-100"
                                    stroke="currentColor"
                                    strokeWidth="10"
                                    fill="transparent"
                                    r="52"
                                    cx="60"
                                    cy="60"
                                />
                                <circle
                                    className="progress-ring-circle text-primary-500"
                                    stroke="currentColor"
                                    strokeWidth="10"
                                    fill="transparent"
                                    r="52"
                                    cx="60"
                                    cy="60"
                                    strokeDasharray="326.73"
                                    strokeDashoffset="20"
                                    strokeLinecap="round"
                                />
                            </svg>
                            <div className="absolute inset-0 flex flex-col items-center justify-center">
                                <span className="text-4xl font-bold text-slate-800">
                                    3.75
                                </span>
                                <span className="text-sm text-slate-500">
                                    GPA
                                </span>
                            </div>
                        </div>

                        <div className="w-full space-y-3">
                            <div className="flex justify-between text-sm">
                                <span className="text-slate-600">
                                    Target GPA
                                </span>
                                <span className="font-semibold text-slate-800">
                                    4.00
                                </span>
                            </div>
                            <div className="flex justify-between text-sm">
                                <span className="text-slate-600">
                                    Last Semester
                                </span>
                                <span className="font-semibold text-slate-800">
                                    3.55
                                </span>
                            </div>
                            <div className="flex justify-between text-sm">
                                <span className="text-slate-600">
                                    Improvement
                                </span>
                                <span className="font-semibold text-green-600">
                                    +0.20
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div className="grid lg:grid-cols-2 gap-6 mb-8">
                {/* Recent Grades */}
                <div className="card p-6">
                    <div className="flex items-center justify-between mb-6">
                        <h3 className="text-lg font-bold text-slate-800">
                            Recent Grades
                        </h3>
                        <a
                            href="/student/grades"
                            className="text-primary-600 hover:text-primary-700 text-sm font-medium"
                        >
                            View All
                        </a>
                    </div>
                    <div className="space-y-4">
                        {[
                            {
                                subject: "Mathematics",
                                type: "Mid-term Exam",
                                grade: 92,
                                letter: "A",
                                color: "blue",
                            },
                            {
                                subject: "Physics",
                                type: "Lab Report",
                                grade: 88,
                                letter: "A-",
                                color: "green",
                            },
                            {
                                subject: "Chemistry",
                                type: "Quiz 3",
                                grade: 85,
                                letter: "B+",
                                color: "amber",
                            },
                        ].map((item, index) => (
                            <div
                                key={index}
                                className="flex items-center justify-between p-4 rounded-xl bg-slate-50"
                            >
                                <div className="flex items-center gap-4">
                                    <div
                                        className={`w-10 h-10 rounded-lg stat-card-${item.color} flex items-center justify-center`}
                                    >
                                        <span className="text-white font-bold text-sm">
                                            {item.subject[0]}
                                        </span>
                                    </div>
                                    <div>
                                        <h4 className="font-semibold text-slate-800">
                                            {item.subject}
                                        </h4>
                                        <p className="text-xs text-slate-500">
                                            {item.type}
                                        </p>
                                    </div>
                                </div>
                                <div className="text-right">
                                    <span
                                        className={`text-xl font-bold ${item.grade >= 85 ? "text-green-600" : "text-blue-600"}`}
                                    >
                                        {item.grade}
                                    </span>
                                    <p className="text-xs text-slate-500">
                                        {item.letter}
                                    </p>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Announcements */}
                <div className="card p-6">
                    <div className="flex items-center justify-between mb-6">
                        <h3 className="text-lg font-bold text-slate-800">
                            Announcements
                        </h3>
                        <Badge variant="danger">3 New</Badge>
                    </div>
                    <div className="space-y-4">
                        {[
                            {
                                title: "Mid-term Exam Schedule",
                                content:
                                    "The mid-term examination will be held from January 15-20, 2026. Please prepare accordingly.",
                                time: "2h ago",
                                type: "Academic Office",
                                color: "primary",
                            },
                            {
                                title: "Science Fair Registration",
                                content:
                                    "Registration for the Annual Science Fair is now open. Deadline: January 10, 2026.",
                                time: "1d ago",
                                type: "Science Department",
                                color: "amber",
                            },
                            {
                                title: "Library Hours Extended",
                                content:
                                    "Library will be open until 8 PM during exam period for student convenience.",
                                time: "2d ago",
                                type: "Library",
                                color: "green",
                            },
                        ].map((item, index) => (
                            <div
                                key={index}
                                className={`p-4 rounded-xl border-l-4 border-${item.color}-500 bg-${item.color}-50`}
                            >
                                <div className="flex items-start justify-between mb-2">
                                    <h4 className="font-semibold text-slate-800">
                                        {item.title}
                                    </h4>
                                    <span className="text-xs text-slate-500">
                                        {item.time}
                                    </span>
                                </div>
                                <p className="text-sm text-slate-600 mb-2">
                                    {item.content}
                                </p>
                                <span className="text-xs text-primary-600 font-medium">
                                    {item.type}
                                </span>
                            </div>
                        ))}
                    </div>
                </div>
            </div>

            {/* Grade Chart Placeholder */}
            <div className="card p-6">
                <div className="flex items-center justify-between mb-6">
                    <h3 className="text-lg font-bold text-slate-800">
                        Grade Progress
                    </h3>
                    <div className="flex gap-2">
                        <button className="px-4 py-2 text-sm font-medium bg-primary-100 text-primary-700 rounded-lg">
                            This Semester
                        </button>
                        <button className="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg">
                            Last Semester
                        </button>
                    </div>
                </div>
                <div className="chart-container flex items-center justify-center bg-slate-50 rounded-lg">
                    <p className="text-slate-500">
                        Chart visualization would go here
                    </p>
                </div>
            </div>
        </DashboardLayout>
    );
}
