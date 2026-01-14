import React, { useState, useEffect } from "react";
import DashboardLayout from "../../components/layouts/DashboardLayout.tsx";
import { Card } from "../../components/ui/index.tsx";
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

export default function StudentProfile() {
    const [student, setStudent] = useState<any>(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        // Memanggil API Laravel untuk mengambil data dari PostgreSQL
        fetch("http://127.0.0.1:8000/api/student/profile")
            .then((res) => res.json())
            .then((res) => {
                console.warn(res);
                if (res.status === "success") {
                    setStudent(res.data);
                }
                setLoading(false);
            })
            .catch((err) => {
                console.error("Gagal ambil data:", err);
                setLoading(false);
            });
    }, []);

    if (loading)
        return (
            <div className="p-20 text-center">
                Menghubungkan ke PostgreSQL...
            </div>
        );

    const initials = student?.full_name
        ? student.full_name
              .split(" ")
              .map((n: string) => n[0])
              .join("")
              .toUpperCase()
        : "AS";

    return (
        <DashboardLayout
            role="student"
            roleLabel="Student Portal"
            userInitials={initials}
            userName={student?.full_name || "Ahmad Santoso"}
            userRole={`Student - Entry Year ${student?.entry_year || "2022"}`}
            pageTitle="Profile"
            pageSubtitle="View and manage your profile information"
            sidebarItems={sidebarItems}
        >
            <div className="grid lg:grid-cols-3 gap-6">
                {/* Profile Card Kiri */}
                <Card className="lg:col-span-1">
                    <div className="flex flex-col items-center text-center">
                        <div className="w-32 h-32 rounded-full bg-primary-100 flex items-center justify-center mb-4">
                            <span className="text-4xl font-bold text-primary-600">
                                {initials}
                            </span>
                        </div>
                        <h2 className="text-xl font-bold text-slate-400">
                            {student?.full_name || "Ahmad Santoso"}
                        </h2>
                        <p className="text-slate-500">
                            Student ID: {student?.id || "1"}
                        </p>
                        <p className="text-slate-500">
                            User: {student?.user?.username || "ahmad123"}
                        </p>
                        <button className="btn btn-primary mt-4 bg-blue-600 text-white px-4 py-2 rounded">
                            Edit Profile
                        </button>
                    </div>
                </Card>

                {/* Personal Information  */}
                <Card className="lg:col-span-2">
                    <h3 className="text-lg font-bold text-slate-800 mb-4 text-left">
                        Personal Information
                    </h3>
                    <div className="grid md:grid-cols-2 gap-4 text-left">
                        <div>
                            <label className="text-sm text-slate-500">
                                Full Name
                            </label>
                            <p className="font-medium text-slate-500 border-b pb-1">
                                {student?.full_name || "-"}
                            </p>
                        </div>
                        <div>
                            <label className="text-sm text-slate-500">
                                Email
                            </label>
                            <p className="font-medium text-slate-500 border-b pb-1">
                                {student?.email || "-"}
                            </p>
                        </div>
                        <div>
                            <label className="text-sm text-slate-500">
                                Phone
                            </label>
                            <p className="font-medium text-slate-500 border-b pb-1">
                                {student?.phone_number || "-"}
                            </p>
                        </div>
                        <div>
                            <label className="text-sm text-slate-500">
                                Date of Birth
                            </label>
                            <p className="font-medium text-slate-500 border-b pb-1">
                                {student?.date_of_birth || "-"}
                            </p>
                        </div>
                        <div>
                            <label className="text-sm text-slate-500">
                                Address
                            </label>
                            <p className="font-medium text-slate-500 border-b pb-1">
                                {student?.home_address || "-"}
                            </p>
                        </div>
                        <div>
                            <label className="text-sm text-slate-500">
                                Parent/Guardian
                            </label>
                            <p className="font-medium text-slate-500 border-b pb-1">
                                {student?.parents?.[0]?.full_name ||
                                    "Budi Santoso"}
                            </p>
                        </div>
                    </div>
                </Card>

                {/* Academic Information Bawah */}
                <Card className="lg:col-span-3">
                    <h3 className="text-lg font-bold text-slate-500 mb-4 text-left">
                        Academic Information
                    </h3>
                    <div className="grid md:grid-cols-4 gap-4">
                        <div className="p-4 bg-slate-50 rounded-lg">
                            <p className="text-sm text-slate-500">
                                Current GPA
                            </p>
                            <p className="text-2xl font-bold text-primary-600">
                                3.75
                            </p>
                        </div>
                        <div className="p-4 bg-slate-50 rounded-lg">
                            <p className="text-sm text-slate-500">Attendance</p>
                            <p className="text-2xl font-bold text-green-600">
                                95%
                            </p>
                        </div>
                        <div className="p-4 bg-slate-50 rounded-lg">
                            <p className="text-sm text-slate-500">Class Rank</p>
                            <p className="text-2xl font-bold text-amber-600">
                                #3
                            </p>
                        </div>
                        <div className="p-4 bg-slate-50 rounded-lg">
                            <p className="text-sm text-slate-500">
                                Enrolled Since
                            </p>
                            <p className="text-2xl font-bold text-purple-600">
                                {student?.entry_year || "2022"}
                            </p>
                        </div>
                    </div>
                </Card>
            </div>
        </DashboardLayout>
    );
}
